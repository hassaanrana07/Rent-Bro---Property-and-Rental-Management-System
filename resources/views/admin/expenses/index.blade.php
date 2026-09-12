@extends('layouts.admin')

@section('title', 'Operating Expenses')
@section('header', 'Operating Expenses & Maintenance Overhead')

@section('content')
    <div class="admin-card">
        <div style="padding: 24px 30px; border-bottom: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">
            <div>
                <h3 style="margin: 0; font-size: 18px; font-weight: 700; color: var(--text-primary);">Operating Expenses Ledger</h3>
                <p style="margin: 3px 0 0 0; font-size: 12.5px; color: var(--text-muted);">Real-time tracking of maintenance overhead, facility utilities, municipal taxes, and operations</p>
            </div>
            <div style="display: flex; gap: 10px; align-items: center;">
                <a href="{{ route('admin.expenses.create') }}" class="btn btn-primary" style="padding: 10px 20px; font-size: 13.5px; display: inline-flex; align-items: center; gap: 8px;">
                    <i data-lucide="plus-circle" style="width: 17px; height: 17px;"></i>
                    <span>Log New Expense</span>
                </a>
            </div>
        </div>

        <!-- KPI Cards Summary -->
        <div style="padding: 24px 30px; display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; border-bottom: 1px solid var(--border);">
            <div class="stat-card" style="margin: 0;">
                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 8px;">
                    <div class="stat-label">TOTAL OPERATING EXPENSES</div>
                    <div style="background: rgba(244, 63, 94, 0.15); border-radius: 8px; padding: 6px; color: #fb7185;">
                        <i data-lucide="wallet" style="width: 16px; height: 16px;"></i>
                    </div>
                </div>
                <div class="stat-value" style="color: #fb7185;">PKR {{ number_format($totalExpensesSum) }}</div>
                <div style="font-size: 11.5px; color: var(--text-muted); margin-top: 4px;">Cumulative Overhead</div>
            </div>

            <div class="stat-card" style="margin: 0;">
                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 8px;">
                    <div class="stat-label">THIS MONTH'S EXPENSES</div>
                    <div style="background: rgba(245, 158, 11, 0.15); border-radius: 8px; padding: 6px; color: #f59e0b;">
                        <i data-lucide="calendar" style="width: 16px; height: 16px;"></i>
                    </div>
                </div>
                <div class="stat-value" style="color: #f59e0b;">PKR {{ number_format($thisMonthExpensesSum) }}</div>
                <div style="font-size: 11.5px; color: var(--text-muted); margin-top: 4px;">Current Month Clearance</div>
            </div>

            <div class="stat-card" style="margin: 0;">
                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 8px;">
                    <div class="stat-label">LOGGED ENTRIES</div>
                    <div style="background: rgba(56, 189, 248, 0.15); border-radius: 8px; padding: 6px; color: #38bdf8;">
                        <i data-lucide="receipt" style="width: 16px; height: 16px;"></i>
                    </div>
                </div>
                <div class="stat-value" style="color: #38bdf8;">{{ $expenses->total() }}</div>
                <div style="font-size: 11.5px; color: var(--text-muted); margin-top: 4px;">Expense Records</div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Title / Description</th>
                        <th>Category</th>
                        <th>Associated Property</th>
                        <th>Amount</th>
                        <th>Recorded By</th>
                        <th style="text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($expenses as $expense)
                        <tr>
                            <td>
                                <div style="font-weight: 600; font-size: 13px; color: var(--text-primary);">
                                    {{ $expense->expense_date ? $expense->expense_date->format('M d, Y') : 'N/A' }}
                                </div>
                            </td>
                            <td>
                                <div style="font-weight: 700; color: var(--text-primary); font-size: 13.5px;">{{ $expense->title }}</div>
                                @if($expense->notes)
                                    <div style="font-size: 11.5px; color: var(--text-muted); margin-top: 2px;">{{ Str::limit($expense->notes, 60) }}</div>
                                @endif
                            </td>
                            <td>
                                <span class="badge" style="background: rgba(244, 63, 94, 0.15); color: #fb7185; font-size: 11px;">
                                    {{ $expense->category }}
                                </span>
                            </td>
                            <td>
                                <div style="font-size: 12.5px; color: var(--text-primary);">
                                    {{ $expense->property->name ?? 'General Overhead' }}
                                </div>
                            </td>
                            <td>
                                <div style="font-weight: 800; color: #fb7185; font-size: 14px;">
                                    {{ $expense->formatted_amount }}
                                </div>
                            </td>
                            <td>
                                <div style="font-size: 12px; color: var(--text-muted);">
                                    {{ $expense->recorder->name ?? 'Accounts Desk' }}
                                </div>
                            </td>
                            <td style="text-align: right;">
                                <div style="display: flex; gap: 8px; justify-content: flex-end; align-items: center;">
                                    <a href="{{ route('admin.expenses.edit', $expense->id) }}" class="btn-action" title="Edit Expense" style="color: #38bdf8; background: rgba(56,189,248,0.1);">
                                        <i data-lucide="edit-3" style="width: 15px; height: 15px;"></i>
                                    </a>
                                    <form action="{{ route('admin.expenses.destroy', $expense->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this expense record?');" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-action" title="Delete Expense" style="color: #ef4444; background: rgba(239,68,68,0.1); border: none; cursor: pointer;">
                                            <i data-lucide="trash-2" style="width: 15px; height: 15px;"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align: center; padding: 50px; color: var(--text-muted);">
                                No operating expenses recorded yet. <a href="{{ route('admin.expenses.create') }}" style="color: var(--primary);">Log your first expense</a>.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($expenses->hasPages())
            <div style="padding: 20px; border-top: 1px solid var(--border); display: flex; justify-content: center;">
                {{ $expenses->links('vendor.pagination.custom') }}
            </div>
        @endif
    </div>
@endsection
