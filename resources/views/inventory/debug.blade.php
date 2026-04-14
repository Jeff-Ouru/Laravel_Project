@extends('layouts.app')

@section('title', 'Debug Expiry Data')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <h1 class="text-2xl font-bold mb-4">Debug: Expiry Data</h1>
                
                <h2 class="text-xl font-bold mt-4 mb-2">All Inventory Items:</h2>
                <div class="overflow-x-auto">
                    <table class="min-w-full bg-white border">
                        <thead>
                            <tr class="bg-gray-100">
                                <th class="px-4 py-2 border">ID</th>
                                <th class="px-4 py-2 border">Item Name</th>
                                <th class="px-4 py-2 border">Expiry Date</th>
                                <th class="px-4 py-2 border">Is Null?</th>
                                <th class="px-4 py-2 border">Is Past?</th>
                                <th class="px-4 py-2 border">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $now = \Carbon\Carbon::now();
                            @endphp
                            @foreach($allItems as $item)
                            @php
                                $isNull = is_null($item->expiry_date);
                                $isPast = !$isNull && \Carbon\Carbon::parse($item->expiry_date)->isPast();
                            @endphp
                            <tr>
                                <td class="px-4 py-2 border">{{ $item->id }}</td>
                                <td class="px-4 py-2 border">{{ $item->item_name }}</td>
                                <td class="px-4 py-2 border">{{ $item->expiry_date ?? 'NULL' }}</td>
                                <td class="px-4 py-2 border">{{ $isNull ? 'YES' : 'NO' }}</td>
                                <td class="px-4 py-2 border">{{ $isPast ? 'YES' : 'NO' }}</td>
                                <td class="px-4 py-2 border">
                                    @if($isNull)
                                        <span class="bg-gray-100 px-2 py-1 rounded">No Expiry</span>
                                    @elseif($isPast)
                                        <span class="bg-red-100 text-red-800 px-2 py-1 rounded">EXPIRED</span>
                                    @else
                                        <span class="bg-green-100 text-green-800 px-2 py-1 rounded">Active</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <h2 class="text-xl font-bold mt-4 mb-2">Expired Drugs Query:</h2>
                @php
                    $expiredQuery = \App\Models\Inventory::whereNotNull('expiry_date')
                        ->where('expiry_date', '<', $now)
                        ->get();
                @endphp
                <p>Found: {{ $expiredQuery->count() }} expired drug(s)</p>
                @foreach($expiredQuery as $item)
                    <p>- {{ $item->item_name }} (Expires: {{ $item->expiry_date }})</p>
                @endforeach
                
                <h2 class="text-xl font-bold mt-4 mb-2">Current Date/Time:</h2>
                <p>Server Current Date: {{ $now->format('Y-m-d H:i:s') }}</p>
                <p>Today's Date: {{ $now->format('Y-m-d') }}</p>
            </div>
        </div>
    </div>
</div>
@endsection