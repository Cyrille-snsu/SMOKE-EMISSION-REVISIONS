<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use App\Models\Payment;
use App\Models\Receipt;
use Carbon\Carbon;
use Illuminate\Http\Request;
use PDF;

class ReportController extends Controller
{
    public function index()
    {
        $currentMonth = now()->format('Y-m');
        return view('reports.index', compact('currentMonth'));
    }

    public function generate(Request $request)
    {
        $request->validate([
            'month' => 'required|date_format:Y-m',
            'type' => 'required|in:summary,detailed'
        ]);

        $date = Carbon::createFromFormat('Y-m', $request->month);
        $startDate = $date->copy()->startOfMonth();
        $endDate = $date->copy()->endOfMonth();
        
        $schedules = Schedule::with(['vehicle', 'user', 'payments', 'receipts'])
            ->whereBetween('test_date', [$startDate, $endDate])
            ->orderBy('test_date')
            ->get();

        $data = [
            'month' => $date->format('F Y'),
            'startDate' => $startDate->format('Y-m-d'),
            'endDate' => $endDate->format('Y-m-d'),
            'totalSchedules' => $schedules->count(),
            'totalRevenue' => $schedules->sum('total_amount'),
            'totalPaid' => $schedules->sum('downpayment_amount'),
            'schedules' => $schedules,
            'reportType' => $request->type,
            'generatedAt' => now()->format('Y-m-d H:i:s')
        ];

        if ($request->has('download')) {
            $pdf = PDF::loadView('reports.pdf', $data);
            return $pdf->download('emission-test-report-' . $date->format('Y-m') . '.pdf');
        }

        return view('reports.show', $data);
    }
}
