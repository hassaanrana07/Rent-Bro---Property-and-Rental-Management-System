<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Document;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    /**
     * Download or view an official supporting document.
     */
    public function download(Document $document)
    {
        $filePath = $document->file_path;

        // Check if file exists on private local storage or public storage
        $disk = Storage::disk('local')->exists($filePath) ? 'local' : (Storage::disk('public')->exists($filePath) ? 'public' : null);

        if (! $disk) {
            abort(404, 'The requested document file could not be found on the server.');
        }

        // Server-side security check: confirm MIME is PDF
        $mime = Storage::disk($disk)->mimeType($filePath);
        if ($mime !== 'application/pdf' && ! str_ends_with(strtolower($document->filename), '.pdf')) {
            abort(403, 'Unauthorized file format.');
        }

        // Deep content verification: verify %PDF- magic bytes if accessible
        $fullPath = Storage::disk($disk)->path($filePath);
        if (file_exists($fullPath)) {
            $magic = file_get_contents($fullPath, false, null, 0, 5);
            if ($magic !== '%PDF-') {
                abort(403, 'File binary verification failed.');
            }
        }

        // Audit the download action
        AuditLog::record(
            'document_download',
            'Downloaded document: '.$document->filename.' (#'.$document->id.')',
            'Document',
            $document->id
        );

        return Storage::disk($disk)->download($filePath, $document->filename, [
            'Content-Type' => 'application/pdf',
            'X-Content-Type-Options' => 'nosniff',
            'Content-Security-Policy' => "default-src 'none'",
            'X-Download-Options' => 'noopen',
        ]);
    }
}
