<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Emission Test Report - {{ $month }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h1 { margin: 0; font-size: 24px; }
        .header p { margin: 5px 0 0; color: #666; }
        .summary { margin: 20px 0; }
        .summary-grid { display: flex; justify-content: space-between; margin-bottom: 20px; }
        .summary-box { border: 1px solid #ddd; padding: 15px; width: 32%; text-align: center; }
        .summary-box h3 { margin: 0 0 10px; font-size: 14px; color: #555; }
        .summary-box p { margin: 0; font-size: 20px; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f5f5f5; font-weight: bold; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .page-break { page-break-before: always; }
        .footer { margin-top: 30px; padding-top: 10px; border-top: 1px solid #eee; font-size: 10px; color: #777; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Emission Test Report</h1>
        <p>For the month of {{ $month }}</p>
        <p>Generated on: {{ $generatedAt }}</p>
    </div>

    <div class="summary">
        <h2>Summary</h2>
        <div class="summary-grid">
            <div class="summary-box">
                <h3>Total Appointments</h3>
                <p>{{ $totalSchedules }}</p>
            </div>
            <div class="summary-box">
                <h3>Total Revenue</h3>
                <p>₱{{ number_format($totalRevenue, 2) }}</p>
            </div>
            <div class="summary-box">
                <h3>Total Paid</h3>
                <p>₱{{ number_format($totalPaid, 2) }}</p>
            </div>
        </div>
    </div>

    @if($reportType === 'detailed')
        <h2>Detailed Appointments</h2>
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Vehicle</th>
                    <th>Customer</th>
                    <th>Type</th>
                    <th class="text-right">Amount</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($schedules as $schedule)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($schedule->test_date)->format('M d, Y') }}<br>{{ $schedule->test_time }}</td>
                    <td>{{ $schedule->vehicle->make }} {{ $schedule->vehicle->model }}<br>{{ $schedule->vehicle->plate_number }}</td>
                    <td>{{ $schedule->user->name }}<br>{{ $schedule->user->email }}</td>
                    <td>{{ ucfirst($schedule->test_type) }}</td>
                    <td class="text-right">₱{{ number_format($schedule->total_amount, 2) }}</td>
                    <td>{{ ucfirst($schedule->status) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <h2>Appointments by Day</h2>
        @php
            $groupedSchedules = $schedules->groupBy(function($schedule) {
                return \Carbon\Carbon::parse($schedule->test_date)->format('Y-m-d');
            });
            $count = 0;
        @endphp

        @foreach($groupedSchedules as $date => $dailySchedules)
            @if($count > 0 && $count % 15 === 0)
                <div class="page-break"></div>
            @endif
            
            <h3>{{ \Carbon\Carbon::parse($date)->format('F d, Y') }}</h3>
            <table>
                <thead>
                    <tr>
                        <th>Time</th>
                        <th>Customer</th>
                        <th>Vehicle</th>
                        <th>Type</th>
                        <th class="text-right">Amount</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($dailySchedules as $schedule)
                    <tr>
                        <td>{{ $schedule->test_time }}</td>
                        <td>{{ $schedule->user->name }}</td>
                        <td>{{ $schedule->vehicle->make }} {{ $schedule->vehicle->model }}</td>
                        <td>{{ ucfirst($schedule->test_type) }}</td>
                        <td class="text-right">₱{{ number_format($schedule->total_amount, 2) }}</td>
                        <td>{{ ucfirst($schedule->status) }}</td>
                    </tr>
                    @endforeach
                    <tr>
                        <td colspan="4" class="text-right"><strong>Daily Total:</strong></td>
                        <td class="text-right"><strong>₱{{ number_format($dailySchedules->sum('total_amount'), 2) }}</strong></td>
                        <td>{{ $dailySchedules->count() }} appointment{{ $dailySchedules->count() !== 1 ? 's' : '' }}</td>
                    </tr>
                </tbody>
            </table>
            @php $count += $dailySchedules->count() + 2; @endphp
        @endforeach
    @endif

    <div class="footer">
        <p>Report generated by Super Carry Emission Testing System on {{ $generatedAt }}</p>
    </div>
</body>
</html>
