<x-app-layout>
    <div class="p-8 pt-24" x-data="{ showGenerateModal: false, report_type: 'all', category: '', status: '', start_date: '', end_date: '', format: 'csv' }">
        <!-- Header Section -->
        <div class="mb-8 flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-extrabold tracking-tight text-on-surface">Inventory Reports</h1>
                <p class="text-on-surface-variant mt-1">Comprehensive analytics and insights on your pharmacy inventory</p>
            </div>
            <button type="button" @click="showGenerateModal = true" class="flex items-center gap-2 px-5 py-2.5 rounded-lg bg-secondary text-white hover:opacity-90 transition-all font-semibold text-sm shadow-md" style="background: linear-gradient(135deg, #2c694e 0%, #1f4a34 100%);">
                <span class="material-symbols-outlined text-lg">download</span>
                Generate Report
            </button>
        </div>

        <!-- Generate Report Modal -->
        <div x-show="showGenerateModal" class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center" @click="showGenerateModal = false" x-transition>
            <div class="bg-white rounded-xl shadow-2xl max-w-md w-full mx-4" @click.stop>
                <div class="p-6 border-b border-gray-200">
                    <h2 class="text-xl font-bold text-on-surface">Generate Report</h2>
                    <p class="text-sm text-on-surface-variant mt-1">Export inventory data in your preferred format</p>
                </div>

                <form action="{{ route('reports.generate') }}" method="POST" class="p-6 space-y-4">
                    @csrf

                    <!-- Report Type -->
                    <div>
                        <label for="report_type" class="block text-sm font-medium text-on-surface mb-2">Report Type</label>
                        <select name="report_type" id="report_type" x-model="report_type" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-secondary focus:border-transparent">
                            <option value="all">All Inventory</option>
                            <option value="low_stock">Low Stock Items</option>
                            <option value="expired">Expired Items</option>
                            <option value="by_category">By Category</option>
                            <option value="by_status">By Status</option>
                        </select>
                    </div>

                    <!-- Category Filter (conditional) -->
                    <div x-show="report_type === 'by_category'" x-cloak>
                        <label for="category" class="block text-sm font-medium text-on-surface mb-2">Select Category</label>
                        <select name="category" id="category" x-model="category" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-secondary focus:border-transparent">
                            <option value="">All Categories</option>
                            @foreach($categoryBreakdown as $cat => $data)
                                <option value="{{ $cat }}">{{ $cat }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Status Filter (conditional) -->
                    <div x-show="report_type === 'by_status'" x-cloak>
                        <label for="status" class="block text-sm font-medium text-on-surface mb-2">Select Status</label>
                        <select name="status" id="status" x-model="status" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-secondary focus:border-transparent">
                            <option value="">All Statuses</option>
                            @foreach($statusBreakdown as $stat => $data)
                                <option value="{{ $stat }}">{{ ucfirst($stat) }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Date Range -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        <div>
                            <label for="start_date" class="block text-sm font-medium text-on-surface mb-2">Start Date</label>
                            <input type="date" name="start_date" x-model="start_date" id="start_date" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-secondary" />
                        </div>
                        <div>
                            <label for="end_date" class="block text-sm font-medium text-on-surface mb-2">End Date</label>
                            <input type="date" name="end_date" x-model="end_date" id="end_date" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-secondary" />
                        </div>
                    </div>

                    <!-- Format Selection -->
                    <div>
                        <label class="block text-sm font-medium text-on-surface mb-2">Export Format</label>
                        <div class="flex gap-3">
                            <label class="flex items-center">
                                <input type="radio" name="format" value="csv" x-model="format" class="w-4 h-4 text-secondary">
                                <span class="ml-2 text-sm text-on-surface">CSV</span>
                            </label>
                            <label class="flex items-center">
                                <input type="radio" name="format" value="excel" x-model="format" class="w-4 h-4 text-secondary">
                                <span class="ml-2 text-sm text-on-surface">Excel</span>
                            </label>
                        </div>
                    </div>

                    <!-- Preview and Download Actions -->
                    <div class="flex gap-3 pt-4 border-t border-gray-200">
                        <button type="button" @click="showGenerateModal = false" class="flex-1 px-4 py-2 rounded-lg border border-gray-300 text-on-surface hover:bg-gray-50 transition-colors font-medium">Cancel</button>
                        <button type="submit" class="flex-1 px-4 py-2 rounded-lg bg-secondary text-white hover:opacity-90 transition-all font-medium">Download Report</button>
                    </div>
                </form>

                <form action="{{ route('reports.preview') }}" method="GET" class="p-6 border-t border-gray-200 flex gap-3">
                    <input type="hidden" name="report_type" x-model="report_type" />
                    <input type="hidden" name="category" x-model="category" />
                    <input type="hidden" name="status" x-model="status" />
                    <input type="hidden" name="start_date" x-model="start_date" />
                    <input type="hidden" name="end_date" x-model="end_date" />
                    <button type="submit" class="flex-1 px-4 py-2 rounded-lg bg-primary text-white hover:opacity-90 transition-all font-medium">Preview Report</button>
                </form>
            </div>
        </div>

        <!-- Key Metrics Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6 mb-8">
            <!-- Total Items -->
            <div class="bg-surface-container-lowest p-6 rounded-xl shadow-sm border border-transparent hover:border-primary/20 transition-all">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-on-surface-variant text-sm font-medium mb-1">Total Items</p>
                        <h3 class="text-3xl font-bold text-on-surface">{{ $totalItems }}</h3>
                    </div>
                    <div class="p-3 rounded-full bg-primary-container text-on-primary-container">
                        <span class="material-symbols-outlined">inventory_2</span>
                    </div>
                </div>
            </div>

            <!-- Total Value -->
            <div class="bg-surface-container-lowest p-6 rounded-xl shadow-sm border border-transparent hover:border-secondary/20 transition-all">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-on-surface-variant text-sm font-medium mb-1">Total Value</p>
                        <h3 class="text-3xl font-bold text-secondary">KSh {{ number_format($totalValue, 2) }}</h3>
                    </div>
                    <div class="p-3 rounded-full bg-secondary-container text-on-secondary-container">
                        <span class="material-symbols-outlined">payments</span>
                    </div>
                </div>
            </div>

            <!-- Active Items -->
            <div class="bg-surface-container-lowest p-6 rounded-xl shadow-sm border border-transparent hover:border-green-500/20 transition-all">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-on-surface-variant text-sm font-medium mb-1">Active Items</p>
                        <h3 class="text-3xl font-bold text-green-600">{{ $activeCount }}</h3>
                    </div>
                    <div class="p-3 rounded-full bg-green-100 text-green-700">
                        <span class="material-symbols-outlined">check_circle</span>
                    </div>
                </div>
            </div>

            <!-- Low Stock Alerts -->
            <div class="bg-surface-container-lowest p-6 rounded-xl shadow-sm border border-transparent hover:border-error/20 transition-all">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-on-surface-variant text-sm font-medium mb-1">Low Stock</p>
                        <h3 class="text-3xl font-bold text-error">{{ $lowStockCount }}</h3>
                    </div>
                    <div class="p-3 rounded-full bg-error-container text-on-error-container">
                        <span class="material-symbols-outlined">warning</span>
                    </div>
                </div>
            </div>

            <!-- Expired Items -->
            <div class="bg-surface-container-lowest p-6 rounded-xl shadow-sm border border-transparent hover:border-error/20 transition-all">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-on-surface-variant text-sm font-medium mb-1">Expired</p>
                        <h3 class="text-3xl font-bold text-error">{{ $expiredCount }}</h3>
                    </div>
                    <div class="p-3 rounded-full bg-error-container/30 text-error">
                        <span class="material-symbols-outlined">event_busy</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts and Details Section -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
            <!-- Category Breakdown -->
            <div class="lg:col-span-2 bg-surface-container-lowest rounded-xl shadow-sm border border-surface-container-high p-6">
                <h2 class="text-lg font-bold text-on-surface mb-4">Category Breakdown</h2>
                <div class="space-y-4">
                    @forelse($categoryBreakdown as $category => $data)
                        <div class="flex items-center justify-between p-3 rounded-lg bg-surface-container-low hover:bg-surface-container transition-colors">
                            <div class="flex-1">
                                <p class="font-semibold text-on-surface text-sm">{{ $category }}</p>
                                <p class="text-xs text-on-surface-variant">{{ $data['count'] }} items • Avg: KSh {{ number_format($data['avg_price'], 2) }}</p>
                            </div>
                            <div class="text-right">
                                <p class="font-bold text-secondary">KSh {{ number_format($data['total_value'], 2) }}</p>
                                <div class="w-24 h-1.5 bg-surface-container-high rounded-full mt-2 overflow-hidden">
                                    <div class="h-full bg-secondary" style="width: {{ min(100, ($data['total_value'] / $totalValue) * 100) }}%"></div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-on-surface-variant text-sm text-center py-8">No category data available</p>
                    @endforelse
                </div>
            </div>

            <!-- Status Breakdown -->
            <div class="bg-surface-container-lowest rounded-xl shadow-sm border border-surface-container-high p-6">
                <h2 class="text-lg font-bold text-on-surface mb-4">Status Overview</h2>
                <div class="space-y-3">
                    @forelse($statusBreakdown as $status => $data)
                        <div class="p-3 rounded-lg bg-surface-container-low">
                            <div class="flex justify-between items-center mb-2">
                                <span class="capitalize text-sm font-semibold text-on-surface">{{ $status }}</span>
                                <span class="text-xs font-bold px-2 py-1 rounded-full @if($status === 'active') bg-green-100 text-green-700 @else bg-surface-container-high text-on-surface-variant @endif">
                                    {{ $data['count'] }}
                                </span>
                            </div>
                            <p class="text-xs text-secondary font-semibold">KSh {{ number_format($data['total_value'], 2) }}</p>
                        </div>
                    @empty
                        <p class="text-on-surface-variant text-sm text-center py-6">No status data available</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Top Items by Value -->
        <div class="bg-surface-container-lowest rounded-xl shadow-sm border border-surface-container-high p-6 mb-8">
            <h2 class="text-lg font-bold text-on-surface mb-4">Top 10 Items by Value</h2>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-surface-container-low text-on-surface-variant border-b border-surface-container-high">
                        <tr>
                            <th class="px-4 py-3 text-left font-semibold">Item Name</th>
                            <th class="px-4 py-3 text-left font-semibold">Category</th>
                            <th class="px-4 py-3 text-right font-semibold">Quantity</th>
                            <th class="px-4 py-3 text-right font-semibold">Unit Price</th>
                            <th class="px-4 py-3 text-right font-semibold">Total Value</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-surface-container-low">
                        @forelse($topItems as $item)
                            <tr class="hover:bg-surface-container-low transition-colors">
                                <td class="px-4 py-3 font-semibold text-on-surface">{{ $item['item_name'] }}</td>
                                <td class="px-4 py-3 text-on-surface-variant">{{ $item['category'] }}</td>
                                <td class="px-4 py-3 text-right text-on-surface">{{ $item['quantity'] }}</td>
                                <td class="px-4 py-3 text-right text-on-surface">KSh {{ number_format($item['unit_price'], 2) }}</td>
                                <td class="px-4 py-3 text-right font-bold text-secondary">KSh {{ number_format($item['total_value'], 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-8 text-center text-on-surface-variant">No items available</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Low Stock Items -->
        @if($lowStockItems->count() > 0)
        <div class="bg-surface-container-lowest rounded-xl shadow-sm border border-error/20 p-6 mb-8">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-bold text-error flex items-center gap-2">
                    <span class="material-symbols-outlined">warning</span>
                    Low Stock Items
                </h2>
                <span class="text-xs font-bold px-3 py-1 rounded-full bg-error-container text-on-error-container">{{ $lowStockItems->count() }} items</span>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($lowStockItems as $item)
                    <div class="p-4 rounded-lg bg-error/5 border border-error/20">
                        <div class="flex justify-between items-start mb-2">
                            <div>
                                <p class="font-semibold text-on-surface">{{ $item->item_name }}</p>
                                <p class="text-xs text-on-surface-variant">{{ $item->category }}</p>
                            </div>
                            <span class="text-xs font-bold px-2 py-1 rounded-full bg-error-container text-on-error-container">{{ $item->quantity }} {{ $item->unit }}</span>
                        </div>
                        <div class="flex justify-between text-xs mb-2">
                            <span class="text-on-surface-variant">Reorder Level: {{ $item->reorder_level }}</span>
                            <span class="font-semibold text-error">{{ round(($item->quantity / $item->reorder_level) * 100) }}%</span>
                        </div>
                        <div class="w-full bg-surface-container-high h-1.5 rounded-full overflow-hidden">
                            <div class="bg-error h-full" style="width: {{ min(100, ($item->quantity / $item->reorder_level) * 100) }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Expiring Soon Items -->
        @if($expiringItems->count() > 0)
        <div class="bg-surface-container-lowest rounded-xl shadow-sm border border-tertiary-container/20 p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-bold text-tertiary-container flex items-center gap-2">
                    <span class="material-symbols-outlined">event_busy</span>
                    Expiring Soon (30 Days)
                </h2>
                <span class="text-xs font-bold px-3 py-1 rounded-full bg-tertiary-fixed text-on-tertiary-fixed">{{ $expiringItems->count() }} items</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-surface-container-low text-on-surface-variant border-b border-surface-container-high">
                        <tr>
                            <th class="px-4 py-3 text-left font-semibold">Item Name</th>
                            <th class="px-4 py-3 text-left font-semibold">Batch #</th>
                            <th class="px-4 py-3 text-center font-semibold">Expiry Date</th>
                            <th class="px-4 py-3 text-right font-semibold">Quantity</th>
                            <th class="px-4 py-3 text-right font-semibold">Days Left</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-surface-container-low">
                        @foreach($expiringItems as $item)
                            <tr class="hover:bg-surface-container-low transition-colors">
                                <td class="px-4 py-3 font-semibold text-on-surface">{{ $item->item_name }}</td>
                                <td class="px-4 py-3 text-on-surface-variant font-mono text-xs">{{ $item->batch_number }}</td>
                                <td class="px-4 py-3 text-center">
                                    <span class="px-2 py-1 rounded-full text-xs font-bold @if($item->isExpired()) bg-error-container text-on-error-container @elseif($item->expiry_date->diffInDays() <= 7) bg-error/20 text-error @else bg-tertiary-fixed/20 text-tertiary @endif">
                                        {{ $item->expiry_date->format('M d, Y') }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-right text-on-surface">{{ $item->quantity }} {{ $item->unit }}</td>
                                <td class="px-4 py-3 text-right font-bold @if($item->isExpired()) text-error @elseif($item->expiry_date->diffInDays() <= 7) text-error @else text-tertiary @endif">
                                    @if($item->isExpired())
                                        <span class="text-error">EXPIRED</span>
                                    @else
                                        {{ $item->expiry_date->diffInDays() }} days
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif
    </div>
</x-app-layout>