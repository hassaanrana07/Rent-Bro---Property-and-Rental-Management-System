<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Expense;
use App\Models\Property;
use App\Models\User;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    public function index(Request $request)
    {
        $query = Expense::with(['property', 'recorder'])->latest('expense_date')->latest('id');

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('property_id')) {
            $query->where('property_id', $request->property_id);
        }

        $expenses = $query->paginate(15);

        $totalExpensesSum = (float) Expense::sum('amount');
        $thisMonthExpensesSum = (float) Expense::whereMonth('expense_date', now()->month)
            ->whereYear('expense_date', now()->year)
            ->sum('amount');

        $properties = Property::orderBy('name')->get();
        $categories = Expense::distinct()->pluck('category')->filter()->values();

        return view('admin.expenses.index', compact(
            'expenses',
            'totalExpensesSum',
            'thisMonthExpensesSum',
            'properties',
            'categories'
        ));
    }

    public function create()
    {
        $properties = Property::orderBy('name')->get();
        $teamMembers = User::where('status', 'active')->orderBy('name')->get();

        return view('admin.expenses.create', compact('properties', 'teamMembers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0.01|max:999999999999.99',
            'expense_date' => 'required|date',
            'category' => 'required|string|max:100',
            'property_id' => 'nullable|exists:properties,id',
            'recorded_by' => 'nullable|exists:users,id',
            'notes' => 'nullable|string|max:2000',
        ]);

        $expense = Expense::create([
            'title' => $request->title,
            'amount' => $request->amount,
            'expense_date' => $request->expense_date,
            'category' => $request->category,
            'property_id' => $request->property_id,
            'recorded_by' => $request->recorded_by ?: auth('admin')->id(),
            'notes' => $request->notes,
        ]);

        AuditLog::record(
            'expense_create',
            'Recorded operating expense: '.$expense->title.' (PKR '.number_format($expense->amount).')',
            'Expense',
            $expense->id,
            null,
            $expense->toArray()
        );

        return redirect()->route('admin.expenses.index')->with('success', 'Operating expense logged successfully.');
    }

    public function edit(Expense $expense)
    {
        $properties = Property::orderBy('name')->get();
        $teamMembers = User::where('status', 'active')->orderBy('name')->get();

        return view('admin.expenses.edit', compact('expense', 'properties', 'teamMembers'));
    }

    public function update(Request $request, Expense $expense)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0.01|max:999999999999.99',
            'expense_date' => 'required|date',
            'category' => 'required|string|max:100',
            'property_id' => 'nullable|exists:properties,id',
            'recorded_by' => 'nullable|exists:users,id',
            'notes' => 'nullable|string|max:2000',
        ]);

        $oldData = $expense->toArray();

        $expense->update([
            'title' => $request->title,
            'amount' => $request->amount,
            'expense_date' => $request->expense_date,
            'category' => $request->category,
            'property_id' => $request->property_id,
            'recorded_by' => $request->recorded_by,
            'notes' => $request->notes,
        ]);

        AuditLog::record(
            'expense_update',
            'Updated operating expense: '.$expense->title.' (PKR '.number_format($expense->amount).')',
            'Expense',
            $expense->id,
            $oldData,
            $expense->toArray()
        );

        return redirect()->route('admin.expenses.index')->with('success', 'Operating expense updated successfully.');
    }

    public function destroy(Expense $expense)
    {
        $oldData = $expense->toArray();
        $expense->delete();

        AuditLog::record(
            'expense_delete',
            'Deleted operating expense: '.$oldData['title'].' (PKR '.number_format($oldData['amount']).')',
            'Expense',
            $oldData['id'] ?? null,
            $oldData
        );

        return redirect()->route('admin.expenses.index')->with('success', 'Operating expense deleted.');
    }
}
