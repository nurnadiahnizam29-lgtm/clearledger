<?php

namespace App\Http\Controllers;

use App\Models\Budget;
use App\Models\BudgetLine;
use App\Models\Account;
use App\Models\Department;
use App\Models\JournalItem;
use Illuminate\Http\Request;

class BudgetController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | INDEX
    |--------------------------------------------------------------------------
    */
    public function index()
    {
        $tenantId = auth()->user()->tenant_id;

        $budgets = Budget::where('tenant_id', $tenantId)
            ->orderBy('year', 'desc')
            ->get();

        return view('budgets.index', compact('budgets'));
    }


    /*
    |--------------------------------------------------------------------------
    | CREATE
    |--------------------------------------------------------------------------
    */
    public function create()
    {
        $tenantId    = auth()->user()->tenant_id;

        $accounts = Account::where('tenant_id', $tenantId)
            ->where('type', 'expense')
            ->where('is_active', true)
            ->get();

        $departments = Department::where('tenant_id', $tenantId)
            ->where('is_active', true)
            ->get();

        return view('budgets.create', compact('accounts', 'departments'));
    }


    /*
    |--------------------------------------------------------------------------
    | STORE
    |--------------------------------------------------------------------------
    */
    public function store(Request $request)
    {
        $request->validate([
            'name'       => 'required|string',
            'year'       => 'required|integer',
            'start_date' => 'required|date',
            'end_date'   => 'required|date|after:start_date',
            'lines'      => 'required|array|min:1',
            'lines.*.account_id' => 'required|exists:accounts,id',
            'lines.*.amount'     => 'required|numeric|min:0',
        ]);

        $budget = Budget::create([
            'tenant_id'  => auth()->user()->tenant_id,
            'name'       => $request->name,
            'year'       => $request->year,
            'start_date' => $request->start_date,
            'end_date'   => $request->end_date,
            'status'     => 'active',
        ]);

        foreach ($request->lines as $line) {
            BudgetLine::create([
                'budget_id'     => $budget->id,
                'account_id'    => $line['account_id'],
                'department_id' => $line['department_id'] ?? null,
                'amount'        => $line['amount'],
                'notes'         => $line['notes'] ?? null,
            ]);
        }

        return redirect()->route('budgets.show', $budget)
            ->with('success', 'Budget created successfully.');
    }


    /*
    |--------------------------------------------------------------------------
    | SHOW (Budget Control + Variance)
    |--------------------------------------------------------------------------
    */
    public function show(Budget $budget)
    {
        $tenantId = auth()->user()->tenant_id;

        $budget->load('lines.account', 'lines.department');

        // Actual spending
        $actuals = [];

        foreach ($budget->lines as $line) {
            $actual = JournalItem::where('tenant_id', $tenantId)
                ->where('account_id', $line->account_id)
                ->whereHas('journalEntry', function ($q) use ($budget) {
                    $q->where('status', 'posted')
                      ->whereBetween('transaction_date', [
                          $budget->start_date,
                          $budget->end_date
                      ]);
                })
                ->sum('debit');

            $actuals[$line->id] = $actual;
        }

        $totalBudget   = $budget->lines->sum('amount');
        $totalActual   = array_sum($actuals);
        $totalVariance = $totalBudget - $totalActual;

        $overBudget = $budget->lines->filter(
            fn($l) => ($actuals[$l->id] ?? 0) > $l->amount
        )->count();

        return view('budgets.show', compact(
            'budget',
            'actuals',
            'totalBudget',
            'totalActual',
            'totalVariance',
            'overBudget'
        ));
    }


    /*
    |--------------------------------------------------------------------------
    | EDIT
    |--------------------------------------------------------------------------
    */
    public function edit(Budget $budget)
    {
        $tenantId = auth()->user()->tenant_id;

        $accounts = Account::where('tenant_id', $tenantId)
            ->where('type', 'expense')
            ->where('is_active', true)
            ->get();

        $departments = Department::where('tenant_id', $tenantId)
            ->where('is_active', true)
            ->get();

        $budget->load('lines');

        return view('budgets.edit', compact('budget', 'accounts', 'departments'));
    }


    /*
    |--------------------------------------------------------------------------
    | UPDATE (🔥 FULL CONTROL UPDATE)
    |--------------------------------------------------------------------------
    */
    public function update(Request $request, Budget $budget)
    {
        $request->validate([
            'name'       => 'required|string',
            'year'       => 'required|integer',
            'start_date' => 'required|date',
            'end_date'   => 'required|date|after:start_date',
            'lines'      => 'required|array|min:1',
            'lines.*.account_id' => 'required|exists:accounts,id',
            'lines.*.amount'     => 'required|numeric|min:0',
        ]);

        // Update main budget
        $budget->update([
            'name'       => $request->name,
            'year'       => $request->year,
            'start_date' => $request->start_date,
            'end_date'   => $request->end_date,
        ]);

        // 🔥 DELETE OLD LINES
        $budget->lines()->delete();

        // 🔥 INSERT NEW LINES
        foreach ($request->lines as $line) {
            BudgetLine::create([
                'budget_id'     => $budget->id,
                'account_id'    => $line['account_id'],
                'department_id' => $line['department_id'] ?? null,
                'amount'        => $line['amount'],
                'notes'         => $line['notes'] ?? null,
            ]);
        }

        return redirect()->route('budgets.index')
            ->with('success', 'Budget updated successfully.');
    }


    /*
    |--------------------------------------------------------------------------
    | DELETE
    |--------------------------------------------------------------------------
    */
    public function destroy(Budget $budget)
    {
        $budget->lines()->delete(); // delete child first
        $budget->delete();

        return redirect()->route('budgets.index')
            ->with('success', 'Budget deleted.');
    }
}