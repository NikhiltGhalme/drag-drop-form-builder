<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Form Builder' }}</title>

    {{-- Tailwind via Play CDN: keeps the assignment's "runs with `php artisan
         serve` — no extra config steps" promise (no node/build pipeline). --}}
    <script src="https://cdn.tailwindcss.com?plugins=forms"></script>

    {{-- SortableJS: drag-and-drop engine (palette → canvas + canvas reorder) --}}
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.6/Sortable.min.js"></script>

    <style>
        [v-cloak], .fb-hidden { display: none !important; }
        /* SortableJS drag affordances */
        .sortable-ghost { opacity: .4; }
        .sortable-drag  { opacity: .9; }
        /* Canvas highlight on active drag-over (bonus) */
        #fbCanvas.fb-dragover { border-color: #6366f1; background: #eef2ff; }
    </style>
</head>
<body class="h-full bg-slate-100 text-slate-800 antialiased">
    @yield('content')
    @stack('scripts')
</body>
</html>
