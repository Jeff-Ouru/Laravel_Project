<?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <div class="p-8 pt-24">
        <div class="max-w-2xl mx-auto">
            <!-- Header -->
            <div class="mb-8">
                <h1 class="text-3xl font-extrabold tracking-tight text-on-surface">Add New Inventory Item</h1>
                <p class="text-on-surface-variant mt-1">Create a new item in your pharmacy inventory</p>
            </div>

            <!-- Form Card -->
            <div class="bg-surface-container-lowest rounded-xl shadow-sm border border-surface-container-high p-8">
                <form action="<?php echo e(route('inventory.store')); ?>" method="POST" class="space-y-6">
                    <?php echo csrf_field(); ?>

                    <!-- Item Name -->
                    <div>
                        <label for="item_name" class="block text-sm font-semibold text-on-surface mb-2">Item Name *</label>
                        <input type="text" name="item_name" id="item_name" 
                            class="w-full px-4 py-2 rounded-lg border border-outline-variant focus:ring-2 focus:ring-primary <?php $__errorArgs = ['item_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                            value="<?php echo e(old('item_name')); ?>" required>
                        <?php $__errorArgs = ['item_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="text-error text-sm mt-1"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <!-- Item Code -->
                    <div>
                        <label for="item_code" class="block text-sm font-semibold text-on-surface mb-2">Item Code *</label>
                        <input type="text" name="item_code" id="item_code" 
                            class="w-full px-4 py-2 rounded-lg border border-outline-variant focus:ring-2 focus:ring-primary <?php $__errorArgs = ['item_code'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                            value="<?php echo e(old('item_code')); ?>" placeholder="e.g., MED-001" required>
                        <?php $__errorArgs = ['item_code'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="text-error text-sm mt-1"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <!-- Description -->
                    <div>
                        <label for="description" class="block text-sm font-semibold text-on-surface mb-2">Description</label>
                        <textarea name="description" id="description" 
                            class="w-full px-4 py-2 rounded-lg border border-outline-variant focus:ring-2 focus:ring-primary"
                            rows="3"><?php echo e(old('description')); ?></textarea>
                    </div>

                    <!-- Two Column Grid -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Unit -->
                        <div>
                            <label for="unit" class="block text-sm font-semibold text-on-surface mb-2">Unit *</label>
                            <input type="text" name="unit" id="unit"
                                class="w-full px-4 py-2 rounded-lg border border-outline-variant focus:ring-2 focus:ring-primary <?php $__errorArgs = ['unit'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                value="<?php echo e(old('unit')); ?>" placeholder="e.g., box, bottle, piece" required>
                            <?php $__errorArgs = ['unit'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="text-error text-sm mt-1"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <!-- Reorder Level -->
                        <div>
                            <label for="reorder_level" class="block text-sm font-semibold text-on-surface mb-2">Reorder Level *</label>
                            <input type="number" name="reorder_level" id="reorder_level" min="0" step="0.01"
                                class="w-full px-4 py-2 rounded-lg border border-outline-variant focus:ring-2 focus:ring-primary <?php $__errorArgs = ['reorder_level'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                value="<?php echo e(old('reorder_level', 10)); ?>" required>
                            <?php $__errorArgs = ['reorder_level'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="text-error text-sm mt-1"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                    </div>

                    <!-- Batch Entries -->
                    <?php
                        $batchRows = old('batches', [
                            ['batch_number' => '', 'quantity' => '', 'unit_price' => '', 'expiry_date' => '']
                        ]);
                    ?>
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
                            <?php $__currentLoopData = $batchRows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $batch): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="grid gap-4 md:grid-cols-4 p-4 rounded-xl border border-surface-container-high bg-white">
                                    <div>
                                        <label class="block text-sm font-semibold text-on-surface mb-2">Batch Number *</label>
                                        <input type="text" name="batches[<?php echo e($index); ?>][batch_number]" value="<?php echo e($batch['batch_number']); ?>" required
                                            class="w-full px-4 py-2 rounded-lg border border-outline-variant focus:ring-2 focus:ring-primary <?php $__errorArgs = ['batches.' . $index . '.batch_number'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                                        <?php $__errorArgs = ['batches.' . $index . '.batch_number'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                            <p class="text-error text-sm mt-1"><?php echo e($message); ?></p>
                                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                    </div>

                                    <div>
                                        <label class="block text-sm font-semibold text-on-surface mb-2">Quantity *</label>
                                        <input type="number" name="batches[<?php echo e($index); ?>][quantity]" min="0" value="<?php echo e($batch['quantity']); ?>" required
                                            class="w-full px-4 py-2 rounded-lg border border-outline-variant focus:ring-2 focus:ring-primary <?php $__errorArgs = ['batches.' . $index . '.quantity'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                                        <?php $__errorArgs = ['batches.' . $index . '.quantity'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                            <p class="text-error text-sm mt-1"><?php echo e($message); ?></p>
                                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                    </div>

                                    <div>
                                        <label class="block text-sm font-semibold text-on-surface mb-2">Unit Price (Ksh) *</label>
                                        <input type="number" name="batches[<?php echo e($index); ?>][unit_price]" min="0" step="0.01" value="<?php echo e($batch['unit_price']); ?>" required
                                            class="w-full px-4 py-2 rounded-lg border border-outline-variant focus:ring-2 focus:ring-primary <?php $__errorArgs = ['batches.' . $index . '.unit_price'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                                        <?php $__errorArgs = ['batches.' . $index . '.unit_price'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                            <p class="text-error text-sm mt-1"><?php echo e($message); ?></p>
                                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                    </div>

                                    <div>
                                        <label class="block text-sm font-semibold text-on-surface mb-2">Expiry Date</label>
                                        <input type="date" name="batches[<?php echo e($index); ?>][expiry_date]" value="<?php echo e($batch['expiry_date']); ?>"
                                            class="w-full px-4 py-2 rounded-lg border border-outline-variant focus:ring-2 focus:ring-primary <?php $__errorArgs = ['batches.' . $index . '.expiry_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                                        <?php $__errorArgs = ['batches.' . $index . '.expiry_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                            <p class="text-error text-sm mt-1"><?php echo e($message); ?></p>
                                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>

                        <?php $__errorArgs = ['batches'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="text-error text-sm"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <!-- Supplier and category -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Supplier -->
                        <div>
                            <label for="supplier" class="block text-sm font-semibold text-on-surface mb-2">Supplier</label>
                            <input type="text" name="supplier" id="supplier"
                                class="w-full px-4 py-2 rounded-lg border border-outline-variant focus:ring-2 focus:ring-primary"
                                value="<?php echo e(old('supplier')); ?>">
                        </div>

                        <!-- Category -->
                        <div>
                            <label for="classification" class="block text-sm font-semibold text-on-surface mb-2">Drug Classification *</label>
                            <select name="classification" id="classification"
                                class="w-full px-4 py-2 rounded-lg border border-outline-variant focus:ring-2 focus:ring-primary <?php $__errorArgs = ['classification'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
                                <option value="">Select a classification</option>
                                <option value="Analgesics" <?php echo e(old('classification') === 'Analgesics' ? 'selected' : ''); ?>>Analgesics</option>
                                <option value="Antibiotics" <?php echo e(old('classification') === 'Antibiotics' ? 'selected' : ''); ?>>Antibiotics</option>
                                <option value="Antihistamines" <?php echo e(old('classification') === 'Antihistamines' ? 'selected' : ''); ?>>Antihistamines</option>
                                <option value="Antipyretics" <?php echo e(old('classification') === 'Antipyretics' ? 'selected' : ''); ?>>Antipyretics</option>
                                <option value="Cardiovascular" <?php echo e(old('classification') === 'Cardiovascular' ? 'selected' : ''); ?>>Cardiovascular</option>
                                <option value="Vitamins" <?php echo e(old('classification') === 'Vitamins' ? 'selected' : ''); ?>>Vitamins</option>
                                <option value="Respiratory" <?php echo e(old('classification') === 'Respiratory' ? 'selected' : ''); ?>>Respiratory</option>
                                <option value="Gastrointestinal" <?php echo e(old('classification') === 'Gastrointestinal' ? 'selected' : ''); ?>>Gastrointestinal</option>
                                <option value="Dermatological" <?php echo e(old('classification') === 'Dermatological' ? 'selected' : ''); ?>>Dermatological</option>
                            </select>
                            <?php $__errorArgs = ['classification'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="text-error text-sm mt-1"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                        <div>
                            <label for="category" class="block text-sm font-semibold text-on-surface mb-2">Category *</label>
                            <select name="category" id="category"
                                class="w-full px-4 py-2 rounded-lg border border-outline-variant focus:ring-2 focus:ring-primary <?php $__errorArgs = ['category'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
                                <option value="">Select a category</option>
                                <option value="medication" <?php echo e(old('category') === 'medication' ? 'selected' : ''); ?>>Medication</option>
                                <option value="equipment" <?php echo e(old('category') === 'equipment' ? 'selected' : ''); ?>>Equipment</option>
                                <option value="supplies" <?php echo e(old('category') === 'supplies' ? 'selected' : ''); ?>>Supplies</option>
                            </select>
                            <?php $__errorArgs = ['category'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="text-error text-sm mt-1"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                    </div>

                    <!-- Status -->
                    <div>
                        <label for="status" class="block text-sm font-semibold text-on-surface mb-2">Status *</label>
                        <select name="status" id="status"
                            class="w-full px-4 py-2 rounded-lg border border-outline-variant focus:ring-2 focus:ring-primary <?php $__errorArgs = ['status'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
                            <option value="active" <?php echo e(old('status', 'active') === 'active' ? 'selected' : ''); ?>>Active</option>
                            <option value="inactive" <?php echo e(old('status') === 'inactive' ? 'selected' : ''); ?>>Inactive</option>
                            <option value="discontinued" <?php echo e(old('status') === 'discontinued' ? 'selected' : ''); ?>>Discontinued</option>
                        </select>
                        <?php $__errorArgs = ['status'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="text-error text-sm mt-1"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex gap-3 pt-6">
                        <button type="submit" class="flex-1 px-6 py-3 rounded-lg bg-primary text-white font-semibold hover:opacity-90 transition-all flex items-center justify-center gap-2" style="background: linear-gradient(135deg, #005050 0%, #006a6a 100%);">
                            <span class="material-symbols-outlined">save</span>
                            Save Item
                        </button>
                        <a href="<?php echo e(route('inventory.index')); ?>" class="flex-1 px-6 py-3 rounded-lg border border-outline-variant text-on-surface font-semibold hover:bg-surface-container-low transition-all flex items-center justify-center gap-2">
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
            let batchIndex = <?php echo e(count($batchRows)); ?>;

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
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php /**PATH C:\Users\USER\Desktop\IS-PROJECT\Pharmacy_APP\resources\views/inventory/create.blade.php ENDPATH**/ ?>