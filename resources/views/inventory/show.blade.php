<x-app-layout>
    <div class="p-8 pt-24">
        <div class="max-w-4xl mx-auto">
            <!-- Header -->
            <div class="mb-8 flex justify-between items-center">
                <div>
                    <h1 class="text-3xl font-extrabold tracking-tight text-on-surface">{{ $inventory->item_name }}</h1>
                    <p class="text-on-surface-variant mt-1">Item Code: <span class="font-mono font-semibold">{{ $inventory->item_code }}</span></p>
                </div>
                <div class="flex gap-2">
                    @can('inventory.manage')
                    <a href="{{ route('inventory.edit', $inventory) }}" class="px-5 py-2.5 rounded-lg bg-primary text-white font-semibold hover:opacity-90 transition-all flex items-center gap-2" style="background: linear-gradient(135deg, #005050 0%, #006a6a 100%);">
                        <span class="material-symbols-outlined text-lg">edit</span>
                        Edit
                    </a>
                    @endcan
                    <a href="{{ route('inventory.index') }}" class="px-5 py-2.5 rounded-lg border border-outline-variant text-on-surface font-semibold hover:bg-surface-container-low transition-all flex items-center gap-2">
                        <span class="material-symbols-outlined text-lg">arrow_back</span>
                        Back
                    </a>
                </div>
            </div>

            <!-- Main Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Left Column - Main Details -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Basic Information Card -->
                    <div class="bg-surface-container-lowest rounded-xl shadow-sm border border-surface-container-high p-6">
                        <h2 class="text-lg font-bold text-on-surface mb-4 flex items-center gap-2">
                            <span class="material-symbols-outlined text-primary">info</span>
                            Basic Information
                        </h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <p class="text-sm text-on-surface-variant font-medium">Item Name</p>
                                <p class="text-lg font-bold text-on-surface mt-1">{{ $inventory->item_name }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-on-surface-variant font-medium">Item Code</p>
                                <p class="text-lg font-mono font-bold text-on-surface mt-1">{{ $inventory->item_code }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-on-surface-variant font-medium">Category</p>
                                <p class="text-lg font-bold text-on-surface mt-1">
                                    <span class="inline-block px-3 py-1 rounded-full text-sm bg-blue-100 text-blue-800">{{ ucfirst($inventory->category) }}</span>
                                </p>
                            </div>
                            <div>
                                <p class="text-sm text-on-surface-variant font-medium">Classification</p>
                                <p class="text-lg font-bold text-on-surface mt-1">
                                    <span class="inline-block px-3 py-1 rounded-full text-sm bg-teal-100 text-teal-800">{{ $inventory->classification ?? 'General' }}</span>
                                </p>
                            </div>
                            <div>
                                <p class="text-sm text-on-surface-variant font-medium">Status</p>
                                <p class="text-lg font-bold text-on-surface mt-1">
                                    <span class="inline-block px-3 py-1 rounded-full text-sm @if($inventory->status === 'active') bg-green-100 text-green-800 @elseif($inventory->status === 'inactive') bg-yellow-100 text-yellow-800 @else bg-red-100 text-red-800 @endif">{{ ucfirst($inventory->status) }}</span>
                                </p>
                            </div>
                        </div>
                        @if($inventory->description)
                            <div class="mt-6 pt-6 border-t border-surface-container">
                                <p class="text-sm text-on-surface-variant font-medium mb-2">Description</p>
                                <p class="text-on-surface">{{ $inventory->description }}</p>
                            </div>
                        @endif
                    </div>

                    <!-- Inventory Details Card -->
                    <div class="bg-surface-container-lowest rounded-xl shadow-sm border border-surface-container-high p-6">
                        <h2 class="text-lg font-bold text-on-surface mb-4 flex items-center gap-2">
                            <span class="material-symbols-outlined text-primary">inventory_2</span>
                            Inventory Details
                        </h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <p class="text-sm text-on-surface-variant font-medium">Current Quantity</p>
                                <p class="text-3xl font-bold text-on-surface mt-1">{{ $inventory->quantity }} <span class="text-lg text-on-surface-variant">{{ $inventory->unit }}</span></p>
                                @if($inventory->isLowStock())
                                    <p class="text-sm text-error font-semibold mt-2">⚠️ Low Stock Alert</p>
                                @endif
                            </div>
                            <div>
                                <p class="text-sm text-on-surface-variant font-medium">Reorder Level</p>
                                <p class="text-3xl font-bold text-on-surface mt-1">{{ $inventory->reorder_level }} <span class="text-lg text-on-surface-variant">{{ $inventory->unit }}</span></p>
                            </div>
                            <div>
                                <p class="text-sm text-on-surface-variant font-medium">Unit Price</p>
                                <p class="text-3xl font-bold text-on-surface mt-1">KSh {{ number_format($inventory->unit_price, 2) }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-on-surface-variant font-medium">Total Value</p>
                                <p class="text-3xl font-bold text-secondary mt-1">KSh {{ number_format($inventory->getTotalValue(), 2) }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Supply Chain Card -->
                    <div class="bg-surface-container-lowest rounded-xl shadow-sm border border-surface-container-high p-6">
                        <h2 class="text-lg font-bold text-on-surface mb-4 flex items-center gap-2">
                            <span class="material-symbols-outlined text-primary">local_shipping</span>
                            Supply Chain Details
                        </h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <p class="text-sm text-on-surface-variant font-medium">Supplier</p>
                                <p class="text-lg font-bold text-on-surface mt-1">{{ $inventory->supplier ?? 'Not Specified' }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-on-surface-variant font-medium">Batch Number</p>
                                <p class="text-lg font-mono font-bold text-on-surface mt-1">{{ $inventory->batch_number ?? 'N/A' }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-on-surface-variant font-medium">Expiry Date</p>
                                @if($inventory->expiry_date)
                                    <p class="text-lg font-bold mt-1 @if($inventory->isExpired()) text-error @else text-on-surface @endif">
                                        {{ $inventory->expiry_date->format('M d, Y') }}
                                        @if($inventory->isExpired())
                                            <span class="text-sm text-error font-semibold">(Expired)</span>
                                        @endif
                                    </p>
                                @else
                                    <p class="text-lg font-bold text-on-surface mt-1">N/A</p>
                                @endif
                            </div>
                            <div>
                                <p class="text-sm text-on-surface-variant font-medium">Last Restocked</p>
                                <p class="text-lg font-bold text-on-surface mt-1">
                                    {{ $inventory->last_restocked_at?->format('M d, Y H:i') ?? 'Never' }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column - Summary Card -->
                <div class="space-y-6">
                    <!-- Quick Stats -->
                    <div class="bg-surface-container-lowest rounded-xl shadow-sm border border-surface-container-high p-6 space-y-4">
                        <div class="flex items-center justify-between p-3 bg-surface-container-high rounded-lg">
                            <span class="text-sm font-medium text-on-surface-variant">Stock Status</span>
                            @if($inventory->isExpired())
                                <span class="px-2 py-1 rounded-full text-xs font-bold bg-error-container text-on-error-container">EXPIRED</span>
                            @elseif($inventory->isLowStock())
                                <span class="px-2 py-1 rounded-full text-xs font-bold bg-error-container text-on-error-container">LOW</span>
                            @else
                                <span class="px-2 py-1 rounded-full text-xs font-bold bg-secondary-container text-on-secondary-container">OK</span>
                            @endif
                        </div>

                        <div>
                            <p class="text-xs text-on-surface-variant font-semibold uppercase tracking-wide mb-2">Stock Level</p>
                            <div class="w-full bg-surface-container h-3 rounded-full overflow-hidden">
                                <div class="@if($inventory->isLowStock()) bg-error @else bg-secondary @endif h-full" style="width: {{ min(100, ($inventory->quantity / max(1, $inventory->reorder_level * 2)) * 100) }}%"></div>
                            </div>
                            <p class="text-xs text-on-surface-variant mt-2">{{ round(($inventory->quantity / max(1, $inventory->reorder_level * 2)) * 100) }}% of target</p>
                        </div>

                        <hr class="border-surface-container">

                        <div class="pt-2">
                            <p class="text-xs text-on-surface-variant font-semibold uppercase tracking-wide mb-1">Created</p>
                            <p class="text-sm font-bold text-on-surface">{{ $inventory->created_at->format('M d, Y') }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-on-surface-variant font-semibold uppercase tracking-wide mb-1">Last Updated</p>
                            <p class="text-sm font-bold text-on-surface">{{ $inventory->updated_at->format('M d, Y H:i') }}</p>
                        </div>
                    </div>

                    <!-- Action Card -->
                    @can('inventory.manage')
                    <div class="bg-surface-container-lowest rounded-xl shadow-sm border border-surface-container-high p-6">
                        <form action="{{ route('inventory.destroy', $inventory) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this item?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full px-4 py-3 rounded-lg bg-error text-white font-semibold hover:opacity-90 transition-all flex items-center justify-center gap-2">
                                <span class="material-symbols-outlined">delete</span>
                                Delete Item
                            </button>
                        </form>
                    </div>
                    @endcan
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
