<x-app-layout>
    <div class="p-8 pt-24">
        <div class="max-w-2xl mx-auto">
            <!-- Header -->
            <div class="mb-8">
                <h1 class="text-3xl font-extrabold tracking-tight text-on-surface">Edit Inventory Item</h1>
                <p class="text-on-surface-variant mt-1">Update item details</p>
            </div>

            <!-- Form Card -->
            <div class="bg-surface-container-lowest rounded-xl shadow-sm border border-surface-container-high p-8">
                <form action="{{ route('inventory.update', $inventory) }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <!-- Item Name -->
                    <div>
                        <label for="item_name" class="block text-sm font-semibold text-on-surface mb-2">Item Name *</label>
                        <input type="text" name="item_name" id="item_name" 
                            class="w-full px-4 py-2 rounded-lg border border-outline-variant focus:ring-2 focus:ring-primary @error('item_name') border-error @enderror"
                            value="{{ old('item_name', $inventory->item_name) }}" required>
                        @error('item_name')
                            <p class="text-error text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Item Code -->
                    <div>
                        <label for="item_code" class="block text-sm font-semibold text-on-surface mb-2">Item Code *</label>
                        <input type="text" name="item_code" id="item_code" 
                            class="w-full px-4 py-2 rounded-lg border border-outline-variant focus:ring-2 focus:ring-primary @error('item_code') border-error @enderror"
                            value="{{ old('item_code', $inventory->item_code) }}" required>
                        @error('item_code')
                            <p class="text-error text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Description -->
                    <div>
                        <label for="description" class="block text-sm font-semibold text-on-surface mb-2">Description</label>
                        <textarea name="description" id="description" 
                            class="w-full px-4 py-2 rounded-lg border border-outline-variant focus:ring-2 focus:ring-primary"
                            rows="3">{{ old('description', $inventory->description) }}</textarea>
                    </div>

                    <!-- Two Column Grid -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Quantity -->
                        <div>
                            <label for="quantity" class="block text-sm font-semibold text-on-surface mb-2">Quantity *</label>
                            <input type="number" name="quantity" id="quantity" min="0"
                                class="w-full px-4 py-2 rounded-lg border border-outline-variant focus:ring-2 focus:ring-primary @error('quantity') border-error @enderror"
                                value="{{ old('quantity', $inventory->quantity) }}" required>
                            @error('quantity')
                                <p class="text-error text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Unit -->
                        <div>
                            <label for="unit" class="block text-sm font-semibold text-on-surface mb-2">Unit *</label>
                            <input type="text" name="unit" id="unit"
                                class="w-full px-4 py-2 rounded-lg border border-outline-variant focus:ring-2 focus:ring-primary @error('unit') border-error @enderror"
                                value="{{ old('unit', $inventory->unit) }}" required>
                            @error('unit')
                                <p class="text-error text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Two Column Grid -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Unit Price -->
                        <div>
                            <label for="unit_price" class="block text-sm font-semibold text-on-surface mb-2">Unit Price ($) *</label>
                            <input type="number" name="unit_price" id="unit_price" min="0" step="0.01"
                                class="w-full px-4 py-2 rounded-lg border border-outline-variant focus:ring-2 focus:ring-primary @error('unit_price') border-error @enderror"
                                value="{{ old('unit_price', $inventory->unit_price) }}" required>
                            @error('unit_price')
                                <p class="text-error text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Reorder Level -->
                        <div>
                            <label for="reorder_level" class="block text-sm font-semibold text-on-surface mb-2">Reorder Level *</label>
                            <input type="number" name="reorder_level" id="reorder_level" min="0" step="0.01"
                                class="w-full px-4 py-2 rounded-lg border border-outline-variant focus:ring-2 focus:ring-primary @error('reorder_level') border-error @enderror"
                                value="{{ old('reorder_level', $inventory->reorder_level) }}" required>
                            @error('reorder_level')
                                <p class="text-error text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Two Column Grid -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Expiry Date -->
                        <div>
                            <label for="expiry_date" class="block text-sm font-semibold text-on-surface mb-2">Expiry Date</label>
                            <input type="date" name="expiry_date" id="expiry_date"
                                class="w-full px-4 py-2 rounded-lg border border-outline-variant focus:ring-2 focus:ring-primary"
                                value="{{ old('expiry_date', $inventory->expiry_date?->format('Y-m-d')) }}">
                        </div>

                        <!-- Batch Number -->
                        <div>
                            <label for="batch_number" class="block text-sm font-semibold text-on-surface mb-2">Batch Number</label>
                            <input type="text" name="batch_number" id="batch_number"
                                class="w-full px-4 py-2 rounded-lg border border-outline-variant focus:ring-2 focus:ring-primary"
                                value="{{ old('batch_number', $inventory->batch_number) }}">
                        </div>
                    </div>

                    <!-- Two Column Grid -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Supplier -->
                        <div>
                            <label for="classification" class="block text-sm font-semibold text-on-surface mb-2">Drug Classification *</label>
                            <select name="classification" id="classification"
                                class="w-full px-4 py-2 rounded-lg border border-outline-variant focus:ring-2 focus:ring-primary @error('classification') border-error @enderror" required>
                                <option value="">Select a classification</option>
                                <option value="Analgesics" {{ old('classification', $inventory->classification) === 'Analgesics' ? 'selected' : '' }}>Analgesics</option>
                                <option value="Antibiotics" {{ old('classification', $inventory->classification) === 'Antibiotics' ? 'selected' : '' }}>Antibiotics</option>
                                <option value="Antihistamines" {{ old('classification', $inventory->classification) === 'Antihistamines' ? 'selected' : '' }}>Antihistamines</option>
                                <option value="Antipyretics" {{ old('classification', $inventory->classification) === 'Antipyretics' ? 'selected' : '' }}>Antipyretics</option>
                                <option value="Cardiovascular" {{ old('classification', $inventory->classification) === 'Cardiovascular' ? 'selected' : '' }}>Cardiovascular</option>
                                <option value="Vitamins" {{ old('classification', $inventory->classification) === 'Vitamins' ? 'selected' : '' }}>Vitamins</option>
                                <option value="Respiratory" {{ old('classification', $inventory->classification) === 'Respiratory' ? 'selected' : '' }}>Respiratory</option>
                                <option value="Gastrointestinal" {{ old('classification', $inventory->classification) === 'Gastrointestinal' ? 'selected' : '' }}>Gastrointestinal</option>
                                <option value="Dermatological" {{ old('classification', $inventory->classification) === 'Dermatological' ? 'selected' : '' }}>Dermatological</option>
                            </select>
                            @error('classification')
                                <p class="text-error text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Category -->
                        <div>
                            <label for="category" class="block text-sm font-semibold text-on-surface mb-2">Category *</label>
                            <select name="category" id="category"
                                class="w-full px-4 py-2 rounded-lg border border-outline-variant focus:ring-2 focus:ring-primary @error('category') border-error @enderror" required>
                                <option value="medication" {{ old('category', $inventory->category) === 'medication' ? 'selected' : '' }}>Medication</option>
                                <option value="equipment" {{ old('category', $inventory->category) === 'equipment' ? 'selected' : '' }}>Equipment</option>
                                <option value="supplies" {{ old('category', $inventory->category) === 'supplies' ? 'selected' : '' }}>Supplies</option>
                            </select>
                            @error('category')
                                <p class="text-error text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Status -->
                    <div>
                        <label for="status" class="block text-sm font-semibold text-on-surface mb-2">Status *</label>
                        <select name="status" id="status"
                            class="w-full px-4 py-2 rounded-lg border border-outline-variant focus:ring-2 focus:ring-primary @error('status') border-error @enderror" required>
                            <option value="active" {{ old('status', $inventory->status) === 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ old('status', $inventory->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                            <option value="discontinued" {{ old('status', $inventory->status) === 'discontinued' ? 'selected' : '' }}>Discontinued</option>
                        </select>
                        @error('status')
                            <p class="text-error text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex gap-3 pt-6">
                        <button type="submit" class="flex-1 px-6 py-3 rounded-lg bg-primary text-white font-semibold hover:opacity-90 transition-all flex items-center justify-center gap-2" style="background: linear-gradient(135deg, #005050 0%, #006a6a 100%);">
                            <span class="material-symbols-outlined">save</span>
                            Update Item
                        </button>
                        <a href="{{ route('inventory.index') }}" class="flex-1 px-6 py-3 rounded-lg border border-outline-variant text-on-surface font-semibold hover:bg-surface-container-low transition-all flex items-center justify-center gap-2">
                            <span class="material-symbols-outlined">cancel</span>
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
