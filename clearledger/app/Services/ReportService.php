<?php

namespace App\Services;

use App\Models\JournalItem;
use App\Models\Account;

class ReportService
{
    /**
     * Generate Profit & Loss report for a tenant.
     *
     * @param int    $tenantId
     * @param string $startDate  e.g. '2026-01-01'
     * @param string $endDate    e.g. '2026-12-31'
     * @return array
     */
    public function generateProfitAndLoss(
        int $tenantId,
        string $startDate,
        string $endDate
    ): array {

        // Step 1: Get all posted journal items for this tenant
        // within the date range
        $items = JournalItem::with('account')
            ->where('tenant_id', $tenantId)
            ->whereHas('journalEntry', function ($query) use ($startDate, $endDate) {
                $query->where('status', 'posted')
                      ->whereBetween('transaction_date', [$startDate, $endDate]);
            })
            ->get();

        // Step 2: Separate into revenue and expense accounts
        $revenue  = [];
        $expenses = [];

        foreach ($items as $item) {
            $account = $item->account;

            if ($account->type === 'revenue') {
                // Revenue increases on credit, decreases on debit
                $amount = $item->credit - $item->debit;

                if (!isset($revenue[$account->id])) {
                    $revenue[$account->id] = [
                        'code'   => $account->code,
                        'name'   => $account->name,
                        'amount' => 0,
                    ];
                }
                $revenue[$account->id]['amount'] += $amount;
            }

            if ($account->type === 'expense') {
                // Expenses increase on debit, decrease on credit
                $amount = $item->debit - $item->credit;

                if (!isset($expenses[$account->id])) {
                    $expenses[$account->id] = [
                        'code'   => $account->code,
                        'name'   => $account->name,
                        'amount' => 0,
                    ];
                }
                $expenses[$account->id]['amount'] += $amount;
            }
        }

        // Step 3: Calculate totals
        $totalRevenue  = array_sum(array_column($revenue, 'amount'));
        $totalExpenses = array_sum(array_column($expenses, 'amount'));
        $netProfit     = $totalRevenue - $totalExpenses;

        // Step 4: Return structured report
        return [
            'period'         => $startDate . ' to ' . $endDate,
            'revenue'        => array_values($revenue),
            'expenses'       => array_values($expenses),
            'total_revenue'  => $totalRevenue,
            'total_expenses' => $totalExpenses,
            'net_profit'     => $netProfit,
        ];
    }
    /**
 * Generate Balance Sheet for a tenant.
 *
 * @param int    $tenantId
 * @param string $asOfDate  e.g. '2026-12-31'
 * @return array
 */
public function generateBalanceSheet(
    int $tenantId,
    string $asOfDate
): array {

    // Get all posted journal items up to the given date
    $items = JournalItem::with('account')
        ->where('tenant_id', $tenantId)
        ->whereHas('journalEntry', function ($query) use ($asOfDate) {
            $query->where('status', 'posted')
                  ->whereDate('transaction_date', '<=', $asOfDate);
        })
        ->get();

    // Prepare buckets for each account type
    $assets      = [];
    $liabilities = [];
    $equity      = [];

    foreach ($items as $item) {
        $account = $item->account;

        // Calculate balance based on normal balance direction
        if ($account->normal_balance === 'debit') {
            // Assets increase on debit
            $balance = $item->debit - $item->credit;
        } else {
            // Liabilities and Equity increase on credit
            $balance = $item->credit - $item->debit;
        }

        // Sort into the right bucket
        if ($account->type === 'asset') {
            if (!isset($assets[$account->id])) {
                $assets[$account->id] = [
                    'code'    => $account->code,
                    'name'    => $account->name,
                    'balance' => 0,
                ];
            }
            $assets[$account->id]['balance'] += $balance;
        }

        if ($account->type === 'liability') {
            if (!isset($liabilities[$account->id])) {
                $liabilities[$account->id] = [
                    'code'    => $account->code,
                    'name'    => $account->name,
                    'balance' => 0,
                ];
            }
            $liabilities[$account->id]['balance'] += $balance;
        }

        if ($account->type === 'equity') {
            if (!isset($equity[$account->id])) {
                $equity[$account->id] = [
                    'code'    => $account->code,
                    'name'    => $account->name,
                    'balance' => 0,
                ];
            }
            $equity[$account->id]['balance'] += $balance;
        }
    }

    // Calculate totals
    $totalAssets      = array_sum(array_column($assets, 'balance'));
    $totalLiabilities = array_sum(array_column($liabilities, 'balance'));
    $totalEquity      = array_sum(array_column($equity, 'balance'));

    // Net profit from P&L gets added to equity automatically
    // because revenue and expense accounts flow into retained earnings
    $pl     = $this->generateProfitAndLoss($tenantId, '0000-01-01', $asOfDate);
    $retainedEarnings = $pl['net_profit'];

    $totalEquity     += $retainedEarnings;
    $totalLiabEquity  = $totalLiabilities + $totalEquity;

    // Check if balanced
    $isBalanced = round($totalAssets, 4) === round($totalLiabEquity, 4);

    return [
        'as_of_date'          => $asOfDate,
        'assets'              => array_values($assets),
        'liabilities'         => array_values($liabilities),
        'equity'              => array_values($equity),
        'retained_earnings'   => $retainedEarnings,
        'total_assets'        => $totalAssets,
        'total_liabilities'   => $totalLiabilities,
        'total_equity'        => $totalEquity,
        'total_liab_equity'   => $totalLiabEquity,
        'is_balanced'         => $isBalanced,
    ];
}
}