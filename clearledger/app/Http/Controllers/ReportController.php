<?php

namespace App\Http\Controllers;

use App\Services\ReportService;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    protected $reportService;

    public function __construct(ReportService $reportService)
    {
        $this->reportService = $reportService;
    }

    public function profitAndLoss(Request $request)
    {
        $tenantId  = 1;
        $startDate = $request->get('start_date', date('Y') . '-01-01');
        $endDate   = $request->get('end_date',   date('Y') . '-12-31');

        $report = $this->reportService->generateProfitAndLoss(
            $tenantId,
            $startDate,
            $endDate
        );

        return view('reports.profit-and-loss', compact('report', 'startDate', 'endDate'));
    }

    public function balanceSheet(Request $request)
    {
        $tenantId  = 1;
        $asOfDate  = $request->get('as_of_date', date('Y') . '-12-31');

        $report = $this->reportService->generateBalanceSheet(
            $tenantId,
            $asOfDate
        );

        return view('reports.balance-sheet', compact('report', 'asOfDate'));
    }
}