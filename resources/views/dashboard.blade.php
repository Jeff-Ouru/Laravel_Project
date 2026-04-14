<x-app-layout>
  <!-- TopAppBar Component -->
<div class="p-8 pt-24">
<!-- Hero Stats Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
<!-- Card 1: Total Prescriptions -->
<div class="bg-surface-container-lowest p-6 rounded-full shadow-sm flex flex-col justify-between group hover:shadow-md transition-shadow">
<div class="flex justify-between items-start mb-4">
<div class="p-2 bg-primary-container/10 rounded-xl">
<span class="material-symbols-outlined text-primary" style="font-variation-settings: 'FILL' 1;">prescriptions</span>
</div>
<span class="text-xs font-bold text-secondary flex items-center bg-secondary-container/20 px-2 py-1 rounded-full">+12%</span>
</div>
<div>
<p class="text-sm font-label text-on-surface-variant mb-1">Total Prescriptions Today</p>
<h3 class="text-3xl font-headline font-bold text-on-surface">142</h3>
</div>
</div>
<!-- Card 2: Pending Refills -->
<div class="bg-surface-container-lowest p-6 rounded-full shadow-sm flex flex-col justify-between hover:shadow-md transition-shadow">
<div class="flex justify-between items-start mb-4">
<div class="p-2 bg-tertiary-container/10 rounded-xl">
<span class="material-symbols-outlined text-tertiary" style="font-variation-settings: 'FILL' 1;">pending_actions</span>
</div>
</div>
<div>
<p class="text-sm font-label text-on-surface-variant mb-1">Pending Refills</p>
<h3 class="text-3xl font-headline font-bold text-on-surface">28</h3>
</div>
</div>
<!-- Card 3: Low Stock -->
<div class="bg-surface-container-lowest p-6 rounded-full shadow-sm flex flex-col justify-between hover:shadow-md transition-shadow">
<div class="flex justify-between items-start mb-4">
<div class="p-2 bg-error-container/20 rounded-xl">
<span class="material-symbols-outlined text-error" style="font-variation-settings: 'FILL' 1;">inventory</span>
</div>
</div>
<div>
<p class="text-sm font-label text-on-surface-variant mb-1">Low Stock Items</p>
<h3 class="text-3xl font-headline font-bold text-error">9</h3>
</div>
</div>
<!-- Card 4: Appointments -->
<div class="bg-surface-container-lowest p-6 rounded-full shadow-sm flex flex-col justify-between hover:shadow-md transition-shadow">
<div class="flex justify-between items-start mb-4">
<div class="p-2 bg-secondary-container/10 rounded-xl">
<span class="material-symbols-outlined text-secondary" style="font-variation-settings: 'FILL' 1;">event</span>
</div>
</div>
<div>
<p class="text-sm font-label text-on-surface-variant mb-1">Patient Appointments</p>
<h3 class="text-3xl font-headline font-bold text-on-surface">14</h3>
</div>
</div>
</div>
<!-- Detailed Section: Recent Orders -->
<section class="bg-surface-container-low rounded-xl p-1 overflow-hidden">
<div class="bg-surface-container-lowest rounded-xl p-6 shadow-sm">
<div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
<div>
<h2 class="text-xl font-headline font-bold text-on-surface">Recent Prescription Orders</h2>
<p class="text-sm text-on-surface-variant">Live clinical queue for Unit A</p>
</div>
<div class="flex items-center space-x-3">
<button class="flex items-center px-4 py-2 bg-surface-container rounded-xl text-sm font-medium text-on-surface-variant hover:bg-surface-container-high transition-colors">
<span class="material-symbols-outlined mr-2 text-[18px]">filter_list</span>
                                Filter
                            </button>
<button class="flex items-center px-4 py-2 bg-primary text-white rounded-xl text-sm font-medium shadow-md hover:shadow-lg transition-all active:scale-95" style="background: linear-gradient(135deg, #005050 0%, #006a6a 100%);">
<span class="material-symbols-outlined mr-2 text-[18px]">add</span>
                                New Prescription
                            </button>
</div>
</div>
<!-- Data Table -->
<div class="overflow-x-auto">
<table class="w-full text-left border-collapse">
<thead>
<tr class="bg-surface-container-low text-on-surface-variant">
<th class="py-4 px-4 font-label text-xs uppercase tracking-wider rounded-l-xl">Order ID</th>
<th class="py-4 px-4 font-label text-xs uppercase tracking-wider">Patient Name</th>
<th class="py-4 px-4 font-label text-xs uppercase tracking-wider">Medication</th>
<th class="py-4 px-4 font-label text-xs uppercase tracking-wider">Dosage</th>
<th class="py-4 px-4 font-label text-xs uppercase tracking-wider">Status</th>
<th class="py-4 px-4 font-label text-xs uppercase tracking-wider rounded-r-xl">Actions</th>
</tr>
</thead>
<tbody class="divide-y divide-slate-100">
<!-- Row 1 -->
<tr class="hover:bg-slate-50/50 transition-colors">
<td class="py-5 px-4 text-sm font-medium text-teal-800">#RX-8291</td>
<td class="py-5 px-4">
<div class="flex items-center">
<div class="h-8 w-8 rounded-full bg-slate-200 flex items-center justify-center mr-3 text-xs font-bold text-slate-600">JS</div>
<span class="text-sm font-medium text-on-surface">Julianne Smith</span>
</div>
</td>
<td class="py-5 px-4 text-sm text-on-surface">Atorvastatin</td>
<td class="py-5 px-4 text-sm text-on-surface-variant">20mg QD</td>
<td class="py-5 px-4">
<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-secondary-container text-on-secondary-container">
<span class="w-1.5 h-1.5 rounded-full bg-secondary mr-2"></span> Ready
                                        </span>
</td>
<td class="py-5 px-4">
<button class="p-1 hover:bg-slate-100 rounded-lg text-slate-400 hover:text-primary transition-colors">
<span class="material-symbols-outlined text-[20px]">more_vert</span>
</button>
</td>
</tr>
<!-- Row 2 -->
<tr class="hover:bg-slate-50/50 transition-colors">
<td class="py-5 px-4 text-sm font-medium text-teal-800">#RX-8292</td>
<td class="py-5 px-4">
<div class="flex items-center">
<div class="h-8 w-8 rounded-full bg-slate-200 flex items-center justify-center mr-3 text-xs font-bold text-slate-600">MR</div>
<span class="text-sm font-medium text-on-surface">Marcus Reed</span>
</div>
</td>
<td class="py-5 px-4 text-sm text-on-surface">Amoxicillin</td>
<td class="py-5 px-4 text-sm text-on-surface-variant">500mg TID</td>
<td class="py-5 px-4">
<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-tertiary-container/10 text-tertiary-container animate-pulse">
<span class="w-1.5 h-1.5 rounded-full bg-tertiary mr-2"></span> Processing
                                        </span>
</td>
<td class="py-5 px-4">
<button class="p-1 hover:bg-slate-100 rounded-lg text-slate-400 hover:text-primary transition-colors">
<span class="material-symbols-outlined text-[20px]">more_vert</span>
</button>
</td>
</tr>
<!-- Row 3 -->
<tr class="hover:bg-slate-50/50 transition-colors">
<td class="py-5 px-4 text-sm font-medium text-teal-800">#RX-8293</td>
<td class="py-5 px-4">
<div class="flex items-center">
<div class="h-8 w-8 rounded-full bg-slate-200 flex items-center justify-center mr-3 text-xs font-bold text-slate-600">LL</div>
<span class="text-sm font-medium text-on-surface">Lana Lopez</span>
</div>
</td>
<td class="py-5 px-4 text-sm text-on-surface">Lisinopril</td>
<td class="py-5 px-4 text-sm text-on-surface-variant">10mg QD</td>
<td class="py-5 px-4">
<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-error-container text-on-error-container">
<span class="w-1.5 h-1.5 rounded-full bg-error mr-2"></span> Pending
                                        </span>
</td>
<td class="py-5 px-4">
<button class="p-1 hover:bg-slate-100 rounded-lg text-slate-400 hover:text-primary transition-colors">
<span class="material-symbols-outlined text-[20px]">more_vert</span>
</button>
</td>
</tr>
<!-- Row 4 -->
<tr class="hover:bg-slate-50/50 transition-colors">
<td class="py-5 px-4 text-sm font-medium text-teal-800">#RX-8294</td>
<td class="py-5 px-4">
<div class="flex items-center">
<div class="h-8 w-8 rounded-full bg-slate-200 flex items-center justify-center mr-3 text-xs font-bold text-slate-600">DW</div>
<span class="text-sm font-medium text-on-surface">David Wong</span>
</div>
</td>
<td class="py-5 px-4 text-sm text-on-surface">Metformin</td>
<td class="py-5 px-4 text-sm text-on-surface-variant">1000mg BID</td>
<td class="py-5 px-4">
<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-slate-100 text-slate-600">
<span class="w-1.5 h-1.5 rounded-full bg-slate-400 mr-2"></span> Picked Up
                                        </span>
</td>
<td class="py-5 px-4">
<button class="p-1 hover:bg-slate-100 rounded-lg text-slate-400 hover:text-primary transition-colors">
<span class="material-symbols-outlined text-[20px]">more_vert</span>
</button>
</td>
</tr>
</tbody>
</table>
</div>
<!-- Pagination-style footer -->
<div class="mt-8 flex items-center justify-between">
<p class="text-xs text-on-surface-variant">Showing 4 of 124 active prescriptions</p>
<div class="flex space-x-2">
<button class="px-3 py-1 bg-surface-container rounded-lg text-xs font-semibold text-on-surface-variant hover:bg-surface-container-high transition-colors">Previous</button>
<button class="px-3 py-1 bg-primary text-white rounded-lg text-xs font-semibold shadow-sm">Next</button>
</div>
</div>
</div>
</section>
<!-- Bottom Asymmetric Grid: Inventory & Alerts -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mt-10">
<!-- Patient Appointments List -->
<div class="lg:col-span-1 bg-surface-container-lowest p-6 rounded-xl shadow-sm">
<div class="flex items-center justify-between mb-6">
<h3 class="text-lg font-headline font-bold text-on-surface">Next Appointments</h3>
<a class="text-xs font-bold text-primary hover:underline" href="#">View All</a>
</div>
<div class="space-y-4">
<div class="flex items-center p-3 rounded-xl hover:bg-slate-50 transition-colors">
<div class="flex-shrink-0 text-center mr-4">
<span class="block text-[10px] uppercase font-bold text-slate-400">Oct</span>
<span class="block text-lg font-bold text-teal-800">24</span>
</div>
<div class="flex-1">
<h4 class="text-sm font-semibold text-on-surface">Consultation</h4>
<p class="text-xs text-on-surface-variant">Sarah Jenkins • 09:30 AM</p>
</div>
<span class="material-symbols-outlined text-slate-300">chevron_right</span>
</div>
<div class="flex items-center p-3 rounded-xl hover:bg-slate-50 transition-colors">
<div class="flex-shrink-0 text-center mr-4">
<span class="block text-[10px] uppercase font-bold text-slate-400">Oct</span>
<span class="block text-lg font-bold text-teal-800">24</span>
</div>
<div class="flex-1">
<h4 class="text-sm font-semibold text-on-surface">Vaccination</h4>
<p class="text-xs text-on-surface-variant">Robert Frost • 11:15 AM</p>
</div>
<span class="material-symbols-outlined text-slate-300">chevron_right</span>
</div>
</div>
</div>
<!-- Inventory Trends (Mock Visualization Area) -->
<div class="lg:col-span-2 bg-surface-container-lowest p-6 rounded-xl shadow-sm relative overflow-hidden">
<div class="absolute top-0 right-0 p-8 opacity-5">
<span class="material-symbols-outlined text-[120px]">show_chart</span>
</div>
<div class="flex items-center justify-between mb-6">
<h3 class="text-lg font-headline font-bold text-on-surface">Inventory Insights</h3>
<div class="flex space-x-2">
<span class="inline-flex items-center px-2 py-1 rounded bg-slate-100 text-[10px] font-bold text-slate-500">WEEKLY</span>
<span class="inline-flex items-center px-2 py-1 rounded bg-teal-50 text-[10px] font-bold text-teal-600">MONTHLY</span>
</div>
</div>
<div class="grid grid-cols-2 md:grid-cols-3 gap-6">
<div class="p-4 bg-surface-container-low rounded-xl">
<p class="text-xs text-on-surface-variant mb-1">Top Mover</p>
<h4 class="text-sm font-bold text-on-surface">Lisinopril 10mg</h4>
<div class="mt-2 h-1 w-full bg-slate-200 rounded-full">
<div class="h-1 bg-primary rounded-full" style="width: 85%"></div>
</div>
</div>
<div class="p-4 bg-surface-container-low rounded-xl">
<p class="text-xs text-on-surface-variant mb-1">Stock Turnover</p>
<h4 class="text-sm font-bold text-on-surface">4.2x / mo</h4>
<div class="mt-2 h-1 w-full bg-slate-200 rounded-full">
<div class="h-1 bg-secondary rounded-full" style="width: 65%"></div>
</div>
</div>
<div class="p-4 bg-surface-container-low rounded-xl">
<p class="text-xs text-on-surface-variant mb-1">Reorder Rate</p>
<h4 class="text-sm font-bold text-on-surface">Low (12%)</h4>
<div class="mt-2 h-1 w-full bg-slate-200 rounded-full">
<div class="h-1 bg-error rounded-full" style="width: 12%"></div>
</div>
</div>
</div>
</div>
</div>
</div>
</x-app-layout>
