<x-app-layout>
    <div class="p-8 pt-24">
        <!-- Header Section -->
        <div class="mb-8">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-3xl font-extrabold tracking-tight text-on-surface">Prescriptions</h1>
                    <p class="text-on-surface-variant mt-1">Manage and track patient prescriptions</p>
                </div>
                @can('prescriptions.manage')
                <a href="{{ route('prescriptions.create') }}" class="flex items-center gap-2 px-5 py-2.5 rounded-lg bg-primary text-white hover:opacity-90 transition-all font-semibold text-sm shadow-md" style="background: linear-gradient(135deg, #005050 0%, #006a6a 100%);">
                    <span class="material-symbols-outlined text-lg">add</span>
                    Create Prescription
                </a>
                @endcan
            </div>
        </div>

        <!-- Metrics Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6 mb-8">
            <!-- Total Prescriptions -->
            <div class="bg-surface-container-lowest p-6 rounded-xl shadow-sm border border-transparent hover:border-primary/20 transition-all">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-on-surface-variant text-sm font-medium mb-1">Total Prescriptions</p>
                        <h3 class="text-3xl font-bold text-on-surface">{{ $totalPrescriptions }}</h3>
                    </div>
                    <div class="p-3 rounded-full bg-primary-container text-on-primary-container">
                        <span class="material-symbols-outlined">prescription</span>
                    </div>
                </div>
            </div>

            <!-- Active Prescriptions -->
            <div class="bg-surface-container-lowest p-6 rounded-xl shadow-sm border border-transparent hover:border-secondary/20 transition-all">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-on-surface-variant text-sm font-medium mb-1">Active</p>
                        <h3 class="text-3xl font-bold text-secondary">{{ $activePrescriptions }}</h3>
                    </div>
                    <div class="p-3 rounded-full bg-secondary-container text-on-secondary-container">
                        <span class="material-symbols-outlined">schedule</span>
                    </div>
                </div>
            </div>

            <!-- Issued Prescriptions -->
            <div class="bg-surface-container-lowest p-6 rounded-xl shadow-sm border border-transparent hover:border-green-500/20 transition-all">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-on-surface-variant text-sm font-medium mb-1">Issued</p>
                        <h3 class="text-3xl font-bold text-green-600">{{ $issuedPrescriptions }}</h3>
                    </div>
                    <div class="p-3 rounded-full bg-green-100 text-green-700">
                        <span class="material-symbols-outlined">check_circle</span>
                    </div>
                </div>
            </div>

            <!-- Pending Prescriptions -->
            <div class="bg-surface-container-lowest p-6 rounded-xl shadow-sm border border-transparent hover:border-tertiary-container/20 transition-all">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-on-surface-variant text-sm font-medium mb-1">Pending</p>
                        <h3 class="text-3xl font-bold text-tertiary-container">{{ $pendingPrescriptions }}</h3>
                    </div>
                    <div class="p-3 rounded-full bg-tertiary-fixed text-on-tertiary-fixed">
                        <span class="material-symbols-outlined">schedule</span>
                    </div>
                </div>
            </div>

            <!-- Total Quantity -->
            <div class="bg-surface-container-lowest p-6 rounded-xl shadow-sm border border-transparent hover:border-error/20 transition-all">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-on-surface-variant text-sm font-medium mb-1">Total Quantity</p>
                        <h3 class="text-3xl font-bold text-error">{{ $totalQuantity }}</h3>
                    </div>
                    <div class="p-3 rounded-full bg-error-container text-on-error-container">
                        <span class="material-symbols-outlined">package_2</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Success Message -->
        @if (session('success'))
            <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-800 rounded-lg flex items-center gap-3">
                <span class="material-symbols-outlined text-green-600">check_circle</span>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <!-- Active/Issued Prescriptions Section -->
        @if($recentActive->count() > 0)
        <div class="bg-surface-container-lowest rounded-xl shadow-sm border border-surface-container-high p-6 mb-8">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-bold text-on-surface flex items-center gap-2">
                    <span class="material-symbols-outlined text-secondary">check_circle</span>
                    Recently Issued Prescriptions
                </h2>
                <span class="text-xs font-bold px-3 py-1 rounded-full bg-secondary-container text-on-secondary-container">{{ $recentActive->count() }} items</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-surface-container-low text-on-surface-variant border-b border-surface-container-high">
                        <tr>
                            <th class="px-4 py-3 text-left font-semibold">Patient</th>
                            <th class="px-4 py-3 text-left font-semibold">Drug Name</th>
                            <th class="px-4 py-3 text-left font-semibold">Dosage</th>
                            <th class="px-4 py-3 text-center font-semibold">Quantity</th>
                            <th class="px-4 py-3 text-left font-semibold">Status</th>
                            <th class="px-4 py-3 text-left font-semibold">Date</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-surface-container-low">
                        @foreach($recentActive as $prescription)
                            <tr class="hover:bg-surface-container-low transition-colors">
                                <td class="px-4 py-3 font-semibold text-on-surface">{{ optional($prescription->patient)->name ?? $prescription->patient_name }}</td>
                                <td class="px-4 py-3 text-on-surface">{{ $prescription->drug_name }}</td>
                                <td class="px-4 py-3 text-on-surface-variant">{{ $prescription->dosage }}</td>
                                <td class="px-4 py-3 text-center">
                                    <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-secondary-container text-on-secondary-container">{{ $prescription->quantity }}</span>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="px-2.5 py-1 rounded-full text-xs font-bold @if($prescription->status === 'issued') bg-green-100 text-green-700 @elseif($prescription->status === 'active') bg-secondary-container text-on-secondary-container @else bg-surface-container-high text-on-surface-variant @endif">
                                        {{ ucfirst($prescription->status) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-on-surface-variant">{{ $prescription->prescribed_at->format('M d, Y') }}</td>
                            </tr>
                            @foreach($prescriptions as $prescription)
                                 <tr>
                                          <!-- your existing table columns -->
                            <td>
                                <a href="{{ route('prescriptions.show', $prescription) }}" class="btn btn-sm btn-info">View</a>
                                <a href="{{ route('prescriptions.edit', $prescription) }}" class="btn btn-sm btn-primary">Edit</a>
                                <form action="{{ route('prescriptions.destroy', $prescription) }}" method="POST" class="d-inline">
                               @csrf
                                      @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                        </form>
                            </td>
                                 </tr>
@endforeach
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif

        <!-- Active by Drug breakdown -->
        @if($activeByDrug->count() > 0)
        <div class="bg-surface-container-lowest rounded-xl shadow-sm border border-surface-container-high p-6 mb-8">
            <h2 class="text-lg font-bold text-on-surface mb-4">Top Actively Issued Medications</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($activeByDrug as $drug)
                    <div class="p-4 rounded-lg bg-surface-container-low border border-surface-container-high hover:border-secondary/50 transition-all">
                        <div class="flex justify-between items-start mb-3">
                            <div>
                                <p class="font-semibold text-on-surface">{{ $drug->drug_name }}</p>
                                <p class="text-xs text-on-surface-variant">{{ $drug->count }} active prescription(s)</p>
                            </div>
                            <span class="text-xs font-bold px-2.5 py-1 rounded-full bg-secondary-container text-on-secondary-container">Qty: {{ $drug->total_quantity }}</span>
                        </div>
                        <div class="w-full bg-surface-container-high h-1.5 rounded-full overflow-hidden">
                            <div class="bg-secondary h-full" style="width: {{ min(100, ($drug->count / $activeByDrug->first()->count) * 100) }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        @endif

        <!-- All Prescriptions Table -->
        <div class="bg-surface-container-lowest rounded-xl shadow-sm border border-surface-container-high overflow-hidden">
            <div class="p-6 border-b border-surface-container-high">
                <h2 class="text-lg font-bold text-on-surface">All Prescriptions</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-surface-container-low text-on-surface-variant border-b border-surface-container-high">
                        <tr>
                            <th class="px-6 py-4 text-left font-semibold">Patient</th>
                            <th class="px-6 py-4 text-left font-semibold">Drug</th>
                            <th class="px-6 py-4 text-left font-semibold">Dosage</th>
                            <th class="px-6 py-4 text-center font-semibold">Qty</th>
                            <th class="px-6 py-4 text-left font-semibold">Date</th>
                            <th class="px-6 py-4 text-left font-semibold">Status</th>
                            <th class="px-6 py-4 text-left font-semibold">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-surface-container-low">
                        @forelse($prescriptions as $prescription)
                            <tr class="hover:bg-surface-container-low transition-colors">
                                <td class="px-6 py-4 font-semibold text-on-surface">{{ optional($prescription->patient)->name ?? $prescription->patient_name }}</td>
                                <td class="px-6 py-4 text-on-surface">{{ $prescription->drug_name }}</td>
                                <td class="px-6 py-4 text-on-surface-variant">{{ $prescription->dosage }}</td>
                                <td class="px-6 py-4 text-center">
                                    <span class="font-semibold text-on-surface">{{ $prescription->quantity }}</span>
                                </td>
                                <td class="px-6 py-4 text-on-surface-variant">{{ $prescription->prescribed_at->format('M d, Y') }}</td>
                                <td class="px-6 py-4">
                                    <span class="px-2.5 py-1 rounded-full text-xs font-bold @if($prescription->status === 'issued') bg-green-100 text-green-700 @elseif($prescription->status === 'active') bg-secondary-container text-on-secondary-container @elseif($prescription->status === 'pending') bg-tertiary-fixed text-on-tertiary-fixed @elseif($prescription->status === 'completed') bg-surface-container-high text-on-surface-variant @else bg-error-container text-on-error-container @endif">
                                        {{ ucfirst($prescription->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm space-x-2">
                                    <a href="{{ route('prescriptions.show', $prescription) }}" class="text-primary hover:text-primary/80 font-semibold inline-block">
                                        <span class="material-symbols-outlined text-base">visibility</span>
                                    </a>
                                    @can('prescriptions.manage')
                                    <a href="{{ route('prescriptions.edit', $prescription) }}" class="text-secondary hover:text-secondary/80 font-semibold inline-block">
                                        <span class="material-symbols-outlined text-base">edit</span>
                                    </a>
                                    <form action="{{ route('prescriptions.destroy', $prescription) }}" method="POST" class="inline-block" onsubmit="return confirm('Are you sure?');">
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
                                <td colspan="7" class="px-6 py-12 text-center">
                                    <div class="flex flex-col items-center gap-3">
                                        <span class="material-symbols-outlined text-5xl text-on-surface-variant opacity-50">prescription</span>
                                        <p class="text-on-surface-variant font-medium">No prescriptions yet</p>
                                        @can('prescriptions.manage')
                                        <a href="{{ route('prescriptions.create') }}" class="text-primary hover:text-primary/80 font-semibold mt-2">Create your first prescription</a>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pagination -->
        <div class="mt-6">
            {{ $prescriptions->links() }}
        </div>
    </div>
</x-app-layout>