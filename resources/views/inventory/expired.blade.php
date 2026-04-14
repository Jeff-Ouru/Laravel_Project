@extends('layouts.app')

@section('title', 'Expired Drugs')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <h1 class="text-2xl font-bold mb-4">Expired Drugs</h1>
                
                @if(isset($expiredDrugs) && $expiredDrugs->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white border border-gray-200">
                            <thead>
                                <tr class="bg-gray-100">
                                    <th class="px-4 py-2 border">ID</th>
                                    <th class="px-4 py-2 border">Drug Name</th>
                                    <th class="px-4 py-2 border">Batch Number</th>
                                    <th class="px-4 py-2 border">Quantity</th>
                                    <th class="px-4 py-2 border">Expiry Date</th>
                                    <th class="px-4 py-2 border">Days Overdue</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($expiredDrugs as $drug)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-2 border text-center">{{ $drug->id }}</td>
                                    <td class="px-4 py-2 border">{{ $drug->item_name }}</td>
                                    <td class="px-4 py-2 border">{{ $drug->batch_number ?? 'N/A' }}</td>
                                    <td class="px-4 py-2 border text-center">{{ number_format($drug->quantity) }}</td>
                                    <td class="px-4 py-2 border text-red-600 font-semibold">{{ \Carbon\Carbon::parse($drug->expiry_date)->format('M d, Y') }}</td>
                                    <td class="px-4 py-2 border text-center">
                                        <span class="bg-red-100 text-red-800 px-2 py-1 rounded text-sm">
                                            {{ \Carbon\Carbon::parse($drug->expiry_date)->diffInDays(now()) }} days
                                        </span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-4">
                        {{ $expiredDrugs->links() }}
                    </div>
                @else
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                        <p class="font-bold">No Expired Drugs</p>
                        <p>All drugs in inventory are within their expiry dates.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection