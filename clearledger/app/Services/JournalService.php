<?php

namespace App\Services;

use App\Models\JournalEntry;
use App\Models\JournalItem;
use App\Models\Account;
use Illuminate\Support\Facades\DB;
use Exception;

class JournalService
{
    /**
     * Create a complete journal entry with items.
     */
    public function createEntry(array $entryData, array $items): JournalEntry
    {
        // Validate balance
        $this->validateBalance($items);

        // Validate accounts belong to tenant
        $this->validateAccounts($entryData['tenant_id'], $items);

        return DB::transaction(function () use ($entryData, $items) {

            // 🔥 CREATE ENTRY (NOW WITH RECEIPT)
            $entry = JournalEntry::create([
                'tenant_id'        => $entryData['tenant_id'],
                'reference_number' => $this->generateReference($entryData['tenant_id']),
                'transaction_date' => $entryData['transaction_date'],
                'description'      => $entryData['description'],
                'source_type'      => $entryData['source_type'],
                'source_id'        => $entryData['source_id'] ?? null,
                'status'           => 'pending_approval',
                'created_by'       => $entryData['created_by'],

                // 🔥 IMPORTANT: SAVE RECEIPT
                'receipt'          => $entryData['receipt'] ?? null,
            ]);

            // Create journal items
            foreach ($items as $item) {
                JournalItem::create([
                    'journal_entry_id' => $entry->id,
                    'tenant_id'        => $entryData['tenant_id'],
                    'account_id'       => $item['account_id'],
                    'department_id'    => $item['department_id'] ?? null,
                    'debit'            => $item['debit'] ?? 0,
                    'credit'           => $item['credit'] ?? 0,
                    'memo'             => $item['memo'] ?? null,
                ]);
            }

            return $entry;
        });
    }

    /**
     * Approve entry
     */
    public function approveEntry(JournalEntry $entry, int $approvedBy): JournalEntry
    {
        if ($entry->status !== 'pending_approval') {
            throw new Exception("Only pending entries can be approved.");
        }

        $entry->update([
            'status'      => 'posted',
            'approved_by' => $approvedBy,
            'approved_at' => now(),
        ]);

        return $entry;
    }

    /**
     * Reject entry
     */
    public function rejectEntry(JournalEntry $entry, int $rejectedBy, string $remarks): JournalEntry
    {
        if ($entry->status !== 'pending_approval') {
            throw new Exception("Only pending entries can be rejected.");
        }

        $entry->update([
            'status'      => 'rejected',
            'approved_by' => $rejectedBy,
            'approved_at' => now(),
            'remarks'     => $remarks,
        ]);

        return $entry;
    }

    /**
     * Validate debit = credit
     */
    private function validateBalance(array $items): void
    {
        $totalDebit  = array_sum(array_column($items, 'debit'));
        $totalCredit = array_sum(array_column($items, 'credit'));

        if (round($totalDebit, 4) !== round($totalCredit, 4)) {
            throw new Exception(
                "Journal not balanced. Debit: {$totalDebit}, Credit: {$totalCredit}"
            );
        }
    }

    /**
     * Validate accounts belong to tenant
     */
    private function validateAccounts(int $tenantId, array $items): void
    {
        $accountIds = array_column($items, 'account_id');

        $validCount = Account::where('tenant_id', $tenantId)
            ->whereIn('id', $accountIds)
            ->count();

        if ($validCount !== count($accountIds)) {
            throw new Exception("Invalid account detected.");
        }
    }

    /**
     * Generate reference number
     */
    private function generateReference(int $tenantId): string
    {
        $year = date('Y');

        $count = JournalEntry::where('tenant_id', $tenantId)
            ->whereYear('created_at', $year)
            ->count();

        $number = str_pad($count + 1, 4, '0', STR_PAD_LEFT);

        return "JE-{$year}-{$number}";
    }
}