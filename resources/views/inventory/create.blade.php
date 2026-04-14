<x-app-layout>
    <div class="p-8 pt-24">
        <div class="max-w-2xl mx-auto">
            <!-- Header -->
            <div class="mb-8">
                <h1 class="text-3xl font-extrabold tracking-tight text-on-surface">Add New Inventory Item</h1>
                <p class="text-on-surface-variant mt-1">Create a new item in your pharmacy inventory</p>
            </div>

            <!-- Form Card -->
            <div class="bg-surface-container-lowest rounded-xl shadow-sm border border-surface-container-high p-8">
                <form action="{{ route('inventory.store') }}" method="POST" class="space-y-6">
                    @csrf

                    <!-- Item Name -->
                    <div>
                        <label for="item_name" class="block text-sm font-semibold text-on-surface mb-2">Item Name *</label>
                        <input type="text" name="item_name" id="item_name" 
                            class="w-full px-4 py-2 rounded-lg border border-outline-variant focus:ring-2 focus:ring-primary @error('item_name') border-error @enderror"
                            value="{{ old('item_name') }}" required>
                        @error('item_name')
                            <p class="text-error text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Item Code -->
                    <div>
                        <label for="item_code" class="block text-sm font-semibold text-on-surface mb-2">Item Code *</label>
                        <input type="text" name="item_code" id="item_code" 
                            class="w-full px-4 py-2 rounded-lg border border-outline-variant focus:ring-2 focus:ring-primary @error('item_code') border-error @enderror"
                            value="{{ old('item_code') }}" placeholder="e.g., MED-001" required>
                        @error('item_code')
                            <p class="text-error text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Description -->
                    <div>
                        <label for="description" class="block text-sm font-semibold text-on-surface mb-2">Description</label>
                        <textarea name="description" id="description" 
                            class="w-full px-4 py-2 rounded-lg border border-outline-variant focus:ring-2 focus:ring-primary"
                            rows="3">{{ old('description') }}</textarea>
                    </div>

                    <!-- Two Column Grid -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Unit -->
                        <div>
                            <label for="unit" class="block text-sm font-semibold text-on-surface mb-2">Unit *</label>
                            <input type="text" name="unit" id="unit"
                                class="w-full px-4 py-2 rounded-lg border border-outline-variant focus:ring-2 focus:ring-primary @error('unit') border-error @enderror"
                                value="{{ old('unit') }}" placeholder="e.g., box, bottle, piece" required>
                            @error('unit')
                                <p class="text-error text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Reorder Level -->
                        <div>
                            <label for="reorder_level" class="block text-sm font-semibold text-on-surface mb-2">Reorder Level *</label>
                            <input type="number" name="reorder_level" id="reorder_level" min="0" step="0.01"
                                class="w-full px-4 py-2 rounded-lg border border-outline-variant focus:ring-2 focus:ring-primary @error('reorder_level') border-error @enderror"
                                value="{{ old('reorder_level', 10) }}" required>
                            @error('reorder_level')
                                <p class="text-error text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Batch Entries -->
                    @php
                        $batchRows = old('batches', [
                            ['batch_number' => '', 'quantity' => '', 'unit_price' => '', 'expiry_date' => '']
                        ]);
                    @endphp
                    <div class="space-y-4">
                        <div class="flex items-center justify-between">
                            <div>
                                <h2 class="text-lg font-semibold text-on-surface">Batch entries</h2>
                                <p class="text-sm text-on-surface-variant">Add at least one batch. Each batch is saved as a separate inventory record.</p>
                            </div>
                            <button type="button" id="addBatchRow" class="px-4 py-2 rounded-lg bg-secondary text-white hover:bg-secondary/90 transition-all text-sm">
                                Add Batch
                            </button>
                        </div>

                        <div id="batchRows" class="space-y-4">
                            @foreach($batchRows as $index => $batch)
                                <div class="grid gap-4 md:grid-cols-4 p-4 rounded-xl border border-surface-container-high bg-white">
                                    <div>
                                        <label class="block text-sm font-semibold text-on-surface mb-2">Batch Number *</label>
                                        <input type="text" name="batches[{{ $index }}][batch_number]" value="{{ $batch['batch_number'] }}" required
                                            class="w-full px-4 py-2 rounded-lg border border-outline-variant focus:ring-2 focus:ring-primary @error('batches.' . $index . '.batch_number') border-error @enderror">
                                        @error('batches.' . $index . '.batch_number')
                                            <p class="text-error text-sm mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div>
                                        <label class="block text-sm font-semibold text-on-surface mb-2">Quantity *</label>
                                        <input type="number" name="batches[{{ $index }}][quantity]" min="0" value="{{ $batch['quantity'] }}" required
                                            class="w-full px-4 py-2 rounded-lg border border-outline-variant focus:ring-2 focus:ring-primary @error('batches.' . $index . '.quantity') border-error @enderror">
                                        @error('batches.' . $index . '.quantity')
                                            <p class="text-error text-sm mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div>
                                        <label class="block text-sm font-semibold text-on-surface mb-2">Unit Price (Ksh) *</label>
                                        <input type="number" name="batches[{{ $index }}][unit_price]" min="0" step="0.01" value="{{ $batch['unit_price'] }}" required
                                            class="w-full px-4 py-2 rounded-lg border border-outline-variant focus:ring-2 focus:ring-primary @error('batches.' . $index . '.unit_price') border-error @enderror">
                                        @error('batches.' . $index . '.unit_price')
                                            <p class="text-error text-sm mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div>
                                        <label class="block text-sm font-semibold text-on-surface mb-2">Expiry Date</label>
                                        <input type="date" name="batches[{{ $index }}][expiry_date]" value="{{ $batch['expiry_date'] }}"
                                            class="w-full px-4 py-2 rounded-lg border border-outline-variant focus:ring-2 focus:ring-primary @error('batches.' . $index . '.expiry_date') border-error @enderror">
                                        @error('batches.' . $index . '.expiry_date')
                                            <p class="text-error text-sm mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        @error('batches')
                            <p class="text-error text-sm">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Supplier and category -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Supplier -->
                        <div>
                            <label for="supplier" class="block text-sm font-semibold text-on-surface mb-2">Supplier</label>
                            <input type="text" name="supplier" id="supplier"
                                class="w-full px-4 py-2 rounded-lg border border-outline-variant focus:ring-2 focus:ring-primary"
                                value="{{ old('supplier') }}">
                        </div>

                        <!-- Category -->
                        <div>
                            <label for="classification" class="block text-sm font-semibold text-on-surface mb-2">Drug Classification *</label>
                            <select name="classification" id="classification"
                                class="w-full px-4 py-2 rounded-lg border border-outline-variant focus:ring-2 focus:ring-primary @error('classification') border-error @enderror" required>
                                <option value="">Select a classification</option>
                                <option value="Analgesics" {{ old('classification') === 'Analgesics' ? 'selected' : '' }}>Analgesics</option>
                                <option value="Antibiotics" {{ old('classification') === 'Antibiotics' ? 'selected' : '' }}>Antibiotics</option>
                                <option value="Antihistamines" {{ old('classification') === 'Antihistamines' ? 'selected' : '' }}>Antihistamines</option>
                                <option value="Antipyretics" {{ old('classification') === 'Antipyretics' ? 'selected' : '' }}>Antipyretics</option>
                                <option value="Cardiovascular" {{ old('classification') === 'Cardiovascular' ? 'selected' : '' }}>Cardiovascular</option>
                                <option value="Vitamins" {{ old('classification') === 'Vitamins' ? 'selected' : '' }}>Vitamins</option>
                                <option value="Respiratory" {{ old('classification') === 'Respiratory' ? 'selected' : '' }}>Respiratory</option>
                                <option value="Gastrointestinal" {{ old('classification') === 'Gastrointestinal' ? 'selected' : '' }}>Gastrointestinal</option>
                                <option value="Dermatological" {{ old('classification') === 'Dermatological' ? 'selected' : '' }}>Dermatological</option>
                            </select>
                            @error('classification')
                                <p class="text-error text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="category" class="block text-sm font-semibold text-on-surface mb-2">Category *</label>
                            <select name="category" id="category"
                                class="w-full px-4 py-2 rounded-lg border border-outline-variant focus:ring-2 focus:ring-primary @error('category') border-error @enderror" required>
                                <option value="">Select a category</option>
                                <option value="medication" {{ old('category') === 'medication' ? 'selected' : '' }}>Medication</option>
                                <option value="equipment" {{ old('category') === 'equipment' ? 'selected' : '' }}>Equipment</option>
                                <option value="supplies" {{ old('category') === 'supplies' ? 'selected' : '' }}>Supplies</option>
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
                            <option value="active" {{ old('status', 'active') === 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                            <option value="discontinued" {{ old('status') === 'discontinued' ? 'selected' : '' }}>Discontinued</option>
                        </select>
                        @error('status')
                            <p class="text-error text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex gap-3 pt-6">
                        <button type="submit" class="flex-1 px-6 py-3 rounded-lg bg-primary text-white font-semibold hover:opacity-90 transition-all flex items-center justify-center gap-2" style="background: linear-gradient(135deg, #005050 0%, #006a6a 100%);">
                            <span class="material-symbols-outlined">save</span>
                            Save Item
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

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const batchRows = document.getElementById('batchRows');
            const addBatchRow = document.getElementById('addBatchRow');
            let batchIndex = {{ count($batchRows) }};

            function createBatchRow(index) {
                const wrapper = document.createElement('div');
                wrapper.className = 'grid gap-4 md:grid-cols-5 p-4 rounded-xl border border-surface-container-high bg-white batch-row';
                wrapper.innerHTML = `
                    <div>
                        <label class="block text-sm font-semibold text-on-surface mb-2">Batch Number *</label>
                        <input type="text" name="batches[${index}][batch_number]" required class="w-full px-4 py-2 rounded-lg border border-outline-variant focus:ring-2 focus:ring-primary">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-on-surface mb-2">Quantity *</label>
                        <input type="number" name="batches[${index}][quantity]" min="0" required class="w-full px-4 py-2 rounded-lg border border-outline-variant focus:ring-2 focus:ring-primary">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-on-surface mb-2">Unit Price (Ksh) *</label>
                        <input type="number" name="batches[${index}][unit_price]" min="0" step="0.01" required class="w-full px-4 py-2 rounded-lg border border-outline-variant focus:ring-2 focus:ring-primary">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-on-surface mb-2">Expiry Date</label>
                        <input type="date" name="batches[${index}][expiry_date]" class="w-full px-4 py-2 rounded-lg border border-outline-variant focus:ring-2 focus:ring-primary">
                    </div>
                    <div class="flex items-end">
                        <button type="button" class="remove-batch-row text-error font-semibold">Remove</button>
                    </div>
                `.replace(/\u007f/g, '');

                const removeBtn = wrapper.querySelector('.remove-batch-row');
                removeBtn.addEventListener('click', () => wrapper.remove());

                return wrapper;
            }

            addBatchRow.addEventListener('click', function () {
                const row = createBatchRow(batchIndex);
                batchIndex += 1;
                batchRows.appendChild(row);
            });

            batchRows.querySelectorAll('.remove-batch-row').forEach(button => {
                button.addEventListener('click', function () {
                    this.closest('.batch-row').remove();
                });
            });
        });
    </script>
</x-app-layout>
