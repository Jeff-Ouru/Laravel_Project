<x-app-layout>
    <div class="p-8 pt-24">
        <!-- Header Section -->
        <div class="mb-8 flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-extrabold tracking-tight text-on-surface">Inventory Management</h1>
                <p class="text-on-surface-variant mt-1">Manage your pharmacy inventory items</p>
            </div>
            <div class="flex gap-3">
                @can('inventory.manage')
                <form action="{{ route('inventory.send-low-stock-notifications') }}" method="POST" class="inline-block">
                    @csrf
                    <button type="submit" class="flex items-center gap-2 px-4 py-2.5 rounded-lg border border-error text-error hover:bg-error hover:text-white transition-all font-semibold text-sm">
                        <span class="material-symbols-outlined text-lg">notifications</span>
                        Send Low Stock Alerts
                    </button>
                </form>
                @endcan
                <button class="flex items-center gap-2 px-4 py-2.5 rounded-lg border border-outline-variant text-on-surface hover:bg-surface-container-low transition-all font-semibold text-sm">
                    <span class="material-symbols-outlined text-lg">ios_share</span>
                    Export Report
                </button>
                @can('inventory.manage')
                <a href="{{ route('inventory.create') }}" class="flex items-center gap-2 px-5 py-2.5 rounded-lg bg-primary text-white hover:opacity-90 transition-all font-semibold text-sm shadow-md" style="background: linear-gradient(135deg, #005050 0%, #006a6a 100%);">
                    <span class="material-symbols-outlined text-lg">add</span>
                    Add New Stock
                </a>
                @endcan
            </div>
        </div>

        <!-- Summary Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-surface-container-lowest p-6 rounded-xl shadow-sm border border-transparent">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-on-surface-variant text-sm font-medium mb-1">Total SKU Count</p>
                        <h3 class="text-2xl font-bold text-on-surface">{{ $inventory->total() }}</h3>
                    </div>
                    <div class="p-3 rounded-full bg-surface-container text-primary">
                        <span class="material-symbols-outlined">inventory</span>
                    </div>
                </div>
            </div>
            <div class="bg-surface-container-lowest p-6 rounded-xl shadow-sm border border-transparent">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-on-surface-variant text-sm font-medium mb-1">Low Stock Alerts</p>
                        <h3 class="text-2xl font-bold text-error">{{ $lowStockCount }}</h3>
                    </div>
                    <div class="p-3 rounded-full bg-error-container text-on-error-container">
                        <span class="material-symbols-outlined">error</span>
                    </div>
                </div>
            </div>
            <div class="bg-surface-container-lowest p-6 rounded-xl shadow-sm border border-transparent">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-on-surface-variant text-sm font-medium mb-1">Expiring Soon</p>
                        <h3 class="text-2xl font-bold text-tertiary-container">{{ $expiredCount }}</h3>
                    </div>
                    <div class="p-3 rounded-full bg-tertiary-fixed text-on-tertiary-fixed">
                        <span class="material-symbols-outlined">event_busy</span>
                    </div>
                </div>
            </div>
            <div class="bg-surface-container-lowest p-6 rounded-xl shadow-sm border border-transparent">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-on-surface-variant text-sm font-medium mb-1">Inventory Value</p>
                        <h3 class="text-2xl font-bold text-secondary">KSh {{ number_format($totalValue, 2) }}</h3>
                    </div>
                    <div class="p-3 rounded-full bg-secondary-container text-on-secondary-container">
                        <span class="material-symbols-outlined">payments</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Success Message -->
        @if(session('success'))
            <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-800 rounded-lg flex items-center gap-3">
                <span class="material-symbols-outlined text-green-600">check_circle</span>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <!-- Info Message -->
        @if(session('info'))
            <div class="mb-6 p-4 bg-blue-50 border border-blue-200 text-blue-800 rounded-lg flex items-center gap-3">
                <span class="material-symbols-outlined text-blue-600">info</span>
                <span>{{ session('info') }}</span>
            </div>
        @endif

        <!-- Error Message -->
        @if(session('error'))
            <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-800 rounded-lg flex items-center gap-3">
                <span class="material-symbols-outlined text-red-600">error</span>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        <!-- Expired Medications Alert -->
        @if($expiredCount > 0)
            <div class="mb-6 p-6 bg-orange-50 border-l-4 border-orange-500 rounded-lg">
                <div class="flex items-start gap-4">
                    <div class="flex-shrink-0">
                        <span class="material-symbols-outlined text-2xl text-orange-600">warning</span>
                    </div>
                    <div class="flex-1">
                        <h3 class="text-lg font-bold text-orange-900 mb-3">⚠️ Expired Medications Alert</h3>
                        <p class="text-orange-800 mb-4">{{ $expiredCount }} medication(s) have expired and must be removed from inventory immediately.</p>
                        
                        <div class="space-y-2 mb-4">
                            @foreach($expiredItems as $item)
                                <div class="bg-white p-3 rounded border border-orange-200">
                                    <div class="flex justify-between items-start">
                                        <div>
                                            <p class="font-semibold text-on-surface">{{ $item->item_name }} ({{ $item->item_code }})</p>
                                            <p class="text-sm text-on-surface-variant">Stock: {{ $item->quantity }} {{ $item->unit }} • Category: {{ $item->category }}</p>
                                        </div>
                                        <span class="px-2.5 py-1 rounded-full text-xs font-bold uppercase bg-orange-200 text-orange-900">Expired</span>
                                    </div>
                                    <p class="text-xs text-orange-700 mt-1">Expiry Date: {{ $item->expiry_date->format('M d, Y') }}</p>
                                </div>
                            @endforeach
                        </div>
                        
                        <p class="text-sm text-orange-700 font-semibold">Action Required: Remove these items from shelves immediately to ensure patient safety and compliance.</p>
                    </div>
                </div>
            </div>
        @endif

        <!-- Inventory Table Section -->
        <div class="bg-surface-container-lowest rounded-xl overflow-hidden shadow-sm border border-surface-container-high">
            <table class="w-full text-left border-collapse">
                <thead class="bg-surface-container-low text-on-surface-variant">
                    <tr>
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider">Item Code</th>
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider">Item Name</th>
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider">Category</th>
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider">Stock Level</th>
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider">Unit Price</th>
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider">Total Value</th>
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider">Status</th>
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-container-low">
                    @forelse($inventory as $item)
                        <tr class="@if($item->isExpired()) bg-error/5 hover:bg-error/10 @else hover:bg-surface-container-low @endif transition-colors group">
                            <td class="px-6 py-5 @if($item->isExpired()) border-l-4 border-error @endif">
                                <span class="font-mono text-sm text-on-surface">{{ $item->item_code }}</span>
                            </td>
                            <td class="px-6 py-5">
                                <span class="font-bold text-on-surface">{{ $item->item_name }}</span>
                            </td>
                            <td class="px-6 py-5">
                                <span class="text-sm font-medium text-on-surface-variant">{{ $item->category }}</span>
                            </td>
                            <td class="px-6 py-5 min-w-[180px]">
                                <div class="flex flex-col gap-1.5">
                                    <div class="flex justify-between text-[10px] font-bold">
                                        <span class="@if($item->isLowStock()) text-error @else text-on-surface @endif">{{ $item->quantity }} {{ $item->unit }}</span>
                                        <span class="text-outline">Min: {{ $item->reorder_level }}</span>
                                    </div>
                                    <div class="w-full bg-surface-container-high h-1.5 rounded-full overflow-hidden">
                                        <div class="@if($item->isLowStock()) bg-error @else bg-secondary @endif h-full" style="width: {{ min(100, ($item->quantity / max(1, $item->reorder_level * 2)) * 100) }}%"></div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-5">
                                <span class="text-sm font-medium">KSh {{ number_format($item->unit_price, 2) }}</span>
                            </td>
                            <td class="px-6 py-5">
                                <span class="text-sm font-bold text-on-surface">KSh {{ number_format($item->total_value, 2) }}</span>
                            </td>
                            <td class="px-6 py-5">
                                @if($item->isExpired())
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase bg-error-container text-on-error-container">Expired</span>
                                @elseif($item->isLowStock())
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase bg-error-container text-on-error-container">Low Stock</span>
                                @elseif($item->status === 'active')
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase bg-secondary-container text-on-secondary-container">In Stock</span>
                                @elseif($item->status === 'inactive')
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase bg-surface-container-high text-on-surface-variant">Inactive</span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase bg-outline-variant text-on-surface-variant">Discontinued</span>
                                @endif
                            </td>
                            <td class="px-6 py-5 text-sm space-x-2">
                                @can('inventory.manage')
                                <button onclick="openSellModal({{ $item->id }}, '{{ $item->item_name }}', {{ $item->unit_price }}, '{{ $item->unit }}')" class="text-green-600 hover:text-green-800 font-semibold inline-block" title="Sell item">
                                    <span class="material-symbols-outlined text-base">shopping_cart</span>
                                </button>
                                @endcan
                                @if($item->latestSale)
                                    <a href="{{ route('inventory.receipt', $item->latestSale) }}" class="text-blue-600 hover:text-blue-800 font-semibold inline-block" title="Download receipt">
                                        <span class="material-symbols-outlined text-base">receipt_long</span>
                                    </a>
                                @else
                                    <span class="text-on-surface-variant opacity-50 inline-block" title="No receipt available yet">
                                        <span class="material-symbols-outlined text-base">receipt_long</span>
                                    </span>
                                @endif
                                @can('inventory.manage')
                                <a href="{{ route('inventory.edit', $item) }}" class="text-primary hover:text-primary/80 font-semibold inline-block">
                                    <span class="material-symbols-outlined text-base">edit</span>
                                </a>
                                @endcan
                                <a href="{{ route('inventory.show', $item) }}" class="text-secondary hover:text-secondary/80 font-semibold inline-block">
                                    <span class="material-symbols-outlined text-base">visibility</span>
                                </a>

                                @can('inventory.manage')
                                <form action="{{ route('inventory.destroy', $item) }}" method="POST" class="inline-block" onsubmit="return confirm('Are you sure?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-error hover:text-error/80 font-semibold">
                                        <span class="material-symbols-outlined text-base">delete</span>
                                    </button>
                                </form>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center gap-3">
                                    <span class="material-symbols-outlined text-5xl text-on-surface-variant opacity-50">inventory_2</span>
                                    <p class="text-on-surface-variant font-medium">No inventory items found</p>
                                    @can('inventory.manage')
                                    <a href="{{ route('inventory.create') }}" class="text-primary hover:text-primary/80 font-semibold mt-2">Create your first item</a>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="mt-8">
            {{ $inventory->links() }}
        </div>

        <!-- Sell Modal -->
        <div id="sellModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50">
            <div class="bg-white rounded-lg p-8 max-w-md w-full mx-4">
                <h2 class="text-2xl font-bold text-on-surface mb-6">Sell Inventory Item</h2>
                
                <form action="{{ route('inventory.sell') }}" method="POST" id="sellForm">
                    @csrf
                    
                    <input type="hidden" name="item_id" id="sellItemId">
                    
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-on-surface-variant mb-2">Item</label>
                        <p class="text-lg font-semibold text-on-surface" id="sellItemName"></p>
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-on-surface-variant mb-2">Unit Price</label>
                        <p class="text-base text-on-surface">KSh <span id="sellItemPrice"></span></p>
                    </div>
                    
                    <div class="mb-6">
                        <label for="quantitySold" class="block text-sm font-medium text-on-surface-variant mb-2">Quantity to Sell</label>
                        <div class="flex gap-2">
                            <input 
                                type="number" 
                                id="quantitySold" 
                                name="quantity_sold" 
                                min="1" 
                                required
                                placeholder="Enter quantity"
                                class="flex-1 px-4 py-2 border border-outline rounded-lg focus:outline-none focus:ring-2 focus:ring-primary"
                                onchange="updateSaleTotal()"
                            >
                            <span id="sellItemUnit" class="py-2 text-on-surface-variant font-medium"></span>
                        </div>
                    </div>
                    
                    <div class="mb-6 p-4 bg-surface-container-low rounded-lg">
                        <p class="text-sm text-on-surface-variant mb-1">Total Sale Price</p>
                        <p class="text-2xl font-bold text-secondary">KSh <span id="saleTotalPrice">0.00</span></p>
                    </div>
                    
                    <div class="flex gap-3">
                        <button 
                            type="button" 
                            onclick="closeSellModal()"
                            class="flex-1 px-4 py-2 rounded-lg border border-outline text-on-surface hover:bg-surface-container-low transition-colors font-semibold"
                        >
                            Cancel
                        </button>
                        <button 
                            type="submit"
                            class="flex-1 px-4 py-2 rounded-lg bg-green-600 text-white hover:bg-green-700 transition-colors font-semibold"
                        >
                            Confirm Sale
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <script>
            function openSellModal(itemId, itemName, unitPrice, unit) {
                document.getElementById('sellItemId').value = itemId;
                document.getElementById('sellItemName').textContent = itemName;
                document.getElementById('sellItemPrice').textContent = unitPrice.toFixed(2);
                document.getElementById('sellItemUnit').textContent = unit;
                document.getElementById('quantitySold').value = '';
                document.getElementById('saleTotalPrice').textContent = '0.00';
                document.getElementById('sellModal').classList.remove('hidden');
            }

            function closeSellModal() {
                document.getElementById('sellModal').classList.add('hidden');
            }

            function updateSaleTotal() {
                const quantity = document.getElementById('quantitySold').value;
                const price = parseFloat(document.getElementById('sellItemPrice').textContent);
                const total = (quantity * price).toFixed(2);
                document.getElementById('saleTotalPrice').textContent = total;
            }

            // Close modal when pressing Escape
            document.addEventListener('keydown', function(event) {
                if (event.key === 'Escape') {
                    closeSellModal();
                }
            });
        </script>
    </div>
</x-app-layout>