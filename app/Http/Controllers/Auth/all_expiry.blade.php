@extends('layouts.app')

@section('title', 'All Expiry Dates')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">All Expiry Dates</h1>
            <p class="text-gray-600">Complete list of all drugs with expiry dates</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('inventory.expiring-soon') }}" class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-lg">
                View Expiring Soon
            </a>
            <a href="{{ route('inventory.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg">
                Back to Inventory
            </a>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow p-6">
            <div class="text-sm text-gray-600">Total Drugs with Expiry Dates</div>
            <div class="text-2xl font-bold">{{ $drugs->total() }}</div>
        </div>
        <div class="bg-white rounded-lg shadow p-6">
            <div class="text-sm text-gray-600">Unique Categories</div>
            <div class="text-2xl font-bold">{{ $drugs->pluck('category')->unique()->count() }}</div>
        </div>
        <div class="bg-white rounded-lg shadow p-6">
            <div class="text-sm text-gray-600">Unique Manufacturers</div>
            <div class="text-2xl font-bold">{{ $drugs->pluck('manufacturer')->unique()->count() }}</div>
        </div>
    </div>

    <!-- All Drugs Table -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
            <h2 class="text-lg font-semibold text-gray-900">All Drugs (Sorted by Expiry Date)</h2>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Item Name</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Batch #</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Manufacturer</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Quantity</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Expiry Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($drugs as $drug)
                    @php
                        $isExpired = \Carbon\Carbon::parse($drug->expiry_date)->isPast();
                        $daysLeft = \Carbon\Carbon::now()->diffInDays($drug->expiry_date);
                        $statusClass = $isExpired ? 'red' : ($daysLeft <= 30 ? 'orange' : ($daysLeft <= 90 ? 'yellow' : 'green'));
                        $statusText = $isExpired ? 'Expired' : ($daysLeft <= 30 ? 'Critical' : ($daysLeft <= 90 ? 'Warning' : 'Good'));
                    @endphp
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <div class="text-sm font-medium text-gray-900">{{ $drug->item_name }}</div>
                            <div class="text-xs text-gray-500">{{ $drug->item_code ?? 'N/A' }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                            {{ $drug->batch_number ?? 'N/A' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                            {{ $drug->manufacturer ?? 'N/A' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="text-sm {{ $drug->quantity <= ($drug->reorder_level ?? 0) ? 'text-red-600 font-semibold' : 'text-gray-900' }}">
                                {{ number_format($drug->quantity) }} {{ $drug->unit ?? 'units' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm {{ $isExpired ? 'text-red-600 font-semibold' : 'text-gray-900' }}">
                            {{ \Carbon\Carbon::parse($drug->expiry_date)->format('M d, Y') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-{{ $statusClass }}-100 text-{{ $statusClass }}-800">
                                {{ $statusText }}
                                @if(!$isExpired && $daysLeft > 0)
                                    ({{ $daysLeft }} days)
                                @endif
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm">
                            <a href="{{ route('inventory.edit', $drug->id) }}" class="text-blue-600 hover:text-blue-900">
                                Edit
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-8 text-center text-gray-500">
                            No drugs with expiry dates found.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($drugs->hasPages())
        <div class="px-6 py-4 border-t">
            {{ $drugs->links() }}
        </div>
        @endif
    </div>
</div>
@endsection