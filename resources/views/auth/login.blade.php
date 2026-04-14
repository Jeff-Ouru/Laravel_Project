<!DOCTYPE html>

<html class="light" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Digital Apothecary - Login</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@400;600;700;800&amp;family=Inter:wght@400;500;600&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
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
              "on-background": "#191e1e",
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
      .glass-card {
        background: rgba(255, 255, 255, 0.85);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
      }
      .bg-medical-mesh {
        background-color: #f7f9fb;
        background-image: 
          radial-gradient(at 0% 0%, rgba(0, 106, 106, 0.05) 0px, transparent 50%),
          radial-gradient(at 100% 100%, rgba(0, 74, 123, 0.05) 0px, transparent 50%);
      }
      .material-symbols-outlined {
        font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
      }
    </style>
</head>
<body class="bg-medical-mesh font-body text-on-surface min-h-screen flex flex-col">
<main class="flex-grow flex items-center justify-center p-6 relative overflow-hidden">
<div class="absolute inset-0 z-0 opacity-20 pointer-events-none">
<img class="w-full h-full object-cover" data-alt="blurred background of a high-end clean laboratory with medical supplies and glass containers in soft teal and white lighting" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCZ6Uhp7SJvcGBtEdSwvlr_IXjVgNaAdeV1EMWS1xjYJ6aqX7NN6OKuaYBhi_g9vfgMI2rACuRnELu9Ptb0-2XlGA2Y1aUYssUs1Bdft7Nnw4Ry8iNxC8xIHvZyD_2-VGHfKIXsx3OPOUVuTJEtudbCKOPmDbDeOm1Qu8MZELHj26xHoSibfpgriHrTgkyzG_kRZIQwwJIfng2uohDivk14JOxa9AYwA98ieotMqsoD-m6-xfdLPGjBqModXlLmAfeJZ66q-2JiIew8"/>
</div>
<div class="z-10 w-full max-w-md">
<div class="text-center mb-10">
<div class="inline-flex items-center justify-center w-16 h-16 bg-primary-container rounded-full mb-4 shadow-lg shadow-primary/20">
<span class="material-symbols-outlined text-white text-3xl" style="font-variation-settings: 'FILL' 1;">medical_services</span>
</div>
<h1 class="font-headline text-3xl font-extrabold text-primary tracking-tight mb-2">Digital Apothecary</h1>
<p class="text-on-surface-variant font-medium text-sm">Clinical Precision Pharmacy Management</p>
</div>
<div class="glass-card p-10 rounded-xl shadow-2xl shadow-on-surface/5 border border-white/50">
<div class="mb-8">
<h2 class="text-xl font-bold text-on-surface">System Access</h2>
<p class="text-on-surface-variant text-sm mt-1">Please enter your clinical credentials</p>
</div>
<form class="space-y-6" method="POST" action="{{route('login')}}">
@csrf
<div>
<label class="block text-xs font-bold uppercase tracking-wider text-on-surface-variant mb-2 ml-1" for="username">
                            Staff Identifier
                        </label>
<div class="relative group">
<div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
<span class="material-symbols-outlined text-on-surface-variant text-lg group-focus-within:text-primary transition-colors">badge</span>
</div>
<input class="block w-full pl-11 pr-4 py-3 bg-surface-container-highest border-transparent rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary focus:bg-primary-container/5 transition-all text-sm font-medium" id="email" name="email" placeholder="e.g. john.doe@hospital.com" type="text"/>
</div>
</div>
<div>
<div class="flex justify-between items-center mb-2 ml-1">
<label class="block text-xs font-bold uppercase tracking-wider text-on-surface-variant" for="password">
Password                            </label>
<a class="text-xs font-semibold text-primary hover:text-primary-container transition-colors" href="#">Forgot Access?</a>
</div>
<div class="relative group">
<div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
<span class="material-symbols-outlined text-on-surface-variant text-lg group-focus-within:text-primary transition-colors">lock_person</span>
</div>
<input class="block w-full pl-11 pr-12 py-3 bg-surface-container-highest border-transparent rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary focus:bg-primary-container/5 transition-all text-sm font-medium" id="password" name="password" placeholder="••••••••" type="password"/>
<button class="absolute inset-y-0 right-0 pr-4 flex items-center text-on-surface-variant hover:text-primary transition-colors" type="button">
<span class="material-symbols-outlined text-lg">visibility</span>
</button>
</div>
</div>
<div class="flex items-center">
<input class="h-4 w-4 text-primary focus:ring-primary border-outline-variant rounded-sm" id="remember-me" name="remember-me" type="checkbox"/>
<label class="ml-3 block text-sm font-medium text-on-surface-variant" for="remember-me">
                            Authorize this workstation for 12 hours
                        </label>
</div>
<button class="w-full flex justify-center items-center py-3.5 px-4 border border-transparent rounded-lg shadow-lg text-sm font-bold text-white hover:opacity-90 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary transition-all active:scale-[0.98]" style="background: linear-gradient(135deg, #005050 0%, #006a6a 100%)" type="submit">
<span class="mr-2">Secure Login</span>
<span class="material-symbols-outlined text-sm">arrow_forward</span>
</button>
</form>
<div class="mt-8 pt-6 border-t border-outline-variant/15 flex items-center justify-between">
<div class="flex items-center space-x-2">
<div class="w-2 h-2 rounded-full bg-secondary"></div>
<span class="text-[10px] font-bold uppercase tracking-tighter text-on-surface-variant">Network Secure</span>
</div>
<span class="text-[10px] font-medium text-on-surface-variant">v4.2.0-Clinical</span>
</div>
</div>
<p class="mt-8 text-center text-xs text-on-surface-variant/60 leading-relaxed px-4">
                This is a restricted clinical management system. Unauthorized access is strictly prohibited and subject to institutional audit. 
                <br class="hidden sm:block"/>By logging in, you agree to the HIPAA Compliance and Data Privacy terms.
            </p>
</div>
</main>
<footer class="py-6 px-10 flex flex-col md:flex-row items-center justify-between text-on-surface-variant/50 text-[11px] font-medium uppercase tracking-widest z-10">
<div>© 2024 Digital Apothecary Systems Inc.</div>
<div class="flex space-x-6 mt-2 md:mt-0">
<a class="hover:text-primary transition-colors" href="#">Security Protocol</a>
<a class="hover:text-primary transition-colors" href="#">System Status</a>
<a class="hover:text-primary transition-colors" href="#">Support Portal</a>
</div>
</footer>
</body></html>