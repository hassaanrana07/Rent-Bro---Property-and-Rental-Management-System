<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Services\ReportService;
use Illuminate\Http\Request;

class AuditLogController extends Controller
{
    public function __construct(
        protected ReportService $reportService
    ) {}

    /**
     * Permanent system audit log viewer.
     */
    public function index(Request $request)
    {
        $query = AuditLog::query();

        // Filter by Action
        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }

        // Filter by Entity Type (Module)
        if ($request->filled('entity_type')) {
            $query->where('entity_type', $request->entity_type);
        }

        // Filter by Date Range
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        // Search in description or admin name
        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function ($q) use ($s) {
                $q->where('description', 'like', "%{$s}%")
                    ->orWhere('admin_name', 'like', "%{$s}%")
                    ->orWhere('action', 'like', "%{$s}%");
            });
        }

        $logs = $query->latest('id')->paginate(25)->withQueryString();

        // Filter dropdown options
        $actions = AuditLog::distinct()->pluck('action')->filter()->values();
        $modules = AuditLog::distinct()->pluck('entity_type')->filter()->values();
        $totalLogsCount = AuditLog::count();

        return view('admin.audit_logs.index', compact('logs', 'actions', 'modules', 'totalLogsCount'));
    }

    /**
     * Download Audit Report (PDF / CSV).
     */
    public function export(Request $request)
    {
        $query = AuditLog::query();

        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }
        if ($request->filled('entity_type')) {
            $query->where('entity_type', $request->entity_type);
        }
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function ($q) use ($s) {
                $q->where('description', 'like', "%{$s}%")
                    ->orWhere('admin_name', 'like', "%{$s}%")
                    ->orWhere('action', 'like', "%{$s}%");
            });
        }

        $logs = $query->latest('id')->limit(1000)->get();
        $format = strtolower((string) $request->query('format', 'pdf'));

        if ($format === 'csv') {
            $headers = ['Log ID', 'Timestamp', 'Action', 'Module', 'Record ID', 'Activity Description', 'Responsible Officer', 'IP Address'];
            $rows = $logs->map(function ($log) {
                return [
                    '#AUD-'.sprintf('%06d', $log->id),
                    $log->created_at?->format('Y-m-d H:i:s') ?? '-',
                    $log->action,
                    $log->entity_type ?: 'System',
                    $log->entity_id ? '#'.$log->entity_id : '-',
                    $log->description,
                    $log->admin_name ?: 'System',
                    $log->ip_address ?: '127.0.0.1',
                ];
            });

            return $this->reportService->exportCsv('RentBro_Audit_Log_Report_'.date('Y-m-d').'.csv', $headers, $rows);
        }

        $pdfFilename = 'RentBro - System Audit Report ('.$logs->count().' Records) - '.date('Y-m-d').'.pdf';

        return view('admin.audit_logs.report', compact('logs', 'pdfFilename'));
    }
}
