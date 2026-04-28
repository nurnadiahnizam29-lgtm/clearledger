<?php

namespace App\Http\Controllers;

use App\Models\JournalEntry;
use App\Services\JournalService;
use Illuminate\Http\Request;

class ApprovalController extends Controller
{
    protected $journalService;

    public function __construct(JournalService $journalService)
    {
        $this->journalService = $journalService;
    }

    public function index()
    {
        $tenantId = auth()->user()->tenant_id;

        $pending = JournalEntry::where('tenant_id', $tenantId)
            ->where('status', 'pending_approval')
            ->with('creator')
            ->orderBy('created_at', 'desc')
            ->get();

        $totalPending = $pending->count();

        return view('approvals.index', compact('pending', 'totalPending'));
    }

    public function approve(JournalEntry $journalEntry)
    {
        $this->journalService->approveEntry($journalEntry, auth()->id());

        return redirect()->route('approvals.index')
            ->with('success', 'Transaction approved and posted to books.');
    }

    public function reject(Request $request, JournalEntry $journalEntry)
    {
        $request->validate(['remarks' => 'required|string']);

        $this->journalService->rejectEntry(
            $journalEntry,
            auth()->id(),
            $request->remarks
        );

        return redirect()->route('approvals.index')
            ->with('success', 'Transaction rejected.');
    }
}