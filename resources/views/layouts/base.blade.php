<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Usaha Scope')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    {{-- Tailwind CDN dipakai agar tidak perlu npm. Untuk produksi, ganti dengan build Vite/Tailwind. --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: { extend: {
                fontFamily: { sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'] },
                colors: { ink: '#14213D', sand: '#F1F4F7', brand: { DEFAULT: '#0F766E', dark: '#0B5A54', soft: '#E3F2F0' } },
            } },
        };
    </script>
    <style type="text/tailwindcss">
        @layer components {
            .inp { @apply w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm focus:border-brand focus:outline-none focus:ring-2 focus:ring-brand/30; }
            .lbl { @apply mb-1 block text-sm font-medium text-slate-700; }
            .btn { @apply inline-flex items-center justify-center rounded-md bg-brand px-4 py-2 text-sm font-semibold text-white hover:bg-brand-dark focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand focus-visible:ring-offset-2; }
            .btn-line { @apply inline-flex items-center justify-center rounded-md border border-slate-300 bg-white px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand; }
            .panel { @apply rounded-lg border border-slate-200 bg-white p-5; }
            .th { @apply px-4 py-2 text-left text-xs font-semibold text-slate-500; }
            .td { @apply px-4 py-3 text-sm; }
        }
    </style>
</head>
<body class="bg-sand font-sans text-slate-800 antialiased">
    @yield('body')
    @stack('scripts')
</body>
</html>
