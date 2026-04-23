<!DOCTYPE html>
<html class="light" lang="id"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Dashboard PeTIK Jombang Pro V2</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<style type="text/tailwindcss">
        :root {
            --primary-color: #991b1b;
            --primary-hover: #7f1d1d;
            --background-light: #fdf2f2;
            --sidebar-active-bg: #fee2e2;
        }
        @layer base {
            body { font-family: 'Inter', sans-serif; }
        }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .active-nav {
            background-color: var(--sidebar-active-bg);
            color: var(--primary-color);
        }
        .glass-card {
            @apply bg-white/80 dark:bg-gray-900/80 backdrop-blur-md border border-red-50 dark:border-gray-800 shadow-sm;
        }
    </style>
<script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#991b1b",
                        "background-light": "#f8f9fa",
                        "background-dark": "#0f172a",
                    },
                    fontFamily: {
                        "display": ["Inter", "sans-serif"]
                    },
                    borderRadius: {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                },
            },
        }
    </script>
</head>
<body class="bg-background-light dark:bg-background-dark text-[#1e293b] dark:text-gray-100 font-display min-h-screen">
<div class="flex h-screen overflow-hidden">
<aside class="w-64 bg-white dark:bg-gray-900 border-r border-red-100 dark:border-gray-800 flex flex-col h-full shrink-0">
<div class="p-6 flex flex-col h-full justify-between">
<div class="flex flex-col gap-8">
<div class="flex items-center gap-3">
<div class="bg-primary rounded-lg p-2 text-white shadow-lg shadow-red-900/20">
<span class="material-symbols-outlined text-2xl">school</span>
</div>
<div class="flex flex-col">
<h1 class="text-primary text-lg font-extrabold leading-none tracking-tight uppercase">PeTIK Jombang</h1>
<p class="text-gray-500 text-[10px] font-bold uppercase tracking-widest mt-1">Dashboard Akademik</p>
</div>
</div>
<nav class="flex flex-col gap-1">
<a class="flex items-center gap-3 px-3 py-2.5 rounded-lg active-nav" href="#">
<span class="material-symbols-outlined text-[22px]">dashboard</span>
<span class="text-sm font-semibold">Dashboard Utama</span>
</a>
<a class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-500 hover:bg-red-50 dark:hover:bg-gray-800 transition-colors" href="#">
<span class="material-symbols-outlined text-[22px]">groups</span>
<span class="text-sm font-semibold">Data Mahasiswa</span>
</a>
<a class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-500 hover:bg-red-50 dark:hover:bg-gray-800 transition-colors" href="#">
<span class="material-symbols-outlined text-[22px]">calendar_month</span>
<span class="text-sm font-semibold">Kehadiran</span>
</a>
<a class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-500 hover:bg-red-50 dark:hover:bg-gray-800 transition-colors" href="#">
<span class="material-symbols-outlined text-[22px]">grade</span>
<span class="text-sm font-semibold">Nilai &amp; Akademik</span>
</a>
<a class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-500 hover:bg-red-50 dark:hover:bg-gray-800 transition-colors" href="#">
<span class="material-symbols-outlined text-[22px]">description</span>
<span class="text-sm font-semibold">Laporan Mingguan</span>
</a>
</nav>
</div>
<div class="flex flex-col gap-4">
<button class="bg-primary hover:bg-red-800 text-white rounded-lg py-2.5 px-4 text-sm font-bold flex items-center justify-center gap-2 transition-all shadow-md">
<span class="material-symbols-outlined text-sm">help_center</span>
                    Pusat Bantuan
                </button>
<div class="flex flex-col gap-1 border-t border-red-50 dark:border-gray-800 pt-4">
<a class="flex items-center gap-3 px-3 py-2 text-gray-500 hover:text-primary transition-colors" href="#">
<span class="material-symbols-outlined text-[20px]">settings</span>
<span class="text-sm font-medium">Pengaturan</span>
</a>
<a class="flex items-center gap-3 px-3 py-2 text-rose-600 hover:text-rose-700 transition-colors" href="#">
<span class="material-symbols-outlined text-[20px]">logout</span>
<span class="text-sm font-medium">Keluar</span>
</a>
</div>
</div>
</div>
</aside>
<div class="flex-1 flex flex-col overflow-y-auto">
<header class="bg-white/80 dark:bg-gray-900/80 backdrop-blur-md border-b border-red-50 dark:border-gray-800 h-16 sticky top-0 z-10 px-8 flex items-center justify-between shrink-0">
<div class="flex items-center gap-6 flex-1">
<h2 class="text-gray-900 dark:text-white text-lg font-bold">Ringkasan Akademik</h2>
<div class="max-w-md w-full relative">
<span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-[20px]">search</span>
<input class="w-full bg-gray-50 dark:bg-gray-800 border-none rounded-lg pl-10 pr-4 py-2 text-sm focus:ring-2 focus:ring-primary/20" placeholder="Cari data mahasiswa atau laporan..." type="text"/>
</div>
</div>
<div class="flex items-center gap-4">
<div class="flex gap-2 mr-4 border-r border-red-50 dark:border-gray-800 pr-4 items-center">
<button class="w-10 h-10 flex items-center justify-center rounded-lg bg-gray-50 dark:bg-gray-800 text-gray-500 hover:text-primary transition-colors" onclick="document.documentElement.classList.toggle('dark')">
<span class="material-symbols-outlined dark:hidden">dark_mode</span>
<span class="material-symbols-outlined hidden dark:block">light_mode</span>
</button>
<button class="w-10 h-10 flex items-center justify-center rounded-lg bg-gray-50 dark:bg-gray-800 text-gray-500 hover:text-primary relative">
<span class="material-symbols-outlined">notifications</span>
<span class="absolute top-2.5 right-2.5 w-2 h-2 bg-red-600 rounded-full border-2 border-white dark:border-gray-900"></span>
</button>
</div>
<div class="flex items-center gap-3">
<div class="text-right hidden sm:block">
<p class="text-sm font-bold text-gray-900 dark:text-white leading-none">Admin PeTIK</p>
<p class="text-[11px] text-primary font-medium mt-1">Staf Akademik</p>
</div>
<div class="size-10 rounded-full bg-cover bg-center border-2 border-primary/20" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuC826oODmCq-R2dzJoRZ7HCSHlmU49u2i-zFAQG1YqN1GJPH-4e4_bMZsmVCEW6jeC57F4H8frS9ZwXbvxMtdo3j3SLhUqzpAZYVm0T9SwvbV_plFiwRAm4fW6yFtZ45GmnRouRSeKliUT4HAsc7AaqpwimR6pgJd8BcG6fa975zwlQhrPd6NAbsOZ8cvSxbACI-_I3ov0CHfcp857fG2q99zhQOrnQejl-mTcB5zTufDRqkuvff94723jCBMy9CHK5hzNIyi1PcOI");'></div>
</div>
</div>
</header>
<main class="p-8 max-w-7xl w-full mx-auto flex-1">
<div class="mb-8">
<h1 class="text-2xl font-bold text-gray-900 dark:text-white">Akademik PeTIK Jombang</h1>
<p class="text-gray-500 text-sm mt-1">Selamat datang kembali, pantau perkembangan akademik mahasiswa hari ini.</p>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
<div class="glass-card p-6 rounded-xl border border-red-50 dark:border-gray-800 shadow-sm">
<div class="flex justify-between items-start mb-4">
<div class="flex items-center gap-3">
<div class="bg-red-50 dark:bg-red-900/20 p-2 rounded-lg text-primary">
<span class="material-symbols-outlined text-xl">groups</span>
</div>
<p class="text-gray-500 text-xs font-bold uppercase tracking-wider">Total Mahasiswa</p>
</div>
<span class="text-emerald-600 bg-emerald-50 dark:bg-emerald-500/10 px-2 py-0.5 rounded text-[10px] font-bold">AKTIF</span>
</div>
<h3 class="text-3xl font-bold text-gray-900 dark:text-white mb-2">156</h3>
<div class="h-10 w-full overflow-hidden">
<svg class="w-full h-full" preserveAspectRatio="none" viewBox="0 0 100 40">
<path d="M0 35 Q10 25 20 30 T40 10 T60 20 T80 5 T100 15" fill="none" stroke="#991b1b" stroke-width="2" vector-effect="non-scaling-stroke"></path>
</svg>
</div>
</div>
<div class="glass-card p-6 rounded-xl border border-red-50 dark:border-gray-800 shadow-sm">
<div class="flex justify-between items-start mb-4">
<div class="flex items-center gap-3">
<div class="bg-red-50 dark:bg-red-900/20 p-2 rounded-lg text-primary">
<span class="material-symbols-outlined text-xl">event_available</span>
</div>
<p class="text-gray-500 text-xs font-bold uppercase tracking-wider">Kehadiran Hari Ini</p>
</div>
<span class="text-emerald-600 bg-emerald-50 dark:bg-emerald-500/10 px-2 py-0.5 rounded text-[10px] font-bold">98.2%</span>
</div>
<h3 class="text-3xl font-bold text-gray-900 dark:text-white mb-2">153/156</h3>
<div class="h-10 w-full overflow-hidden">
<svg class="w-full h-full" preserveAspectRatio="none" viewBox="0 0 100 40">
<path d="M0 30 Q15 10 30 25 T50 5 T75 20 T100 10" fill="none" stroke="#991b1b" stroke-width="2" vector-effect="non-scaling-stroke"></path>
</svg>
</div>
</div>
<div class="glass-card p-6 rounded-xl border border-red-50 dark:border-gray-800 shadow-sm">
<div class="flex justify-between items-start mb-4">
<div class="flex items-center gap-3">
<div class="bg-red-50 dark:bg-red-900/20 p-2 rounded-lg text-primary">
<span class="material-symbols-outlined text-xl">school</span>
</div>
<p class="text-gray-500 text-xs font-bold uppercase tracking-wider">Nilai Rata-rata</p>
</div>
<span class="text-primary bg-red-50 dark:bg-red-500/10 px-2 py-0.5 rounded text-[10px] font-bold">IPK 3.45</span>
</div>
<h3 class="text-3xl font-bold text-gray-900 dark:text-white mb-2">85.4</h3>
<div class="h-10 w-full overflow-hidden">
<svg class="w-full h-full" preserveAspectRatio="none" viewBox="0 0 100 40">
<path d="M0 10 Q25 40 50 15 T75 35 T100 20" fill="none" stroke="#991b1b" stroke-width="2" vector-effect="non-scaling-stroke"></path>
</svg>
</div>
</div>
<div class="glass-card p-6 rounded-xl border border-red-50 dark:border-gray-800 shadow-sm">
<div class="flex justify-between items-start mb-4">
<div class="flex items-center gap-3">
<div class="bg-red-50 dark:bg-red-900/20 p-2 rounded-lg text-primary">
<span class="material-symbols-outlined text-xl">trending_up</span>
</div>
<p class="text-gray-500 text-xs font-bold uppercase tracking-wider">Laporan Minggu Ini</p>
</div>
<span class="text-emerald-600 bg-emerald-50 dark:bg-emerald-500/10 px-2 py-0.5 rounded text-[10px] font-bold">+12</span>
</div>
<h3 class="text-3xl font-bold text-gray-900 dark:text-white mb-2">42</h3>
<div class="h-10 w-full overflow-hidden">
<svg class="w-full h-full" preserveAspectRatio="none" viewBox="0 0 100 40">
<path d="M0 35 Q20 35 40 25 T60 15 T80 25 T100 5" fill="none" stroke="#991b1b" stroke-width="2" vector-effect="non-scaling-stroke"></path>
</svg>
</div>
</div>
</div>
<div class="glass-card rounded-xl border border-red-50 dark:border-gray-800 shadow-sm p-6 mb-8">
<div class="flex items-center justify-between mb-8">
<div>
<h3 class="text-lg font-bold text-gray-900 dark:text-white">Tren Laporan Mingguan</h3>
<p class="text-sm text-gray-500">Volume submisi laporan mahasiswa 7 hari terakhir</p>
</div>
<div class="flex items-center gap-3">
<div class="flex items-center gap-2 mr-4">
<span class="w-3 h-3 rounded-sm bg-primary"></span>
<span class="text-[10px] font-bold text-gray-500 uppercase">Terkirim</span>
</div>
<select class="text-xs font-bold border-red-100 dark:border-gray-700 bg-white dark:bg-gray-800 rounded-lg focus:ring-primary/20">
<option>Minggu Ini</option>
<option>Minggu Lalu</option>
</select>
</div>
</div>
<div class="flex items-end justify-between h-56 gap-6 px-2">
<div class="flex flex-col items-center flex-1 gap-3 h-full justify-end">
<div class="w-full bg-red-100 dark:bg-gray-800/50 rounded-t-lg relative group h-[60%] transition-all hover:bg-red-200 dark:hover:bg-gray-700">
<div class="absolute bottom-0 w-full bg-primary rounded-t-lg shadow-lg shadow-red-900/10" style="height: 100%"></div>
<div class="opacity-0 group-hover:opacity-100 absolute -top-8 left-1/2 -translate-x-1/2 bg-gray-900 text-white text-[10px] py-1 px-2 rounded z-20 whitespace-nowrap">12 Laporan</div>
</div>
<span class="text-[10px] font-bold text-gray-400">SEN</span>
</div>
<div class="flex flex-col items-center flex-1 gap-3 h-full justify-end">
<div class="w-full bg-red-100 dark:bg-gray-800/50 rounded-t-lg relative group h-[45%] transition-all hover:bg-red-200 dark:hover:bg-gray-700">
<div class="absolute bottom-0 w-full bg-primary rounded-t-lg" style="height: 100%"></div>
<div class="opacity-0 group-hover:opacity-100 absolute -top-8 left-1/2 -translate-x-1/2 bg-gray-900 text-white text-[10px] py-1 px-2 rounded z-20 whitespace-nowrap">9 Laporan</div>
</div>
<span class="text-[10px] font-bold text-gray-400">SEL</span>
</div>
<div class="flex flex-col items-center flex-1 gap-3 h-full justify-end">
<div class="w-full bg-red-100 dark:bg-gray-800/50 rounded-t-lg relative group h-[85%] transition-all hover:bg-red-200 dark:hover:bg-gray-700">
<div class="absolute bottom-0 w-full bg-primary rounded-t-lg" style="height: 100%"></div>
<div class="opacity-0 group-hover:opacity-100 absolute -top-8 left-1/2 -translate-x-1/2 bg-gray-900 text-white text-[10px] py-1 px-2 rounded z-20 whitespace-nowrap">18 Laporan</div>
</div>
<span class="text-[10px] font-bold text-gray-400">RAB</span>
</div>
<div class="flex flex-col items-center flex-1 gap-3 h-full justify-end">
<div class="w-full bg-red-100 dark:bg-gray-800/50 rounded-t-lg relative group h-[70%] transition-all hover:bg-red-200 dark:hover:bg-gray-700">
<div class="absolute bottom-0 w-full bg-primary rounded-t-lg" style="height: 100%"></div>
<div class="opacity-0 group-hover:opacity-100 absolute -top-8 left-1/2 -translate-x-1/2 bg-gray-900 text-white text-[10px] py-1 px-2 rounded z-20 whitespace-nowrap">15 Laporan</div>
</div>
<span class="text-[10px] font-bold text-gray-400">KAM</span>
</div>
<div class="flex flex-col items-center flex-1 gap-3 h-full justify-end">
<div class="w-full bg-red-100 dark:bg-gray-800/50 rounded-t-lg relative group h-[95%] transition-all hover:bg-red-200 dark:hover:bg-gray-700">
<div class="absolute bottom-0 w-full bg-primary rounded-t-lg" style="height: 100%"></div>
<div class="opacity-0 group-hover:opacity-100 absolute -top-8 left-1/2 -translate-x-1/2 bg-gray-900 text-white text-[10px] py-1 px-2 rounded z-20 whitespace-nowrap">22 Laporan</div>
</div>
<span class="text-[10px] font-bold text-gray-400">JUM</span>
</div>
<div class="flex flex-col items-center flex-1 gap-3 h-full justify-end">
<div class="w-full bg-red-100 dark:bg-gray-800/50 rounded-t-lg relative group h-[30%] transition-all hover:bg-red-200 dark:hover:bg-gray-700">
<div class="absolute bottom-0 w-full bg-primary/40 rounded-t-lg" style="height: 100%"></div>
<div class="opacity-0 group-hover:opacity-100 absolute -top-8 left-1/2 -translate-x-1/2 bg-gray-900 text-white text-[10px] py-1 px-2 rounded z-20 whitespace-nowrap">6 Laporan</div>
</div>
<span class="text-[10px] font-bold text-gray-400">SAB</span>
</div>
<div class="flex flex-col items-center flex-1 gap-3 h-full justify-end">
<div class="w-full bg-red-100 dark:bg-gray-800/50 rounded-t-lg relative group h-[20%] transition-all hover:bg-red-200 dark:hover:bg-gray-700">
<div class="absolute bottom-0 w-full bg-primary/40 rounded-t-lg" style="height: 100%"></div>
<div class="opacity-0 group-hover:opacity-100 absolute -top-8 left-1/2 -translate-x-1/2 bg-gray-900 text-white text-[10px] py-1 px-2 rounded z-20 whitespace-nowrap">4 Laporan</div>
</div>
<span class="text-[10px] font-bold text-gray-400">MIN</span>
</div>
</div>
</div>
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
<div class="lg:col-span-2 space-y-8">
<div class="glass-card rounded-xl overflow-hidden">
<div class="px-6 py-5 border-b border-red-50 dark:border-gray-800 bg-red-50/30 dark:bg-red-900/5">
<h3 class="text-lg font-bold text-primary">Rangkuman Minggu Ini</h3>
</div>
<div class="p-6 grid grid-cols-1 sm:grid-cols-3 gap-6">
<div class="flex flex-col gap-1">
<span class="text-xs font-bold text-gray-500 uppercase tracking-widest">Pencapaian</span>
<p class="text-sm font-medium">95% Mahasiswa mengumpulkan laporan tepat waktu.</p>
</div>
<div class="flex flex-col gap-1">
<span class="text-xs font-bold text-gray-500 uppercase tracking-widest">Fokus Utama</span>
<p class="text-sm font-medium">Persiapan Ujian Tengah Semester (UTS) Ganjil.</p>
</div>
<div class="flex flex-col gap-1">
<span class="text-xs font-bold text-gray-500 uppercase tracking-widest">Catatan</span>
<p class="text-sm font-medium text-amber-700">3 Mahasiswa memerlukan bimbingan tambahan.</p>
</div>
</div>
</div>
<div class="glass-card rounded-xl overflow-hidden">
<div class="px-6 py-5 border-b border-red-50 dark:border-gray-800 flex justify-between items-center">
<h3 class="text-lg font-bold">Aktivitas Terkini</h3>
<button class="text-primary text-sm font-bold hover:underline">Lihat Semua</button>
</div>
<div class="overflow-x-auto">
<table class="w-full">
<thead>
<tr class="text-left bg-gray-50 dark:bg-gray-800/50">
<th class="px-6 py-3 text-[11px] font-bold text-gray-500 uppercase tracking-wider">Waktu</th>
<th class="px-6 py-3 text-[11px] font-bold text-gray-500 uppercase tracking-wider">Mahasiswa</th>
<th class="px-6 py-3 text-[11px] font-bold text-gray-500 uppercase tracking-wider">Aktivitas</th>
<th class="px-6 py-3 text-[11px] font-bold text-gray-500 uppercase tracking-wider">Status</th>
<th class="px-6 py-3 text-[11px] font-bold text-gray-500 uppercase tracking-wider text-right">Opsi</th>
</tr>
</thead>
<tbody class="divide-y divide-red-50 dark:divide-gray-800">
<tr class="hover:bg-red-50/30 dark:hover:bg-gray-800 transition-colors">
<td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">24 Okt, 14:22</td>
<td class="px-6 py-4 whitespace-nowrap">
<div class="flex items-center gap-2">
<div class="size-6 rounded-full bg-cover" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuC2AJyFce-luEfABcBF8JpbjfN_DJ_c3-y_OCDnFsoEVcvcxYLnka3bQmFM2wc2xnaB1E4VfwbeZa3Sg48S58ftt4NY2149eXLo7t8V_C8pJuah6cHECYa25UShhNX3-VKBlOtxS3rMO__0ByF_gC3PUIqqXVQ0DS049njG0PehTS9VaPm6mzxsUvcxybSA-9QJiQZgPeSGcJtYYgVy1IDkX5GOcELE2yPqUhmamaY9m9z1SJrvZ_JwMQWott1yiF7AP3H5K9EJYOI')"></div>
<span class="text-sm font-semibold">Anita Wijaya</span>
</div>
</td>
<td class="px-6 py-4 whitespace-nowrap text-sm">Submit Laporan Mingguan</td>
<td class="px-6 py-4 whitespace-nowrap">
<span class="px-2 py-1 rounded-full text-[10px] font-bold bg-amber-100 text-amber-700">DITINJAU</span>
</td>
<td class="px-6 py-4 whitespace-nowrap text-right">
<button class="text-gray-400 hover:text-primary"><span class="material-symbols-outlined">more_horiz</span></button>
</td>
</tr>
<tr class="hover:bg-red-50/30 dark:hover:bg-gray-800 transition-colors">
<td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">24 Okt, 13:05</td>
<td class="px-6 py-4 whitespace-nowrap">
<div class="flex items-center gap-2">
<div class="size-6 rounded-full bg-cover" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuD-Y4AUPB7CgwOVoS2CJgZ2pLVnX_ooK9tu5co7GMzOBRo6C-aX74hC84q59eePeko9x-DthwcLHbSLFRIhR_8OLD21x9QVhxNo3SshaCU4WMiV3uloWjHKAIoxoKkWIFCB2xhvqzZ1LT7JaQGpMtCBMGdEmrh5FQKdro3HAA983mywR1tpIkRhl3jzAIc66J1QAspzPF2-OIbhFdDKzhbFq8CRXLJvCOpZBGIflfITCzagIqoMB_yzER_JtucBp2or7Kc6fgz9deM')"></div>
<span class="text-sm font-semibold">Dimas Pratama</span>
</div>
</td>
<td class="px-6 py-4 whitespace-nowrap text-sm">Update Data Profil</td>
<td class="px-6 py-4 whitespace-nowrap">
<span class="px-2 py-1 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-700">BERHASIL</span>
</td>
<td class="px-6 py-4 whitespace-nowrap text-right">
<button class="text-gray-400 hover:text-primary"><span class="material-symbols-outlined">more_horiz</span></button>
</td>
</tr>
<tr class="hover:bg-red-50/30 dark:hover:bg-gray-800 transition-colors">
<td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">24 Okt, 11:45</td>
<td class="px-6 py-4 whitespace-nowrap">
<div class="flex items-center gap-2">
<div class="size-6 rounded-full bg-cover" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuC1GISehM5J_FaLoD7n00jUGjubSSs6kjPLQ9hhp0NdeEuSui1yWuPeMegu7j1Bsc0DPCjPV_ryPKDdRZqMBfJCR4PRPLcetWBoSSbyK3Qce3HtmfwAYitkZK6hI6Q9AYfO0eG79_jcL6JrRAPembU2OnTwnp7JG0x8qz5-zYUjRC6_N1fH6poJ_3zIdi1ICj2KigJV55nBW1YL3wfgi2xkfAi8lx0nPOIBmKHA-9ebjoxhzYbo8eZLrSsU_Wbg98PJaGuUTKQN8mM')"></div>
<span class="text-sm font-semibold">Siti Aminah</span>
</div>
</td>
<td class="px-6 py-4 whitespace-nowrap text-sm">Input Nilai Matkul IT</td>
<td class="px-6 py-4 whitespace-nowrap">
<span class="px-2 py-1 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-700">VALID</span>
</td>
<td class="px-6 py-4 whitespace-nowrap text-right">
<button class="text-gray-400 hover:text-primary"><span class="material-symbols-outlined">more_horiz</span></button>
</td>
</tr>
</tbody>
</table>
</div>
</div>
</div>
<div class="flex flex-col gap-8">
<div class="glass-card rounded-xl p-6">
<h3 class="text-sm font-bold mb-6">Status Sistem</h3>
<div class="flex flex-col items-center gap-4">
<div class="relative size-32">
<svg class="w-full h-full transform -rotate-90">
<circle class="text-gray-100 dark:text-gray-800" cx="64" cy="64" fill="transparent" r="56" stroke="currentColor" stroke-width="8"></circle>
<circle class="text-primary" cx="64" cy="64" fill="transparent" r="56" stroke="currentColor" stroke-dasharray="351.8" stroke-dashoffset="35.18" stroke-width="8"></circle>
</svg>
<div class="absolute inset-0 flex flex-col items-center justify-center">
<span class="text-2xl font-bold">98%</span>
<span class="text-[10px] uppercase font-bold text-gray-400 tracking-wider">Optimal</span>
</div>
</div>
<div class="grid grid-cols-2 gap-4 w-full mt-2">
<div class="text-center">
<p class="text-[10px] font-bold text-gray-400 uppercase">Memori</p>
<p class="text-sm font-bold">2.4 / 8 GB</p>
</div>
<div class="text-center">
<p class="text-[10px] font-bold text-gray-400 uppercase">CPU Load</p>
<p class="text-sm font-bold">8%</p>
</div>
</div>
</div>
</div>
<div class="glass-card rounded-xl p-6">
<h3 class="text-sm font-bold mb-4">Staf Akademik Aktif</h3>
<div class="flex flex-col gap-4">
<div class="flex items-center justify-between">
<div class="flex items-center gap-3">
<div class="size-8 rounded-full bg-cover" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuDiLpdc-gr6I-x_tPaweD77iXQyQ6_ta_wuR_5Pk_zC2U9hir1udCvxWs_BpTAXlvfbJKcGNtVHmgx4TQgdoh-P2DnF0R_dK_aWlBvDkaMxYen8DO1gKcVrvlpDXsjY2glrCHdyTYbxjQNqXqohm5Mft7zfki9xZCxpExThWnsCE29I0gPgDS-OxQVJQAvlDWXZOX8R7iOedx_m7LMGobwxHWDl0-d8RN5B8oQSV-BQpEHEUxQK2DoFLfD8xuvRwc6Ermnv97bGKSU')"></div>
<div>
<p class="text-xs font-bold leading-none">Indra Jaya</p>
<p class="text-[10px] text-emerald-600 font-medium">Online</p>
</div>
</div>
<span class="material-symbols-outlined text-[16px] text-gray-400">chat</span>
</div>
<div class="flex items-center justify-between">
<div class="flex items-center gap-3">
<div class="size-8 rounded-full bg-cover" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuA1_THXJXsUtJY9IM_6b_BjrT92HIisHz-7K7HQLlSl4-bX7y2HDC1v3sBRrLyHtNPnvKHp9QHAMyhptqnqDHWI2R446NS7KSW4R4vPGteeYVSflB7VklZ6wZbUjACh9dfXZGJdFXQEUEHjjk91l6A0b8dm3YIWVJkTJgG8JpxPOgQlpiNWKZn8hXpPdGBIzZvBOG4DkDBvOFVjVAonh6xcohkXk0dvZRB5br3abbVlqizqrLTf2YZRx4MKOsfst8z_ZON-Dg_9XA4')"></div>
<div>
<p class="text-xs font-bold leading-none">Maya Sari</p>
<p class="text-[10px] text-emerald-600 font-medium">Online</p>
</div>
</div>
<span class="material-symbols-outlined text-[16px] text-gray-400">chat</span>
</div>
</div>
<button class="w-full mt-4 text-xs font-bold text-gray-500 border border-red-50 dark:border-gray-800 rounded-lg py-2 hover:bg-red-50 dark:hover:bg-gray-800 transition-colors">
                            Log Aktivitas Staf
                        </button>
</div>
</div>
</div>
</main>
<footer class="bg-white/80 dark:bg-gray-900/80 backdrop-blur-md border-t border-red-50 dark:border-gray-800 px-8 py-6">
<div class="max-w-7xl mx-auto flex flex-col md:flex-row justify-between items-center gap-6">
<div class="flex flex-col items-center md:items-start">
<p class="text-sm text-gray-600 dark:text-gray-400 font-medium">
                        © 2024 PeTIK Jombang - Hak Cipta Dilindungi
                    </p>
<div class="flex items-center gap-2 mt-1.5">
<span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
<span class="text-[10px] font-bold text-gray-400 tracking-widest uppercase">Server Status: Operasional</span>
</div>
</div>
<div class="flex flex-wrap items-center justify-center gap-x-8 gap-y-2">
<a class="text-xs font-semibold text-gray-500 hover:text-primary transition-colors flex items-center gap-1" href="#">
                        Kebijakan Privasi
                    </a>
<a class="text-xs font-semibold text-gray-500 hover:text-primary transition-colors flex items-center gap-1" href="#">
                        Syarat &amp; Ketentuan
                    </a>
<a class="text-xs font-semibold text-gray-500 hover:text-primary transition-colors flex items-center gap-1" href="#">
                        Pusat Bantuan
                    </a>
</div>
<div class="flex items-center gap-3">
<div class="h-4 w-px bg-gray-200 dark:bg-gray-800 hidden md:block"></div>
<div class="flex items-center gap-2 bg-gray-50 dark:bg-gray-800 px-3 py-1.5 rounded-full border border-gray-100 dark:border-gray-700 shadow-sm">
<span class="material-symbols-outlined text-[14px] text-primary">verified</span>
<span class="text-[10px] font-bold text-gray-600 dark:text-gray-400">v2.4.0-Enterprise</span>
</div>
</div>
</div>
</footer>
</div>
</div>

</body></html>