<x-app-layout>
    <div class="p-8 pt-24">
        <div class="max-w-lg mx-auto bg-white dark:bg-slate-900 p-6 rounded shadow-sm">
            <h1 class="text-2xl font-bold mb-6">Edit Prescription</h1>

            <form method="POST" action="{{ route('prescriptions.update', $prescription) }}">
                @csrf
                @method('PUT')

                <input type="hidden" name="patient_id" value="{{ old('patient_id', $prescription->patient_id) }}" />

                <div class="mb-4">
                    <label class="block text-sm font-medium mb-1">Patient Name</label>
                    <input type="text" name="patient_name" value="{{ old('patient_name', $prescription->patient_name) }}" required class="w-full border px-3 py-2 rounded" />
                    @error('patient_name') <p class="text-error text-sm">{{ $message }}</p> @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium mb-1">Drug Name</label>
                    <input type="text" name="drug_name" value="{{ old('drug_name', $prescription->drug_name) }}" required class="w-full border px-3 py-2 rounded" />
                    @error('drug_name') <p class="text-error text-sm">{{ $message }}</p> @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium mb-1">Dosage</label>
                    <input type="text" name="dosage" value="{{ old('dosage', $prescription->dosage) }}" required class="w-full border px-3 py-2 rounded" />
                    @error('dosage') <p class="text-error text-sm">{{ $message }}</p> @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium mb-1">Quantity</label>
                    <input type="number" name="quantity" value="{{ old('quantity', $prescription->quantity) }}" min="1" required class="w-full border px-3 py-2 rounded" />
                    @error('quantity') <p class="text-error text-sm">{{ $message }}</p> @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium mb-1">Prescribed At</label>
                    <input type="date" name="prescribed_at" value="{{ old('prescribed_at', $prescription->prescribed_at->format('Y-m-d')) }}" required class="w-full border px-3 py-2 rounded" />
                    @error('prescribed_at') <p class="text-error text-sm">{{ $message }}</p> @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium mb-1">Status</label>
                    <select name="status" class="w-full border px-3 py-2 rounded" required>
                        <option value="pending" {{ old('status', $prescription->status) === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="approved" {{ old('status', $prescription->status) === 'approved' ? 'selected' : '' }}>Approved</option>
                        <option value="fulfilled" {{ old('status', $prescription->status) === 'fulfilled' ? 'selected' : '' }}>Fulfilled</option>
                    </select>
                    @error('status') <p class="text-error text-sm">{{ $message }}</p> @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium mb-1">Notes</label>
                    <textarea name="notes" class="w-full border px-3 py-2 rounded" rows="3">{{ old('notes', $prescription->notes) }}</textarea>
                    @error('notes') <p class="text-error text-sm">{{ $message }}</p> @enderror
                </div>

                <div class="flex justify-end gap-3">
                    <a href="{{ route('prescriptions.index') }}" class="px-4 py-2 border rounded">Cancel</a>
                    <button type="submit" class="bg-primary text-white px-4 py-2 rounded">Update</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>