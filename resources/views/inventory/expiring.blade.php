@extends('layouts.app')

@section('title', 'Drugs Expiring Soon')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <h1 class="text-2xl font-bold mb-4">Drugs Expiring Soon</h1>
                <p class="mb-4 text-gray-600">Showing drugs expiring within {{ $days ?? 90 }} days (nearest expiry first)</p>
                
                @if(isset($expiringDrugs) && $expiringDrugs->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white border border-gray-200">
                            <thead>
                                <tr class="bg-gray-100">
                                    <th class="px-4 py-2 border">ID</th>
                                    <th class="px-4 py-2 border">Drug Name</th>
                                    <th class="px-4 py-2 border">Batch Number</th>
                                    <th class="px-4 py-2 border">Quantity</th>
                                    <th class="px-4 py-2 border">Expiry Date</th>
                                    <th class="px-4 py-2 border">Days Left</th>
                                    <th class="px-4 py-2 border">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($expiringDrugs as $drug)
                                @php
                                    $daysLeft = \Carbon\Carbon::now()->diffInDays($drug->expiry_date);
                                    $statusClass = $daysLeft <= 30 ? 'red' : ($daysLeft <= 90 ? 'yellow' : 'green');
                                    $statusText = $daysLeft <= 30 ? 'Critical' : ($daysLeft <= 90 ? 'Warning' : 'Good');
                                @endphp
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-2 border text-center">{{ $drug->id }}</td>
                                    <td class="px-4 py-2 border">{{ $drug->item_name }}</td>
                                    <td class="px-4 py-2 border">{{ $drug->batch_number ?? 'N/A' }}</td>
                                    <td class="px-4 py-2 border text-center">{{ number_format($drug->quantity) }}</td>
                                    <td class="px-4 py-2 border">{{ \Carbon\Carbon::parse($drug->expiry_date)->format('M d, Y') }}</td>
                                    <td class="px-4 py-2 border text-center">
                                        <span class="px-2 py-1 rounded text-sm bg-{{ $statusClass }}-100 text-{{ $statusClass }}-800">
                                            {{ $daysLeft }} days
                                        </span>
                                    </td>
                                    <td class="px-4 py-2 border text-center">
                                        <span class="px-2 py-1 rounded text-sm bg-{{ $statusClass }}-100 text-{{ $statusClass }}-800">
                                            {{ $statusText }}
                                        </span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-4">
                        {{ $expiringDrugs->links() }}
                    </div>
                @else
                    <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded">
                        <p class="font-bold">No Drugs Expiring Soon</p>
                        <p>No drugs are expiring within {{ $days ?? 90 }} days.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection