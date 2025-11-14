@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-6xl mx-auto bg-white rounded-lg shadow-md p-6">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Emission Test Report - {{ $month }}</h1>
                <p class="text-sm text-gray-600">Generated on: {{ $generatedAt }}</p>
            </div>
            <a href="{{ route('reports.index') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                ← Back to Reports
            </a>
        </div>

        <!-- Summary Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-blue-50 p-4 rounded-lg border border-blue-100">
                <h3 class="text-sm font-medium text-blue-800">Total Appointments</h3>
                <p class="mt-1 text-3xl font-bold text-blue-600">{{ $totalSchedules }}</p>
            </div>
            <div class="bg-green-50 p-4 rounded-lg border border-green-100">
                <h3 class="text-sm font-medium text-green-800">Total Revenue</h3>
                <p class="mt-1 text-3xl font-bold text-green-600">₱{{ number_format($totalRevenue, 2) }}</p>
            </div>
            <div class="bg-purple-50 p-4 rounded-lg border border-purple-100">
                <h3 class="text-sm font-medium text-purple-800">Total Paid</h3>
                <p class="mt-1 text-3xl font-bold text-purple-600">₱{{ number_format($totalPaid, 2) }}</p>
            </div>
        </div>

        @if($reportType === 'detailed')
            <!-- Detailed Report Table -->
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Vehicle</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Customer</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Amount</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($schedules as $schedule)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ \Carbon\Carbon::parse($schedule->test_date)->format('M d, Y') }}
                                <div class="text-xs text-gray-500">{{ $schedule->test_time }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">
                                    {{ $schedule->vehicle->make }} {{ $schedule->vehicle->model }}
                                </div>
                                <div class="text-xs text-gray-500">
                                    {{ $schedule->vehicle->plate_number }}
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ $schedule->user->name }}</div>
                                <div class="text-xs text-gray-500">{{ $schedule->user->email }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ ucfirst($schedule->test_type) }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                ₱{{ number_format($schedule->total_amount, 2) }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($schedule->status === 'completed')
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                        Completed
                                    </span>
                                @elseif($schedule->status === 'pending')
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                        Pending
                                    </span>
                                @elseif($schedule->status === 'cancelled')
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                        Cancelled
                                    </span>
                                @else
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">
                                        {{ ucfirst($schedule->status) }}
                                    </span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-6 py-4 text-center text-sm text-gray-500">
                                No records found for the selected period.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        @else
            <!-- Summary Report -->
            <div class="mb-8">
                <h2 class="text-lg font-medium text-gray-900 mb-4">Appointments by Day</h2>
                <div class="bg-white shadow overflow-hidden sm:rounded-lg">
                    <ul class="divide-y divide-gray-200">
                        @php
                            $groupedSchedules = $schedules->groupBy(function($schedule) {
                                return \Carbon\Carbon::parse($schedule->test_date)->format('Y-m-d');
                            });
                        @endphp
                        
                        @forelse($groupedSchedules as $date => $dailySchedules)
                        <li class="px-4 py-4 sm:px-6">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h3 class="text-lg font-medium text-gray-900">
                                        {{ \Carbon\Carbon::parse($date)->format('F d, Y') }}
                                    </h3>
                                    <p class="text-sm text-gray-500">
                                        {{ $dailySchedules->count() }} appointment{{ $dailySchedules->count() !== 1 ? 's' : '' }}
                                    </p>
                                </div>
                                <div class="text-right">
                                    <p class="text-sm font-medium text-gray-900">
                                        ₱{{ number_format($dailySchedules->sum('total_amount'), 2) }}
                                    </p>
                                    <p class="text-xs text-gray-500">
                                        {{ $dailySchedules->where('status', 'completed')->count() }} completed
                                    </p>
                                </div>
                            </div>
                        </li>
                        @empty
                        <li class="px-4 py-4 sm:px-6 text-center text-gray-500">
                            No appointments found for the selected period.
                        </li>
                        @endforelse
                    </ul>
                </div>
            </div>

            <!-- Payment Summary -->
            <div>
                <h2 class="text-lg font-medium text-gray-900 mb-4">Payment Summary</h2>
                <div class="bg-white shadow overflow-hidden sm:rounded-lg">
                    <div class="px-4 py-5 sm:px-6">
                        <dl class="grid grid-cols-1 gap-x-4 gap-y-4 sm:grid-cols-3">
                            <div class="sm:col-span-1">
                                <dt class="text-sm font-medium text-gray-500">Total Revenue</dt>
                                <dd class="mt-1 text-2xl font-semibold text-gray-900">₱{{ number_format($totalRevenue, 2) }}</dd>
                            </div>
                            <div class="sm:col-span-1">
                                <dt class="text-sm font-medium text-gray-500">Total Paid</dt>
                                <dd class="mt-1 text-2xl font-semibold text-green-600">₱{{ number_format($totalPaid, 2) }}</dd>
                            </div>
                            <div class="sm:col-span-1">
                                <dt class="text-sm font-medium text-gray-500">Pending Payment</dt>
                                <dd class="mt-1 text-2xl font-semibold text-yellow-600">₱{{ number_format($totalRevenue - $totalPaid, 2) }}</dd>
                            </div>
                        </dl>
                    </div>
                </div>
            </div>
        @endif

        <div class="mt-8 flex justify-end">
            <a href="{{ route('reports.generate', ['month' => $startDate, 'type' => $reportType, 'download' => true]) }}" 
               class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                Download as PDF
            </a>
        </div>
    </div>
</div>
@endsection
