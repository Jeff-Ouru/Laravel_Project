<!DOCTYPE html>

<html class="light" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Inventory Digital | Clinical Precision &amp; Compassionate Care</title>
<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@400;500;700;800&amp;family=Inter:wght@400;500;600&amp;display=swap" rel="stylesheet"/>
<!-- Material Symbols -->
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<!-- Tailwind CSS -->
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<script id="tailwind-config">
      tailwind.config = {
        darkMode: "class",
        theme: {
          extend: {
            colors: {
              "on-error": "#ffffff",
              "on-error-container": "#93000a",
              "tertiary-container": "#13629d",
              "tertiary": "#004a7b",
              "on-secondary-fixed": "#002114",
              "surface": "#f7f9fb",
              "secondary": "#2c694e",
              "outline": "#6e7979",
              "secondary-fixed-dim": "#95d4b3",
              "on-tertiary-fixed-variant": "#00497a",
              "on-primary-fixed-variant": "#004f4f",
              "outline-variant": "#bec9c8",
              "surface-dim": "#d8dadc",
              "on-primary": "#ffffff",
              "secondary-container": "#aeeecb",
              "surface-container": "#eceef0",
              "surface-variant": "#e0e3e5",
              "on-primary-container": "#97e7e6",
              "inverse-surface": "#2d3133",
              "on-secondary-fixed-variant": "#0e5138",
              "primary": "#005050",
              "error-container": "#ffdad6",
              "primary-fixed": "#a0f0f0",
              "primary-container": "#006a6a",
              "secondary-fixed": "#b1f0ce",
              "on-tertiary-container": "#bfdcff",
              "error": "#ba1a1a",
              "surface-container-highest": "#e0e3e5",
              "on-secondary-container": "#316e52",
              "surface-tint": "#006a6a",
              "inverse-primary": "#84d4d3",
              "surface-container-lowest": "#ffffff",
              "on-background": "#191c1e",
              "surface-container-high": "#e6e8ea",
              "on-surface": "#191c1e",
              "inverse-on-surface": "#eff1f3",
              "surface-bright": "#f7f9fb",
              "surface-container-low": "#f2f4f6",
              "tertiary-fixed": "#d0e4ff",
              "primary-fixed-dim": "#84d4d3",
              "on-tertiary-fixed": "#001d35",
              "tertiary-fixed-dim": "#9ccaff",
              "on-surface-variant": "#3e4948",
              "on-primary-fixed": "#002020",
              "background": "#f7f9fb",
              "on-tertiary": "#ffffff",
              "on-secondary": "#ffffff"
            },
            fontFamily: {
              "headline": ["Public Sans", "sans-serif"],
              "body": ["Inter", "sans-serif"],
              "label": ["Inter", "sans-serif"]
            },
            borderRadius: {"DEFAULT": "0.125rem", "lg": "0.25rem", "xl": "0.5rem", "full": "0.75rem"},
          },
        },
      }
    </script>
<style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            display: inline-block;
            vertical-align: middle;
        }
        .glass-panel {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
        }
        .clinical-gradient {
            background: linear-gradient(135deg, #005050 0%, #006a6a 100%);
        }
        .text-shadow-sm {
            text-shadow: 0 1px 2px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body class="bg-background font-body text-on-surface antialiased">
<!-- TopNavBar (Shared Component) -->
<header class="fixed top-0 w-full z-50 bg-white/80 dark:bg-slate-900/80 backdrop-blur-md shadow-sm">
<nav class="flex justify-between items-center h-16 px-6 lg:px-12 max-w-screen-2xl mx-auto">
<div class="text-xl font-bold tracking-tighter text-teal-900 dark:text-teal-50 font-headline">
                Inventory Digital
            </div>
<div class="hidden md:flex space-x-8 font-['Public_Sans'] font-medium text-sm tracking-tight">
<a class="text-slate-600 dark:text-slate-400 hover:text-teal-600 transition-colors duration-200" href="#">Services</a>
<a class="text-slate-600 dark:text-slate-400 hover:text-teal-600 transition-colors duration-200" href="#">Expertise</a>
<a class="text-slate-600 dark:text-slate-400 hover:text-teal-600 transition-colors duration-200" href="#">Patient Portal</a>
<a class="text-slate-600 dark:text-slate-400 hover:text-teal-600 transition-colors duration-200" href="{{ route('login') }}">Clinician Login</a>
</div>
<div class="flex items-center space-x-4">
<button class="clinical-gradient text-white px-5 py-2 rounded-xl text-sm font-semibold tracking-tight shadow-md hover:opacity-90 transition-opacity">
                    Refill Now
                </button>
</div>
</nav>
</header>
<main class="pt-16">
<!-- Hero Section -->
<section class="relative min-h-[870px] flex items-center overflow-hidden bg-surface-container-low">
<div class="absolute inset-0 z-0">
<img class="w-full h-full object-cover opacity-20 mix-blend-multiply" data-alt="Modern high-tech laboratory with pharmacist working in a clean, sterile environment with soft teal lighting and medical equipment." src="https://lh3.googleusercontent.com/aida-public/AB6AXuDY_iPYybgdYem4LD0OEJ1n0lEYGipds_PiId5FwNtCmqvcV0xt4E5qmYE4y_mWjVPyqZe9Y7mDzNTjI-4hHz5jubvK4ApjKFxhmlvS0rDZq3U_3L1TiYmoKXGARlGTYiS4kZYVBRFZzgP4zM8vNTA6xLnoZnyUFE18laaLBI2UbIkg_i3r-wUFDKFZqgyfbd-pCtaCKtuzxXXVO7gsHn-yaqiBaiK0lqa0fx_NwgfCCIdpRUX5w8T_RrfWAFTxTo0MKhwQ-3z2FMMZ"/>
<div class="absolute inset-0 bg-gradient-to-r from-surface via-surface/80 to-transparent"></div>
</div>
<div class="relative z-10 max-w-7xl mx-auto px-6 lg:px-12 grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
<div class="space-y-8">
<div class="inline-flex items-center space-x-2 px-3 py-1 bg-secondary-container/30 text-on-secondary-container rounded-full text-xs font-bold uppercase tracking-widest">
<span class="material-symbols-outlined text-sm" data-icon="verified_user">verified_user</span>
<span>Clinical Excellence Certified</span>
</div>
<h1 class="font-headline text-5xl lg:text-7xl font-extrabold text-primary tracking-tighter leading-[1.1]">
                        Clinical Precision, <br/>
<span class="text-on-surface-variant font-normal italic">Compassionate Care</span>
</h1>
<p class="text-lg text-on-surface-variant max-w-lg leading-relaxed">
                        Redefining pharmacy management through technical precision and laboratory-grade standards. Secure your patient data with the next generation of digital Inventory tools.
                    </p>
<div class="flex flex-wrap gap-4 pt-4">
<button class="clinical-gradient text-white px-8 py-4 rounded-xl font-bold tracking-tight shadow-lg flex items-center gap-2 hover:scale-[1.02] transition-transform">
                            Patient Portal
                            <span class="material-symbols-outlined" data-icon="arrow_forward">arrow_forward</span>
</button>
<button class="bg-surface-container-lowest text-primary border border-outline-variant/30 px-8 py-4 rounded-xl font-bold tracking-tight shadow-sm hover:bg-surface-container-high transition-colors">
                            Clinician Login
                        </button>
</div>
</div>
<!-- Floating Bento-style Metric Cards -->
<div class="hidden lg:grid grid-cols-2 gap-4">
<div class="bg-surface-container-lowest p-6 rounded-xl shadow-sm border border-outline-variant/10 space-y-4 translate-y-8">
<div class="w-12 h-12 rounded-full bg-primary-container/10 flex items-center justify-center text-primary">
<span class="material-symbols-outlined" data-icon="medication">medication</span>
</div>
<h3 class="font-headline font-bold text-2xl">99.9%</h3>
<p class="text-xs text-on-surface-variant uppercase tracking-widest font-semibold">Dispensing Accuracy</p>
</div>
<div class="bg-surface-container-lowest p-6 rounded-xl shadow-sm border border-outline-variant/10 space-y-4">
<div class="w-12 h-12 rounded-full bg-secondary-container/20 flex items-center justify-center text-secondary">
<span class="material-symbols-outlined" data-icon="speed">speed</span>
</div>
<h3 class="font-headline font-bold text-2xl">&lt;15 min</h3>
<p class="text-xs text-on-surface-variant uppercase tracking-widest font-semibold">Average Processing</p>
</div>
<div class="col-span-2 bg-primary text-on-primary p-8 rounded-xl shadow-xl space-y-4 translate-y-4">
<div class="flex justify-between items-start">
<div class="space-y-1">
<h3 class="font-headline font-bold text-xl">Active Monitoring</h3>
<p class="text-sm opacity-80">Real-time inventory &amp; prescription tracking active.</p>
</div>
<span class="flex h-3 w-3 relative">
<span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-secondary-fixed opacity-75"></span>
<span class="relative inline-flex rounded-full h-3 w-3 bg-secondary-fixed"></span>
</span>
</div>
<div class="h-1 bg-white/20 rounded-full overflow-hidden">
<div class="h-full bg-secondary-fixed w-[78%]"></div>
</div>
</div>
</div>
</div>
</section>
<!-- Our Services Section -->
<section class="py-24 bg-surface">
<div class="max-w-7xl mx-auto px-6 lg:px-12">
<div class="flex flex-col md:flex-row justify-between items-end mb-16 gap-6">
<div class="max-w-2xl">
<h2 class="font-headline text-4xl font-bold text-primary tracking-tight mb-4">Our Services</h2>
<p class="text-on-surface-variant leading-relaxed">Advanced pharmaceutical solutions designed for modern clinical workflows. We bridge the gap between traditional care and digital efficiency.</p>
</div>
<div class="hidden md:block">
<a class="text-primary font-bold flex items-center gap-2 hover:underline decoration-2 underline-offset-8 transition-all" href="#">
                            View All Capabilities
                            <span class="material-symbols-outlined" data-icon="north_east">north_east</span>
</a>
</div>
</div>
<div class="grid grid-cols-1 md:grid-cols-3 gap-8">
<!-- Service Card 1 -->
<div class="group bg-surface-container-lowest p-8 rounded-xl transition-all duration-300 hover:shadow-2xl hover:-translate-y-2 border border-outline-variant/5">
<div class="mb-8 overflow-hidden rounded-lg aspect-video">
<img class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500" data-alt="Close up of prescription medicine bottles on a white medical tray with clean professional studio lighting" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCbs6MhhltSf2wUTXSiZCQv5YKFhU8nBydCGcYi2f4fG6nfehZd0v2EWCpHd4yOh_1YbSlyOwZvG86WmHYzuo15PNDlrCodb1fT3v-m8viv1NelIwZxaI5xf793EDAfspGA0E6Nv-RTO1vg_VVOw6oGVODJbds-N3WmVPWjMDmDrdTK_Dctg4vQ_q8B4oQTx0vH32Qfdcn85ECY0GFMyLsrFy9n4Y6rHlN2tvKYOBFwW9lnqv0ruszoy8FlHEcnWS5a1sguutdj77-h"/>
</div>
<h3 class="font-headline text-xl font-bold mb-3 text-on-surface">Prescription Management</h3>
<p class="text-on-surface-variant text-sm leading-relaxed mb-6">Automated synchronization and refills with multi-layer verification protocols for maximum patient safety.</p>
<div class="pt-4 border-t border-surface-container">
<span class="text-xs font-bold text-primary flex items-center gap-2 group-hover:gap-3 transition-all uppercase tracking-widest">
                                Learn More
                                <span class="material-symbols-outlined text-sm" data-icon="arrow_right_alt">arrow_right_alt</span>
</span>
</div>
</div>
<!-- Service Card 2 -->
<div class="group bg-surface-container-lowest p-8 rounded-xl transition-all duration-300 hover:shadow-2xl hover:-translate-y-2 border border-outline-variant/5">
<div class="mb-8 overflow-hidden rounded-lg aspect-video">
<img class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500" data-alt="Two doctors in white coats looking at a digital tablet screen discussing patient clinical data in a hospital hallway" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCie98mALXXLmWw5TOZAoibJCQFia6uL76HFvv8j229Y4873K_Kbh-yjoRiXoTOplv6AXJUfSxF6uln8vOVbyggP1jIGEChJ33CVbnNVweZZNYqkQUGyv88sYaxv8bIon9d9Kl1zckQoi4AQTt1L0T_mNyUY-n0b1333A7pq2X89DbY0mgOBk0JlT3XUATo5F9qPFJIW0DcAjOdv0XpGNAOvnZXByUAY-uAvTz7jihCtcS0S-Q1gsplZ50hsph4k8Z9da_dD8tbakyp"/>
</div>
<h3 class="font-headline text-xl font-bold mb-3 text-on-surface">Expert Consultation</h3>
<p class="text-on-surface-variant text-sm leading-relaxed mb-6">Direct access to clinical pharmacists for therapy optimization and drug interaction monitoring.</p>
<div class="pt-4 border-t border-surface-container">
<span class="text-xs font-bold text-primary flex items-center gap-2 group-hover:gap-3 transition-all uppercase tracking-widest">
                                Learn More
                                <span class="material-symbols-outlined text-sm" data-icon="arrow_right_alt">arrow_right_alt</span>
</span>
</div>
</div>
<!-- Service Card 3 -->
<div class="group bg-surface-container-lowest p-8 rounded-xl transition-all duration-300 hover:shadow-2xl hover:-translate-y-2 border border-outline-variant/5">
<div class="mb-8 overflow-hidden rounded-lg aspect-video">
<img class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500" data-alt="Medical professional administering a vaccination to a patient's arm, clean clinical setting with sterile equipment" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCUiWh4v8EPSq321lqgPTzdvLeKiytTo11iTtEEh_-EeTvSDvE2eFA1FPdB7Pkjz7K71GGUo0wlVaPueC8G_fpHQAj-wNrM8Q0HEEj0W73E-9WCu8r10v_7KzBdcjnNZMpIhNkho0mgp6-1PSIf05Elc0E9Q_rN79Xohr0FdnnLi6r1ZA4HBzO2pXhNZ7ob1IZa4PNJhbFXHTvqq_36uEYfkMqOFgPkV8UhJcMIgK3Y7xZ5LbDPc3YQHawqkNAj2KNm2JYLC1W_tTqx"/>
</div>
<h3 class="font-headline text-xl font-bold mb-3 text-on-surface">Immunizations</h3>
<p class="text-on-surface-variant text-sm leading-relaxed mb-6">Full-spectrum vaccination services including seasonal flu, travel health, and clinical preventative care.</p>
<div class="pt-4 border-t border-surface-container">
<span class="text-xs font-bold text-primary flex items-center gap-2 group-hover:gap-3 transition-all uppercase tracking-widest">
                                Learn More
                                <span class="material-symbols-outlined text-sm" data-icon="arrow_right_alt">arrow_right_alt</span>
</span>
</div>
</div>
</div>
</div>
</section>
<!-- Expertise & Trust Markers -->
<section class="py-24 bg-surface-container-low relative overflow-hidden">
<div class="absolute top-0 right-0 w-1/2 h-full bg-primary/5 -skew-x-12 translate-x-1/4 pointer-events-none"></div>
<div class="max-w-7xl mx-auto px-6 lg:px-12 grid grid-cols-1 lg:grid-cols-2 gap-20 items-center">
<div class="order-2 lg:order-1 relative">
<div class="relative rounded-2xl overflow-hidden shadow-2xl">
<img class="w-full h-[600px] object-cover" data-alt="Interior of a high-end Inventory pharmacy with wooden shelves, clean glass bottles and modern medical displays" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCFI8JplNLK9zeMY_Aii2nmuy3VwwSP0tN9arWpGPKAhQfCnMEnrv7awIvgjbCy9Q2So-ZeLDGU8LSIeUae3lrLbZ8WSgVwMe36NUX1edb2oL97MMXNp7MUxvPyPMS0RnBTrp2_whSkiGxS-wxdsxFwODdPeeLk4LjeNc0F-AfFPcPLv7plGRsl3ySwaMmU6O0Xtu1mUVBNQkX8GwHCKsC9WcCqwLESxt_Rx04Z2gRowdZ3EMermIX7v0Zs45nqSqLlTs9l3FadKpzW"/>
<div class="absolute inset-0 bg-primary/10 mix-blend-overlay"></div>
</div>
<!-- Overlapping Stat Card -->
<div class="absolute -bottom-8 -right-8 glass-panel p-8 rounded-xl shadow-2xl border border-white/40 max-w-xs">
<span class="material-symbols-outlined text-primary text-4xl mb-4" data-icon="verified">verified</span>
<p class="font-headline font-bold text-lg mb-2">HIPAA Compliant</p>
<p class="text-sm text-on-surface-variant italic">"We maintain the highest standards of data security and patient privacy in the industry."</p>
</div>
</div>
<div class="order-1 lg:order-2 space-y-10">
<div>
<h2 class="font-headline text-4xl font-bold text-primary tracking-tight mb-6">Expertise Driven by Science</h2>
<p class="text-on-surface-variant text-lg leading-relaxed">
                            Our team of Doctors of Pharmacy (PharmD) combine decades of clinical experience with cutting-edge health informatics to ensure every treatment plan is optimized for the best possible patient outcomes.
                        </p>
</div>
<div class="grid grid-cols-1 gap-6">
<div class="flex gap-6 items-start">
<div class="flex-shrink-0 w-12 h-12 rounded-lg bg-surface-container-highest flex items-center justify-center">
<span class="material-symbols-outlined text-primary" data-icon="clinical_notes">clinical_notes</span>
</div>
<div>
<h4 class="font-headline font-bold text-primary mb-1">Precision Dispensing</h4>
<p class="text-sm text-on-surface-variant">Advanced robotic systems integrated with expert human verification for zero-error tolerance.</p>
</div>
</div>
<div class="flex gap-6 items-start">
<div class="flex-shrink-0 w-12 h-12 rounded-lg bg-surface-container-highest flex items-center justify-center">
<span class="material-symbols-outlined text-primary" data-icon="health_and_safety">health_and_safety</span>
</div>
<div>
<h4 class="font-headline font-bold text-primary mb-1">Drug Interaction Screening</h4>
<p class="text-sm text-on-surface-variant">Real-time analysis against global databases to prevent adverse pharmacological events.</p>
</div>
</div>
<div class="flex gap-6 items-start">
<div class="flex-shrink-0 w-12 h-12 rounded-lg bg-surface-container-highest flex items-center justify-center">
<span class="material-symbols-outlined text-primary" data-icon="biotech">biotech</span>
</div>
<div>
<h4 class="font-headline font-bold text-primary mb-1">Compounding Laboratory</h4>
<p class="text-sm text-on-surface-variant">On-site sterile compounding facility for customized dosages and allergen-free medications.</p>
</div>
</div>
</div>
<div class="pt-6">
<div class="flex items-center gap-8 opacity-60 grayscale hover:grayscale-0 transition-all cursor-default">
<span class="material-symbols-outlined text-3xl" data-icon="trusted_health">verified</span>
<span class="material-symbols-outlined text-3xl" data-icon="health_and_safety">health_and_safety</span>
<span class="material-symbols-outlined text-3xl" data-icon="medical_information">medical_information</span>
<span class="font-headline font-black text-xl tracking-tighter">WHO</span>
</div>
</div>
</div>
</div>
</section>
<!-- Refill CTA Section -->
<section class="py-24 max-w-7xl mx-auto px-6 lg:px-12">
<div class="clinical-gradient rounded-3xl p-12 lg:p-20 relative overflow-hidden shadow-2xl">
<div class="absolute top-0 right-0 p-12 opacity-10 pointer-events-none">
<span class="material-symbols-outlined text-[16rem]" data-icon="prescriptions">prescriptions</span>
</div>
<div class="relative z-10 max-w-2xl">
<h2 class="font-headline text-4xl lg:text-5xl font-bold text-white tracking-tight mb-6">Experience Better Care Today</h2>
<p class="text-on-primary-container text-lg mb-10 opacity-90">Transfer your prescriptions in less than 2 minutes. Our clinical team handles all the communication with your previous pharmacy and provider.</p>
<div class="flex flex-wrap gap-4">
<button class="bg-white text-primary px-10 py-4 rounded-xl font-bold tracking-tight shadow-lg hover:bg-surface-container-low transition-colors">
                            Start Transfer
                        </button>
<button class="bg-primary-container text-white px-10 py-4 rounded-xl font-bold tracking-tight border border-white/20 hover:bg-white/10 transition-colors">
                            Contact a Pharmacist
                        </button>
</div>
</div>
</div>
</section>
</main>
<!-- Footer (Shared Component) -->
<footer class="w-full border-t border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-950">
<div class="py-12 px-6 lg:px-12 grid grid-cols-1 md:grid-cols-4 gap-8 max-w-7xl mx-auto">
<div class="space-y-4">
<div class="font-['Public_Sans'] font-bold text-teal-900 dark:text-white text-xl">
                    Inventory Digital
                </div>
<p class="text-slate-500 font-['Inter'] text-xs uppercase tracking-widest leading-loose">
                    © 2026 Inventory Digital. Clinical Precision Guaranteed.
                </p>
</div>
<div class="space-y-4">
<h4 class="font-['Inter'] text-xs uppercase tracking-widest text-teal-800 dark:text-teal-500 font-bold">Portal Access</h4>
<ul class="space-y-2 text-slate-500 text-xs font-['Inter'] tracking-widest uppercase">
<li><a class="hover:text-teal-700 dark:hover:text-teal-300 underline-offset-4 hover:underline" href="#">Provider Portal</a></li>
<li><a class="hover:text-teal-700 dark:hover:text-teal-300 underline-offset-4 hover:underline" href="#">Patient Portal</a></li>
<li><a class="hover:text-teal-700 dark:hover:text-teal-300 underline-offset-4 hover:underline" href="#">Refill System</a></li>
</ul>
</div>
<div class="space-y-4">
<h4 class="font-['Inter'] text-xs uppercase tracking-widest text-teal-800 dark:text-teal-500 font-bold">Compliance</h4>
<ul class="space-y-2 text-slate-500 text-xs font-['Inter'] tracking-widest uppercase">
<li><a class="hover:text-teal-700 dark:hover:text-teal-300 underline-offset-4 hover:underline" href="#">Privacy Policy</a></li>
<li><a class="hover:text-teal-700 dark:hover:text-teal-300 underline-offset-4 hover:underline" href="#">Terms of Service</a></li>
<li><a class="hover:text-teal-700 dark:hover:text-teal-300 underline-offset-4 hover:underline" href="#">HIPAA Compliance</a></li>
</ul>
</div>
<div class="space-y-4">
<h4 class="font-['Inter'] text-xs uppercase tracking-widest text-teal-800 dark:text-teal-500 font-bold">Support</h4>
<ul class="space-y-2 text-slate-500 text-xs font-['Inter'] tracking-widest uppercase">
<li><a class="hover:text-teal-700 dark:hover:text-teal-300 underline-offset-4 hover:underline" href="#">Contact Support: 0113516333</a></li>
<li><a class="hover:text-teal-700 dark:hover:text-teal-300 underline-offset-4 hover:underline" href="#">Email: Jeffter@inventorydigital.com</a></li>
<li><a class="hover:text-teal-700 dark:hover:text-teal-300 underline-offset-4 hover:underline" href="#">Location Finder: https://inventorydigital.com/locations</a></li>
</ul>
</div>
</div>
</footer>
</body></html>