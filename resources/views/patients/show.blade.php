<x-app-layout>
    <div class="p-8 pt-24">
        <!-- Header Section -->
        <div class="mb-8 flex justify-between items-start">
            <div>
                <h1 class="text-3xl font-extrabold tracking-tight text-on-surface">{{ $patient->full_name }}</h1>
                <p class="text-on-surface-variant mt-1">Patient ID: #{{ str_pad($patient->id, 8, '0', STR_PAD_LEFT) }}</p>
            </div>
            <div class="px-4 py-2 rounded-lg text-sm font-bold uppercase bg-surface-container-high text-on-surface-variant">
                {{ ucfirst($patient->status) }}
            </div>
        </div>

        <!-- Patient Metrics -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6 mb-8">
            <!-- Age -->
            <div class="bg-surface-container-lowest p-6 rounded-xl shadow-sm border border-transparent">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-on-surface-variant text-sm font-medium mb-1">Age</p>
                        <h3 class="text-2xl font-bold text-on-surface">{{ $patient->age ?? 'N/A' }}</h3>
                    </div>
                    <div class="p-3 rounded-full bg-primary-container text-on-primary-container">
                        <span class="material-symbols-outlined">person</span>
                    </div>
                </div>
            </div>

            <!-- Gender -->
            <div class="bg-surface-container-lowest p-6 rounded-xl shadow-sm border border-transparent">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-on-surface-variant text-sm font-medium mb-1">Gender</p>
                        <h3 class="text-2xl font-bold text-on-surface capitalize">{{ $patient->gender ?? 'N/A' }}</h3>
                    </div>
                    <div class="p-3 rounded-full bg-secondary-container text-on-secondary-container">
                        <span class="material-symbols-outlined">wc</span>
                    </div>
                </div>
            </div>

            <!-- Total Prescriptions -->
            <div class="bg-surface-container-lowest p-6 rounded-xl shadow-sm border border-transparent">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-on-surface-variant text-sm font-medium mb-1">Total Prescriptions</p>
                        <h3 class="text-2xl font-bold text-on-surface">{{ $totalPrescriptions }}</h3>
                    </div>
                    <div class="p-3 rounded-full bg-primary-container text-on-primary-container">
                        <span class="material-symbols-outlined">medication</span>
                    </div>
                </div>
            </div>

            <!-- Active Prescriptions -->
            <div class="bg-surface-container-lowest p-6 rounded-xl shadow-sm border border-transparent">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-on-surface-variant text-sm font-medium mb-1">Active</p>
                        <h3 class="text-2xl font-bold text-on-surface">{{ $activePrescriptions }}</h3>
                    </div>
                    <div class="p-3 rounded-full bg-surface-container-high text-on-surface-variant">
                        <span class="material-symbols-outlined">check_circle</span>
                    </div>
                </div>
            </div>

            <!-- Completed -->
            <div class="bg-surface-container-lowest p-6 rounded-xl shadow-sm border border-transparent">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-on-surface-variant text-sm font-medium mb-1">Completed</p>
                        <h3 class="text-2xl font-bold text-secondary">{{ $completedPrescriptions }}</h3>
                    </div>
                    <div class="p-3 rounded-full bg-secondary-container text-on-secondary-container">
                        <span class="material-symbols-outlined">done_all</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Patient Contact Information -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
            <!-- Contact Details -->
            <div class="bg-surface-container-lowest rounded-xl shadow-sm border border-surface-container-high p-6">
                <h2 class="text-lg font-bold text-on-surface mb-4">Contact Information</h2>
                <div class="space-y-4">
                    <div class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-primary mt-1">email</span>
                        <div>
                            <p class="text-sm text-on-surface-variant">Email</p>
                            <p class="font-semibold text-on-surface">{{ $patient->email }}</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-primary mt-1">phone</span>
                        <div>
                            <p class="text-sm text-on-surface-variant">Phone</p>
                            <p class="font-semibold text-on-surface">{{ $patient->phone ?? 'N/A' }}</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-primary mt-1">location_on</span>
                        <div>
                            <p class="text-sm text-on-surface-variant">Address</p>
                            <p class="font-semibold text-on-surface">{{ $patient->address ?? 'N/A' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Emergency Contact -->
            <div class="bg-surface-container-lowest rounded-xl shadow-sm border border-surface-container-high p-6">
                <h2 class="text-lg font-bold text-on-surface mb-4">Emergency Contact</h2>
                <div class="space-y-4">
                    <div class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-error mt-1">contact_emergency</span>
                        <div>
                            <p class="text-sm text-on-surface-variant">Name</p>
                            <p class="font-semibold text-on-surface">{{ $patient->emergency_contact_name ?? 'N/A' }}</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-error mt-1">phone</span>
                        <div>
                            <p class="text-sm text-on-surface-variant">Phone</p>
                            <p class="font-semibold text-on-surface">{{ $patient->emergency_contact_phone ?? 'N/A' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Medical Information -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
            <!-- Allergies -->
            <div class="bg-surface-container-lowest rounded-xl shadow-sm border border-error/20 p-6">
                <h2 class="text-lg font-bold text-on-surface mb-4 flex items-center gap-2">
                    <span class="material-symbols-outlined text-error">warning</span>
                    Allergies
                </h2>
                <p class="text-on-surface-variant">{{ $patient->allergies ?? 'No known allergies' }}</p>
            </div>

            <!-- Medical History -->
            <div class="bg-surface-container-lowest rounded-xl shadow-sm border border-surface-container-high p-6">
                <h2 class="text-lg font-bold text-on-surface mb-4">Medical History</h2>
                <p class="text-on-surface-variant">{{ $patient->medical_history ?? 'No history recorded' }}</p>
            </div>

            <!-- Current Medications -->
            <div class="bg-surface-container-lowest rounded-xl shadow-sm border border-surface-container-high p-6">
                <h2 class="text-lg font-bold text-on-surface mb-4">Current Medications</h2>
                <p class="text-on-surface-variant text-sm">{{ $patient->current_medications ?? 'No current medications' }}</p>
            </div>
        </div>

        <!-- Prescriptions Section -->
        <div class="bg-surface-container-lowest rounded-xl shadow-sm border border-surface-container-high p-6 mb-8">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-xl font-bold text-on-surface">Prescriptions Report</h2>
                    @can('prescriptions.manage')
                    <a href="{{ route('prescriptions.create') }}" class="flex items-center gap-2 px-4 py-2 rounded-lg bg-primary text-white hover:opacity-90 transition-all text-sm font-semibold">
                        <span class="material-symbols-outlined text-sm">add</span>
                        New Prescription
                    </a>
                    @endcan
                <div class="text-center">
                    <p class="text-on-surface-variant text-xs font-medium mb-1">Total</p>
                    <p class="text-2xl font-bold text-on-surface">{{ $totalPrescriptions }}</p>
                </div>
                <div class="text-center">
                    <p class="text-on-surface-variant text-xs font-medium mb-1">Active</p>
                    <p class="text-2xl font-bold text-green-600">{{ $activePrescriptions }}</p>
                </div>
                <div class="text-center">
                    <p class="text-on-surface-variant text-xs font-medium mb-1">Completed</p>
                    <p class="text-2xl font-bold text-secondary">{{ $completedPrescriptions }}</p>
                </div>
                <div class="text-center">
                    <p class="text-on-surface-variant text-xs font-medium mb-1">Pending</p>
                    <p class="text-2xl font-bold text-orange-600">{{ $pendingPrescriptions }}</p>
                </div>
            </div>

            <!-- Recent Prescriptions Table -->
            @if($recentPrescriptions->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-surface-container-low text-on-surface-variant border-b border-surface-container-high">
                            <tr>
                                <th class="px-4 py-3 text-left font-semibold">Drug Name</th>
                                <th class="px-4 py-3 text-left font-semibold">Dosage</th>
                                <th class="px-4 py-3 text-center font-semibold">Quantity</th>
                                <th class="px-4 py-3 text-left font-semibold">Prescribed Date</th>
                                <th class="px-4 py-3 text-center font-semibold">Status</th>
                                <th class="px-4 py-3 text-center font-semibold">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-surface-container-low">
                            @foreach($recentPrescriptions as $prescription)
                                <tr class="hover:bg-surface-container-low transition-colors">
                                    <td class="px-4 py-3 font-semibold text-on-surface">{{ $prescription->drug_name }}</td>
                                    <td class="px-4 py-3 text-on-surface-variant">{{ $prescription->dosage }}</td>
                                    <td class="px-4 py-3 text-center text-on-surface">{{ $prescription->quantity }}</td>
                                    <td class="px-4 py-3 text-on-surface-variant">{{ $prescription->prescribed_at?->format('M d, Y') ?? 'N/A' }}</td>
                                    <td class="px-4 py-3 text-center">
                                        <span class="px-3 py-1 rounded-full text-xs font-bold @if($prescription->status === 'active' || $prescription->status === 'issued') bg-green-100 text-green-700 @elseif($prescription->status === 'completed') bg-secondary-container text-on-secondary-container @elseif($prescription->status === 'pending') bg-orange-100 text-orange-700 @else bg-gray-100 text-gray-700 @endif">
                                            {{ ucfirst($prescription->status) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-center space-x-2">
                                        <a href="{{ route('prescriptions.show', $prescription) }}" class="text-primary hover:text-primary/80 text-sm font-semibold inline-block">
                                            <span class="material-symbols-outlined text-base">visibility</span>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-8">
                    <span class="material-symbols-outlined text-5xl text-on-surface-variant opacity-50 block mb-2">prescription</span>
                    <p class="text-on-surface-variant font-medium">No prescriptions found for this patient</p>
                </div>
            @endif
        </div>

        <!-- Medications by Drug (Summary) -->
        @if($medicationsByDrug)
        <div class="bg-surface-container-lowest rounded-xl shadow-sm border border-surface-container-high p-6">
            <h2 class="text-xl font-bold text-on-surface mb-4">Medication Summary</h2>
            <div class="space-y-3">
                @forelse($medicationsByDrug as $drug => $data)
                    <div class="p-4 rounded-lg bg-surface-container-low hover:bg-surface-container transition-colors">
                        <div class="flex justify-between items-start mb-2">
                            <div>
                                <p class="font-semibold text-on-surface">{{ $drug }}</p>
                                <p class="text-xs text-on-surface-variant">Prescribed: {{ $data['count'] }} time(s)</p>
                            </div>
                            <span class="px-2 py-1 rounded-full text-xs font-bold @if($data['status'] === 'active' || $data['status'] === 'issued') bg-green-100 text-green-700 @else bg-gray-100 text-gray-700 @endif">
                                {{ ucfirst($data['status']) }}
                            </span>
                        </div>
                        <div class="flex justify-between text-xs text-on-surface-variant">
                            <span>Total Quantity: {{ $data['total_quantity'] }}</span>
                            <span>Latest: {{ $data['latest_prescribed']?->format('M d, Y') ?? 'N/A' }}</span>
                        </div>
                    </div>
                @empty
                    <p class="text-center text-on-surface-variant py-4">No medication history</p>
                @endforelse
            </div>
        </div>
        @endif
    </div>
</x-app-layout>
<div class="flex items-end justify-between">
<div>
<h1 class="text-3xl font-extrabold tracking-tight text-primary">Alex Johnson</h1>
<p class="text-on-surface-variant font-medium">Patient ID: #SL-88293</p>
</div>
<div class="bg-tertiary-fixed text-on-tertiary-fixed px-3 py-1 rounded-sm text-[12px] font-bold uppercase tracking-wider">
                    Stable
                </div>
</div>
<div class="grid grid-cols-2 gap-4">
<div class="bg-surface-container-lowest p-6 rounded-xl shadow-sm border border-outline-variant/10 flex flex-col justify-between aspect-square md:aspect-auto">
<span class="material-symbols-outlined text-primary mb-2">person</span>
<div>
<p class="text-on-surface-variant text-xs font-semibold uppercase tracking-widest">Age</p>
<p class="text-2xl font-bold text-on-surface">32 Years</p>
</div>
</div>
<div class="bg-surface-container-lowest p-6 rounded-xl shadow-sm border border-outline-variant/10 flex flex-col justify-between aspect-square md:aspect-auto">
<span class="material-symbols-outlined text-error mb-2">bloodtype</span>
<div>
<p class="text-on-surface-variant text-xs font-semibold uppercase tracking-widest">Blood Type</p>
<p class="text-2xl font-bold text-on-surface">O Positive</p>
</div>
</div>
<div class="col-span-2 bg-primary-container text-on-primary-container p-6 rounded-xl relative overflow-hidden">
<div class="relative z-10">
<p class="text-on-primary-container/80 text-xs font-semibold uppercase tracking-widest">Primary Care Physician</p>
<p class="text-xl font-bold">Dr. Sarah Miller, MD</p>
<p class="text-sm opacity-90">Internal Medicine • St. Jude Medical</p>
</div>
<span class="material-symbols-outlined absolute -right-4 -bottom-4 text-9xl opacity-10 pointer-events-none">medical_services</span>
</div>
</div>
</section>
<!-- Upcoming Appointment: Glassmorphism Alert -->
<section class="bg-secondary-container/50 backdrop-blur-md p-5 rounded-xl flex items-center gap-4">
<div class="bg-surface-container-lowest w-14 h-14 rounded-xl flex flex-col items-center justify-center shadow-sm">
<span class="text-xs font-bold text-primary uppercase">Oct</span>
<span class="text-xl font-extrabold text-on-surface">24</span>
</div>
<div class="flex-1">
<h3 class="font-bold text-on-secondary-container">Upcoming Check-up</h3>
<p class="text-sm text-on-secondary-container/80">9:30 AM with Dr. Miller</p>
</div>
<button class="material-symbols-outlined text-primary p-2 bg-white rounded-full shadow-sm">chevron_right</button>
</section>
<!-- Lab Results: Editorial Cards -->
<section class="space-y-6">
<div class="flex items-center justify-between">
<h2 class="text-xl font-bold tracking-tight text-on-surface">Recent Lab Results</h2>
<button class="text-primary text-sm font-semibold">View All</button>
</div>
<div class="space-y-4">
<!-- Lab Card 1 -->
<div class="bg-surface-container-lowest p-5 rounded-xl border-l-4 border-primary">
<div class="flex justify-between items-start mb-3">
<div>
<h4 class="font-bold text-on-surface">Metabolic Panel</h4>
<p class="text-xs text-on-surface-variant font-medium">Oct 12, 2023 • Northwell Labs</p>
</div>
<div class="bg-[#007B83]/10 text-primary px-3 py-1 rounded-full text-xs font-bold uppercase">
                            Normal
                        </div>
</div>
<div class="grid grid-cols-3 gap-4">
<div>
<p class="text-[10px] text-on-surface-variant uppercase font-bold tracking-tighter">Glucose</p>
<p class="font-bold text-on-surface">92 <span class="text-[10px] font-normal">mg/dL</span></p>
</div>
<div>
<p class="text-[10px] text-on-surface-variant uppercase font-bold tracking-tighter">Sodium</p>
<p class="font-bold text-on-surface">138 <span class="text-[10px] font-normal">mEq/L</span></p>
</div>
<div>
<p class="text-[10px] text-on-surface-variant uppercase font-bold tracking-tighter">BUN</p>
<p class="font-bold text-on-surface">14 <span class="text-[10px] font-normal">mg/dL</span></p>
</div>
</div>
</div>
<!-- Lab Card 2 -->
<div class="bg-surface-container-lowest p-5 rounded-xl border-l-4 border-error">
<div class="flex justify-between items-start mb-3">
<div>
<h4 class="font-bold text-on-surface">Cholesterol Profile</h4>
<p class="text-xs text-on-surface-variant font-medium">Sep 28, 2023 • Northwell Labs</p>
</div>
<div class="bg-error-container text-on-error-container px-3 py-1 rounded-full text-xs font-bold uppercase">
                            High
                        </div>
</div>
<div class="grid grid-cols-3 gap-4">
<div>
<p class="text-[10px] text-on-surface-variant uppercase font-bold tracking-tighter">LDL</p>
<p class="font-bold text-error">162 <span class="text-[10px] font-normal">mg/dL</span></p>
</div>
<div>
<p class="text-[10px] text-on-surface-variant uppercase font-bold tracking-tighter">HDL</p>
<p class="font-bold text-on-surface">45 <span class="text-[10px] font-normal">mg/dL</span></p>
</div>
<div>
<p class="text-[10px] text-on-surface-variant uppercase font-bold tracking-tighter">Total</p>
<p class="font-bold text-error">210 <span class="text-[10px] font-normal">mg/dL</span></p>
</div>
</div>
</div>
</div>
</section>
<!-- Medical History: Horizontal Scroll Chips -->
<section class="space-y-4">
<h2 class="text-xl font-bold tracking-tight text-on-surface">Medical History</h2>
<div class="flex flex-wrap gap-2">
<span class="bg-surface-container-high px-4 py-2 rounded-full text-sm font-medium text-on-surface-variant border border-outline-variant/20">Chronic Asthma</span>
<span class="bg-surface-container-high px-4 py-2 rounded-full text-sm font-medium text-on-surface-variant border border-outline-variant/20">Hypertension (Controlled)</span>
<span class="bg-surface-container-high px-4 py-2 rounded-full text-sm font-medium text-on-surface-variant border border-outline-variant/20">Seasonal Allergies</span>
<span class="bg-surface-container-high px-4 py-2 rounded-full text-sm font-medium text-on-surface-variant border border-outline-variant/20">ACL Surgery (2018)</span>
</div>
</section>
<!-- Current Medications: Tonal Layers -->
<section class="space-y-4">
<div class="flex items-center justify-between">
<h2 class="text-xl font-bold tracking-tight text-on-surface">Current Medications</h2>
<span class="material-symbols-outlined text-primary">medication</span>
</div>
<div class="space-y-3">
<div class="bg-surface-container-low p-4 rounded-xl flex items-center gap-4 transition-all hover:bg-surface-container">
<div class="w-12 h-12 rounded-full bg-white flex items-center justify-center text-primary-container">
<span class="material-symbols-outlined">pill</span>
</div>
<div class="flex-1">
<h4 class="font-bold text-on-surface">Lisinopril</h4>
<p class="text-xs text-on-surface-variant font-medium">10mg • Once daily (Morning)</p>
</div>
<div class="text-right">
<p class="text-[10px] font-bold text-primary uppercase">Active</p>
<p class="text-xs text-on-surface-variant">Refill: 12/23</p>
</div>
</div>
<div class="bg-surface-container-low p-4 rounded-xl flex items-center gap-4 transition-all hover:bg-surface-container">
<div class="w-12 h-12 rounded-full bg-white flex items-center justify-center text-primary-container">
<span class="material-symbols-outlined">air</span>
</div>
<div class="flex-1">
<h4 class="font-bold text-on-surface">Albuterol Inhaler</h4>
<p class="text-xs text-on-surface-variant font-medium">90mcg • As needed for SOB</p>
</div>
<div class="text-right">
<p class="text-[10px] font-bold text-primary uppercase">Active</p>
<p class="text-xs text-on-surface-variant">Refill: 01/24</p>
</div>
</div>
</div>
</section>
</x-app-layout>