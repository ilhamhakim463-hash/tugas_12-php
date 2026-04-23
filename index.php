<!DOCTYPE html>
<html class="light" lang="id"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Dashboard PeTIK II Jombang Pro V2</title>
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
<?php include_once 'sidebar.php'; ?>
<div class="flex-1 flex flex-col overflow-y-auto">
<?php include_once 'header.php'; ?>
<?php include_once 'home.php'; ?>
<?php include_once 'footer.php'; ?>
</div>
</div>
</body></html>
