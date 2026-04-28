<?php

namespace App\Http\Controllers;

use App\Models\JournalEntry;
use App\Models\Account;
use App\Models\Department;
use App\Services\JournalService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class JournalController extends Controller
{
    protected $journalService;

    public function __construct(JournalService $journalService)
    {
        $this->journalService = $journalService;
    }

    /*
    |--------------------------------------------------------------------------
    | INDEX
    |--------------------------------------------------------------------------
    */
    public function index()
    {
        $tenantId = auth()->user()->tenant_id;

        $entries = JournalEntry::where('tenant_id', $tenantId)
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('journal.index', compact('entries'));
    }


    /*
    |--------------------------------------------------------------------------
    | CREATE
    |--------------------------------------------------------------------------
    */
    public function create()
    {
        $tenantId = auth()->user()->tenant_id;

       $accounts = Account::where('tenant_id', $tenantId)
    ->where('is_active', true)
    ->where('status', 'approved') // 🔥 IMPORTANT
    ->get();

        $departments = Department::where('tenant_id', $tenantId)
            ->where('is_active', true)
            ->get();

        return view('journal.create', compact('accounts', 'departments'));
    }


    /*
    |--------------------------------------------------------------------------
    | STORE (🔥 WITH RECEIPT + CONTROL)
    |--------------------------------------------------------------------------
    */
    public function store(Request $request)
    {
        $request->validate([
            'transaction_date'   => 'required|date',
            'description'        => 'required|string',
            'source_type'        => 'required|string',
            'items'              => 'required|array|min:2',
            'items.*.account_id' => 'required|exists:accounts,id',

            // 🔥 RECEIPT VALIDATION
            'receipt' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        try {

            // 🔥 HANDLE RECEIPT UPLOAD
            $receiptPath = null;

            if ($request->hasFile('receipt')) {
                $receiptPath = $request->file('receipt')->store('receipts', 'public');
            }

            // 🔥 CREATE ENTRY
            $entry = $this->journalService->createEntry(
                [
                    'tenant_id'        => auth()->user()->tenant_id,
                    'transaction_date' => $request->transaction_date,
                    'description'      => $request->description,
                    'source_type'      => $request->source_type,
                    'created_by'       => auth()->id(),

                    // 🔥 SAVE RECEIPT
                    'receipt'          => $receiptPath,

                    // 🔥 DEFAULT STATUS
                    'status'           => 'pending_approval',
                ],
                $request->items
            );

            return redirect()->route('journal.show', $entry)
                ->with('success', 'Transaction submitted for approval.');

        } catch (\Exception $e) {
            return back()
                ->withErrors(['error' => $e->getMessage()])
                ->withInput();
        }
    }


    /*
    |--------------------------------------------------------------------------
    | SHOW
    |--------------------------------------------------------------------------
    */
    public function show(JournalEntry $journalEntry)
    {
        $journalEntry->load('items.account', 'items.department', 'creator');

        return view('journal.show', compact('journalEntry'));
    }


    /*
    |--------------------------------------------------------------------------
    | APPROVE (ADMIN ONLY)
    |--------------------------------------------------------------------------
    */
    public function approve(JournalEntry $journalEntry)
    {
        // 🔥 SECURITY CHECK
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized');
        }

        $this->journalService->approveEntry($journalEntry, auth()->id());

        return redirect()->route('journal.show', $journalEntry)
            ->with('success', 'Entry approved and posted.');
    }


    /*
    |--------------------------------------------------------------------------
    | REJECT (ADMIN ONLY)
    |--------------------------------------------------------------------------
    */
    public function reject(Request $request, JournalEntry $journalEntry)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized');
        }

        $request->validate([
            'remarks' => 'required|string'
        ]);

        $this->journalService->rejectEntry(
            $journalEntry,
            auth()->id(),
            $request->remarks
        );

        return redirect()->route('journal.show', $journalEntry)
            ->with('success', 'Entry rejected.');
    }
}