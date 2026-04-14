@extends('layouts.app')

@section('title', 'All Expiry Dates')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <h1 class="text-2xl font-bold mb-4">All Expiry Dates</h1>
                <p class="mb-4 text-gray-600">Complete list of all drugs with expiry dates (sorted by nearest expiry)</p>
                
                @if(isset($drugs) && $drugs->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white border border-gray-200">
                            <thead>
                                <tr class="bg-gray-100">
                                    <th class="px-4 py-2 border">ID</th>
                                    <th class="px-4 py-2 border">Drug Name</th>
                                    <th class="px-4 py-2 border">Batch Number</th>
                                    <th class="px-4 py-2 border">Quantity</th>
                                    <th class="px-4 py-2 border">Expiry Date</th>
                                    <th class="px-4 py-2 border">Status</th>
                                    <th class="px-4 py-2 border">Days Left</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($drugs as $drug)
                                @php
                                    $isExpired = \Carbon\Carbon::parse($drug->expiry_date)->isPast();
                                    $daysLeft = \Carbon\Carbon::now()->diffInDays($drug->expiry_date);
                                    if ($isExpired) {
                                        $statusClass = 'red';
                                        $statusText = 'EXPIRED';
                                    } elseif ($daysLeft <= 30) {
                                        $statusClass = 'orange';
                                        $statusText = 'Critical';
                                    } elseif ($daysLeft <= 90) {
                                        $statusClass = 'yellow';
                                        $statusText = 'Warning';
                                    } else {
                                        $statusClass = 'green';
                                        $statusText = 'Good';
                                    }
                                @endphp
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-2 border text-center">{{ $drug->id }}</td>
                                    <td class="px-4 py-2 border">{{ $drug->item_name }}</td>
                                    <td class="px-4 py-2 border">{{ $drug->batch_number ?? 'N/A' }}</td>
                                    <td class="px-4 py-2 border text-center">{{ number_format($drug->quantity) }}</td>
                                    <td class="px-4 py-2 border {{ $isExpired ? 'text-red-600 font-semibold' : '' }}">
                                        {{ \Carbon\Carbon::parse($drug->expiry_date)->format('M d, Y') }}
                                    </td>
                                    <td class="px-4 py-2 border text-center">
                                        <span class="px-2 py-1 rounded text-sm bg-{{ $statusClass }}-100 text-{{ $statusClass }}-800">
                                            {{ $statusText }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-2 border text-center">
                                        @if(!$isExpired)
                                            {{ $daysLeft }} days
                                        @else
                                            <span class="text-red-600">{{ \Carbon\Carbon::parse($drug->expiry_date)->diffInDays(now()) }} days overdue</span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-4">
                        {{ $drugs->links() }}
                    </div>
                @else
                    <div class="bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded">
                        <p class="font-bold">No Expiry Dates Found</p>
                        <p>No inventory items have expiry dates set.</p>
                        <a href="{{ route('inventory.create') }}" class="mt-2 inline-block bg-blue-600 text-white px-4 py-2 rounded">Add Inventory Item</a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection