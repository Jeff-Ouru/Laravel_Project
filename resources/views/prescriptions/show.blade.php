<x-app-layout>
    <div class="p-8 pt-24">
        <div class="max-w-2xl mx-auto bg-white dark:bg-slate-900 p-6 rounded shadow-sm">
            <div class="flex justify-between items-start mb-6">
                <div>
                    <h1 class="text-2xl font-bold">Prescription Detail</h1>
                    <p class="text-slate-600">{{ $prescription->patient_name }}</p>
                </div>
                <a href="{{ route('prescriptions.index') }}" class="px-4 py-2 bg-secondary rounded text-white">Back</a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                <div><strong>Drug:</strong> {{ $prescription->drug_name }}</div>
                <div><strong>Dosage:</strong> {{ $prescription->dosage }}</div>
                <div><strong>Quantity:</strong> {{ $prescription->quantity }}</div>
                <div><strong>Prescribed At:</strong> {{ $prescription->prescribed_at->format('M d, Y') }}</div>
                <div><strong>Status:</strong> {{ ucfirst($prescription->status) }}</div>
                <div><strong>Notes:</strong> {{ $prescription->notes ?: '-' }}</div>
            </div>

            <div class="mb-3">
                    <a href="{{ route('prescriptions.index') }}" class="btn btn-secondary">Back</a>
                    <a href="{{ route('prescriptions.edit', $prescription) }}" class="btn btn-primary">Edit Prescription</a>
                    
                    <form action="{{ route('prescriptions.destroy', $prescription) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                    </form>
            </div>
            
        </div>
    </div>
</x-app-layout>