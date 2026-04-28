<?php

namespace App\Http\Controllers;

use App\Services\ReportService;
use App\Models\JournalEntry;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    protected $reportService;

    public function __construct(ReportService $reportService)
    {
        $this->reportService = $reportService;
    }

    public function index()
    {
        $tenantId = 1; // We will make this dynamic later

        // Get P&L for current year
        $pl = $this->reportService->generateProfitAndLoss(
            $tenantId,
            date('Y') . '-01-01',
            date('Y') . '-12-31'
        );

        // Get recent journal entries
        $recentEntries = JournalEntry::where('tenant_id', $tenantId)
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // Count entries by status
        $pendingCount = JournalEntry::where('tenant_id', $tenantId)
            ->where('status', 'pending_approval')
            ->count();

        return view('dashboard', compact(
            'pl',
            'recentEntries',
            'pendingCount'
        ));
    }
}