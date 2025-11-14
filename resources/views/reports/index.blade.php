@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto bg-white rounded-lg shadow-md p-6">
        <h1 class="text-2xl font-bold text-gray-800 mb-6">Generate Monthly Report</h1>
        
        <form action="{{ route('reports.generate') }}" method="GET" class="space-y-6">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="month" class="block text-sm font-medium text-gray-700 mb-1">Select Month</label>
                    <input type="month" 
                           name="month" 
                           id="month" 
                           value="{{ $currentMonth }}" 
                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Report Type</label>
                    <div class="space-y-2">
                        <div class="flex items-center">
                            <input type="radio" id="summary" name="type" value="summary" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300" checked>
                            <label for="summary" class="ml-2 block text-sm text-gray-700">Summary Report</label>
                        </div>
                        <div class="flex items-center">
                            <input type="radio" id="detailed" name="type" value="detailed" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300">
                            <label for="detailed" class="ml-2 block text-sm text-gray-700">Detailed Report</label>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="flex justify-end space-x-4 pt-4">
                <button type="submit" 
                        name="preview" 
                        value="true"
                        class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    Preview Report
                </button>
                <button type="submit" 
                        name="download" 
                        value="true"
                        class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                    Download PDF
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
