<x-app-layout>
    <div class="p-8 pt-24">
        <div class="mb-6 flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-extrabold tracking-tight text-on-surface">Report Preview</h1>
                <p class="text-on-surface-variant mt-1">Review your filtered inventory results before downloading</p>
            </div>
            <a href="{{ route('reports.index') }}" class="text-secondary hover:text-secondary/80 font-semibold">Back to Reports Dashboard</a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
            <div class="p-4 bg-surface-container-lowest rounded-xl shadow-sm">
                <p class="text-xs text-on-surface-variant uppercase">Records</p>
                <p class="text-2xl font-bold">{{ $summary['total_count'] }}</p>
            </div>
            <div class="p-4 bg-surface-container-lowest rounded-xl shadow-sm">
                <p class="text-xs text-on-surface-variant uppercase">Total Value</p>
                <p class="text-2xl font-bold">KSh {{ number_format($summary['total_value'],2) }}</p>
            </div>
            <div class="p-4 bg-surface-container-lowest rounded-xl shadow-sm">
                <p class="text-xs text-on-surface-variant uppercase">Report Type</p>
                <p class="text-lg font-semibold">{{ ucfirst($filters['report_type'] ?? 'all') }}</p>
            </div>
            <div class="p-4 bg-surface-container-lowest rounded-xl shadow-sm">
                <p class="text-xs text-on-surface-variant uppercase">Date Filter</p>
                <p class="text-lg font-semibold">{{ $filters['start_date'] ?? 'Any' }} - {{ $filters['end_date'] ?? 'Any' }}</p>
            </div>
        </div>

        <form action="{{ route('reports.generate') }}" method="POST" class="mb-6 flex gap-3">
            @csrf
            <input type="hidden" name="report_type" value="{{ $filters['report_type'] ?? 'all' }}" />
            <input type="hidden" name="category" value="{{ $filters['category'] ?? '' }}" />
            <input type="hidden" name="status" value="{{ $filters['status'] ?? '' }}" />
            <input type="hidden" name="start_date" value="{{ $filters['start_date'] ?? '' }}" />
            <input type="hidden" name="end_date" value="{{ $filters['end_date'] ?? '' }}" />
            <input type="hidden" name="format" value="csv" />
            <button type="submit" class="px-4 py-2 rounded-lg bg-secondary text-white font-semibold hover:opacity-90">Download CSV</button>
        </form>

        <div class="overflow-x-auto bg-surface-container-lowest rounded-xl shadow-sm border border-surface-container-high">
            <table class="min-w-full">
                <thead class="bg-surface-container-low text-on-surface-variant">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase">Item Code</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase">Name</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase">Category</th>
                        <th class="px-4 py-3 text-right text-xs font-semibold uppercase">Quantity</th>
                        <th class="px-4 py-3 text-right text-xs font-semibold uppercase">Value</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-container-low">
                    @forelse($previewItems as $item)
                        <tr class="hover:bg-surface-container-low transition-colors">
                            <td class="px-4 py-3 text-sm">{{ $item->item_code }}</td>
                            <td class="px-4 py-3 text-sm">{{ $item->item_name }}</td>
                            <td class="px-4 py-3 text-sm">{{ $item->category }}</td>
                            <td class="px-4 py-3 text-right text-sm">{{ $item->quantity }} {{ $item->unit }}</td>
                            <td class="px-4 py-3 text-right text-sm">KSh {{ number_format($item->getTotalValue(),2) }}</td>
                            <td class="px-4 py-3 text-sm">{{ ucfirst($item->status) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-on-surface-variant">No records found for selected filters.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $previewItems->links() }}
        </div>
    </div>
</x-app-layout>