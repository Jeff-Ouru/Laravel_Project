<!DOCTYPE html>
<html class="light" lang="en">
<head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Digital Apothecary - Clinical Ops Dashboard</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
<link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@400;600;700;800&amp;family=Inter:wght@400;500;600&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<script id="tailwind-config">
      tailwind.config = {
        darkMode: "class",
        theme: {
          extend: {
            colors: {
              "primary-container": "#006a6a",
              "error": "#ba1a1a",
              "on-tertiary-container": "#bfdcff",
              "tertiary-container": "#13629d",
              "on-primary-fixed": "#002020",
              "surface-container-highest": "#e0e3e5",
              "outline-variant": "#bec9c8",
              "on-tertiary": "#ffffff",
              "inverse-on-surface": "#eff1f3",
              "secondary-fixed": "#b1f0ce",
              "on-surface-variant": "#3e4948",
              "on-background": "#191c1e",
              "background": "#f7f9fb",
              "outline": "#6e7979",
              "surface-container-lowest": "#ffffff",
              "inverse-primary": "#84d4d3",
              "on-secondary": "#ffffff",
              "on-primary": "#ffffff",
              "secondary-container": "#aeeecb",
              "on-secondary-fixed-variant": "#0e5138",
              "on-error": "#ffffff",
              "on-secondary-fixed": "#002114",
              "primary-fixed-dim": "#84d4d3",
              "tertiary": "#004a7b",
              "tertiary-fixed-dim": "#9ccaff",
              "surface-variant": "#e0e3e5",
              "surface-bright": "#f7f9fb",
              "on-error-container": "#93000a",
              "tertiary-fixed": "#d0e4ff",
              "surface-container": "#eceef0",
              "inverse-surface": "#2d3133",
              "on-tertiary-fixed-variant": "#00497a",
              "primary-fixed": "#a0f0f0",
              "surface-tint": "#006a6a",
              "on-primary-container": "#97e7e6",
              "secondary": "#2c694e",
              "primary": "#005050",
              "secondary-fixed-dim": "#95d4b3",
              "on-secondary-container": "#316e52",
              "error-container": "#ffdad6",
              "surface-container-low": "#f2f4f6",
              "on-surface": "#191c1e",
              "surface-dim": "#d8dadc",
              "surface": "#f7f9fb",
              "on-tertiary-fixed": "#001d35",
              "surface-container-high": "#e6e8ea",
              "on-primary-fixed-variant": "#004f4f"
            },
            fontFamily: {
              "headline": ["Public Sans"],
              "body": ["Inter"],
              "label": ["Inter"]
            },
            borderRadius: {"DEFAULT": "0.125rem", "lg": "0.25rem", "xl": "0.5rem", "full": "0.75rem"},
          },
        },
      }
    </script>
<style>
      [x-cloak] {
        display: none !important;
      }
      .material-symbols-outlined {
        font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
      }
      body {
        font-family: 'Inter', sans-serif;
        background-color: #f7f9fb;
        color: #191c1e;
      }
      .glass-header {
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
      }
    </style>
</head>
<body class="bg-background text-on-background">
<!-- SideNavBar Component -->
<aside class="h-screen w-64 fixed left-0 top-0 flex flex-col py-6 bg-slate-50 dark:bg-slate-950 z-40">
<div class="px-6 mb-8">
<h1 class="text-lg font-black text-teal-800 dark:text-teal-200 font-headline">Clinical Ops</h1>
<p class="text-xs text-slate-500 font-medium tracking-wide"><?php echo e(Auth::user()->name); ?></p>
</div>
<nav class="flex-1 space-y-1 px-3">
<!-- Dashboard -->
<a class="flex items-center px-3 py-2.5 rounded-lg bg-teal-50 dark:bg-teal-900/20 text-teal-700 dark:text-teal-300 border-r-4 border-teal-600 transition-all font-medium text-sm group" href="/dashboard">
    <span class="material-symbols-outlined mr-3 text-[20px]" style="font-variation-settings: 'FILL' 1;">dashboard</span>
    Dashboard
</a>

<?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['prescriptions.view', 'prescriptions.manage'])): ?>
<a class="flex items-center px-3 py-2.5 rounded-lg text-slate-600 dark:text-slate-400 hover:text-teal-600 hover:bg-slate-100 dark:hover:bg-slate-900 transition-all font-medium text-sm" href="<?php echo e(route('prescriptions.index')); ?>">
    <span class="material-symbols-outlined mr-3 text-[20px]">medication</span>
    Prescriptions
</a>
<?php endif; ?>

<?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['inventory.view', 'inventory.manage'])): ?>
<a class="flex items-center px-3 py-2.5 rounded-lg text-slate-600 dark:text-slate-400 hover:text-teal-600 hover:bg-slate-100 dark:hover:bg-slate-900 transition-all font-medium text-sm" href="<?php echo e(route('inventory.index')); ?>">
    <span class="material-symbols-outlined mr-3 text-[20px]">inventory_2</span>
    Inventory
</a>
<?php endif; ?>

<!-- ===== EXPIRY MANAGEMENT SECTION ===== -->
<div x-data="{ expiryOpen: false }" class="mb-1">
    <button @click="expiryOpen = !expiryOpen" 
            class="w-full flex items-center justify-between px-3 py-2.5 rounded-lg text-slate-600 dark:text-slate-400 hover:text-teal-600 hover:bg-slate-100 dark:hover:bg-slate-900 transition-all font-medium text-sm">
        <div class="flex items-center">
            <span class="material-symbols-outlined mr-3 text-[20px]">schedule</span>
            Expiry Management
        </div>
        <svg class="h-4 w-4 transition-transform duration-200" :class="{'rotate-180': expiryOpen}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
        </svg>
    </button>
    
    <div x-show="expiryOpen" 
         x-cloak
         class="ml-4 mt-1 space-y-1 border-l-2 border-slate-200 dark:border-slate-700 pl-2">
        <a href="<?php echo e(route('inventory.expiring-soon')); ?>" 
           class="flex items-center justify-between px-3 py-2 rounded-lg text-slate-500 dark:text-slate-400 hover:text-teal-600 hover:bg-slate-100 dark:hover:bg-slate-900 transition-all text-sm">
            <div class="flex items-center">
                <span class="material-symbols-outlined mr-2 text-[18px]">warning</span>
                Expiring Soon
            </div>
            <?php
                $expiringCount = \App\Models\Inventory::whereNotNull('expiry_date')
                    ->where('expiry_date', '<=', now()->addDays(90))
                    ->where('expiry_date', '>', now())
                    ->count();
            ?>
            <?php if($expiringCount > 0): ?>
                <span class="bg-yellow-100 text-yellow-800 text-xs px-2 py-0.5 rounded-full">
                    <?php echo e($expiringCount); ?>

                </span>
            <?php endif; ?>
        </a>
        
        <a href="<?php echo e(route('inventory.expired')); ?>" 
           class="flex items-center justify-between px-3 py-2 rounded-lg text-slate-500 dark:text-slate-400 hover:text-teal-600 hover:bg-slate-100 dark:hover:bg-slate-900 transition-all text-sm">
            <div class="flex items-center">
                <span class="material-symbols-outlined mr-2 text-[18px]">cancel</span>
                Expired Drugs
            </div>
            <?php
                $expiredCount = \App\Models\Inventory::whereNotNull('expiry_date')
                    ->where('expiry_date', '<', now())
                    ->count();
            ?>
            <?php if($expiredCount > 0): ?>
                <span class="bg-red-100 text-red-800 text-xs px-2 py-0.5 rounded-full">
                    <?php echo e($expiredCount); ?>

                </span>
            <?php endif; ?>
        </a>
        
        <a href="<?php echo e(route('inventory.all-expiry')); ?>" 
           class="flex items-center px-3 py-2 rounded-lg text-slate-500 dark:text-slate-400 hover:text-teal-600 hover:bg-slate-100 dark:hover:bg-slate-900 transition-all text-sm">
            <span class="material-symbols-outlined mr-2 text-[18px]">inventory</span>
            All Expiry Dates
        </a>
    </div>
</div>
<!-- ===== END EXPIRY MANAGEMENT ===== -->

<?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['patients.view', 'patients.manage'])): ?>
<a class="flex items-center px-3 py-2.5 rounded-lg text-slate-600 dark:text-slate-400 hover:text-teal-600 hover:bg-slate-100 dark:hover:bg-slate-900 transition-all font-medium text-sm" href="<?php echo e(route('patients.index')); ?>">
    <span class="material-symbols-outlined mr-3 text-[20px]">group</span>
    Patients
</a>
<?php endif; ?>

<?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('reports.view')): ?>
<a class="flex items-center px-3 py-2.5 rounded-lg text-slate-600 dark:text-slate-400 hover:text-teal-600 hover:bg-slate-100 dark:hover:bg-slate-900 transition-all font-medium text-sm" href="<?php echo e(route('reports.index')); ?>">
    <span class="material-symbols-outlined mr-3 text-[20px]">assessment</span>
    Reports
</a>
<?php endif; ?>

<?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('users.manage')): ?>
<a class="flex items-center px-3 py-2.5 rounded-lg text-slate-600 dark:text-slate-400 hover:text-teal-600 hover:bg-slate-100 dark:hover:bg-slate-900 transition-all font-medium text-sm" href="<?php echo e(route('users.index')); ?>">
    <span class="material-symbols-outlined mr-3 text-[20px]">people</span>
    Users
</a>
<?php endif; ?>

<?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('users.manage')): ?>
<a class="flex items-center px-3 py-2.5 rounded-lg text-slate-600 dark:text-slate-400 hover:text-teal-600 hover:bg-slate-100 dark:hover:bg-slate-900 transition-all font-medium text-sm" href="<?php echo e(route('roles.index')); ?>">
    <span class="material-symbols-outlined mr-3 text-[20px]">admin_panel_settings</span>
    Roles & Permissions
</a>
<?php endif; ?>
</nav>

<div class="px-3 pt-6 mt-6 border-t border-slate-200 dark:border-slate-800 space-y-1">
    <a class="flex items-center px-3 py-2 text-slate-600 dark:text-slate-400 hover:text-teal-600 hover:bg-slate-100 dark:hover:bg-slate-900 transition-all font-medium text-sm" href="#">
        <span class="material-symbols-outlined mr-3 text-[20px]">contact_support</span>
        Support
    </a>
    <form method="POST" action="<?php echo e(route('logout')); ?>" id="logout-form">
        <?php echo csrf_field(); ?>
        <a class="flex items-center px-3 py-2 text-slate-600 dark:text-slate-400 hover:text-teal-600 hover:bg-slate-100 dark:hover:bg-slate-900 transition-all font-medium text-sm cursor-pointer" onclick="document.getElementById('logout-form').submit();">
            <span class="material-symbols-outlined mr-3 text-[20px]">logout</span>
            Sign Out
        </a>
    </form>
</div>
</aside>

<!-- Main Content Area -->
<main class="ml-64 min-h-screen">
    <header class="fixed top-0 right-0 left-64 z-30 bg-white/80 dark:bg-slate-900/80 backdrop-blur-md shadow-sm dark:shadow-none">
        <div class="flex justify-between items-center px-8 py-3 w-full">
            <div class="flex items-center space-x-6 flex-1">
                <span class="font-headline font-bold tracking-tight text-teal-800 dark:text-teal-300 text-xl">Digital Apothecary</span>
                <div class="relative max-w-md w-full ml-8">
                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm">search</span>
                    <input class="w-full pl-10 pr-4 py-2 bg-slate-100 dark:bg-slate-800 border-none rounded-xl text-sm focus:ring-2 focus:ring-primary/20 transition-all" placeholder="Search orders, patients, or meds..." type="text"/>
                </div>
            </div>
            <div class="flex items-center space-x-4">
                <!-- Notifications Dropdown -->
                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open" class="p-2 text-slate-500 hover:bg-teal-50 dark:hover:bg-teal-900/30 rounded-full transition-colors active:scale-95 relative">
                        <span class="material-symbols-outlined">notifications</span>
                        <?php if(auth()->check() && auth()->user()->unreadNotifications->count() > 0): ?>
                            <span class="absolute -top-1 -right-1 h-5 w-5 bg-red-500 text-white text-xs rounded-full flex items-center justify-center font-bold">
                                <?php echo e(auth()->user()->unreadNotifications->count()); ?>

                            </span>
                        <?php endif; ?>
                    </button>
                    <div x-show="open" @click.away="open = false" x-transition class="absolute right-0 mt-2 w-80 bg-white dark:bg-slate-800 rounded-lg shadow-lg border border-slate-200 dark:border-slate-700 z-50" style="display: none;">
                        <div class="p-4 border-b border-slate-200 dark:border-slate-700">
                            <h3 class="text-sm font-semibold text-slate-900 dark:text-slate-100">Notifications</h3>
                        </div>
                        <div class="max-h-96 overflow-y-auto">
                            <?php if(auth()->check() && auth()->user()->notifications->count() > 0): ?>
                                <?php $__currentLoopData = auth()->user()->notifications->take(10); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notification): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div class="p-4 border-b border-slate-100 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-700/50">
                                        <p class="text-sm font-medium text-slate-900 dark:text-slate-100">
                                            <?php echo e($notification->data['message'] ?? 'New notification'); ?>

                                        </p>
                                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">
                                            <?php echo e($notification->created_at->diffForHumans()); ?>

                                        </p>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <?php else: ?>
                                <div class="p-8 text-center text-slate-500 dark:text-slate-400">
                                    <span class="material-symbols-outlined text-4xl mb-2 block">notifications_off</span>
                                    <p class="text-sm">No notifications yet</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <button class="p-2 text-slate-500 hover:bg-teal-50 dark:hover:bg-teal-900/30 rounded-full transition-colors">
                    <span class="material-symbols-outlined">help</span>
                </button>
                <button class="p-2 text-slate-500 hover:bg-teal-50 dark:hover:bg-teal-900/30 rounded-full transition-colors">
                    <span class="material-symbols-outlined">settings</span>
                </button>
                <div class="h-8 w-8 rounded-full bg-primary overflow-hidden ml-2 ring-2 ring-primary/10">
                    <img class="h-full w-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAMM0a8vI8I7ly0851P0wbjHOJAjCd0g4CTdbAL-Spr6cBp7V3O79uGFF8m0q3QJ0z76aa_J6R6kf1gxjTpI3DphbRKX7ZCLNR4HKGaR4_AZPC8iXIe3z-MGmwYpfLk9Do3ogOxayZSKL1JCAsnf09xgL_udpuEtZWC2_FvEWM0grrpe8siAby0ae6DLlXuhvcZmENu7aGH_svtKBRkY_wxIrAnG3uqj3wxI4f2WTjgVObB7Hc2P6Y0RCrXhZKJv3BSuPSqH-o_3iR6"/>
                </div>
            </div>
        </div>
        <div class="bg-slate-100 dark:bg-slate-800 h-[1px] opacity-15"></div>
    </header>

    <?php echo e($slot); ?>

</main>

<!-- Contextual Floating Action Button -->
<button class="fixed bottom-8 right-8 h-14 w-14 rounded-full bg-primary text-white shadow-xl flex items-center justify-center transition-transform hover:scale-110 active:scale-95 group z-50" style="background: linear-gradient(135deg, #005050 0%, #006a6a 100%);">
    <span class="material-symbols-outlined text-[28px]">add_shopping_cart</span>
    <span class="absolute right-full mr-4 bg-on-surface text-surface-container-lowest px-3 py-1 rounded-lg text-sm font-medium opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap shadow-lg">New Inventory Order</span>
</button>
</body>
</html><?php /**PATH C:\Users\USER\Desktop\IS-PROJECT\Pharmacy_APP\resources\views/layouts/app.blade.php ENDPATH**/ ?>