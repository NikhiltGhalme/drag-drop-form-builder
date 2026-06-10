@props([
    'variant' => 'primary', // primary | outline | danger | ghost
    'type'    => 'button',
])

@php
    $variants = [
        'primary' => 'bg-indigo-600 text-white border border-transparent hover:bg-indigo-700 focus:ring-indigo-300',
        'outline' => 'bg-white text-slate-700 border border-slate-300 hover:bg-slate-50 focus:ring-slate-200',
        'danger'  => 'bg-red-600 text-white border border-transparent hover:bg-red-700 focus:ring-red-300',
        'ghost'   => 'bg-transparent text-slate-500 border border-transparent hover:bg-slate-100 focus:ring-slate-200',
    ];
    $base = 'inline-flex items-center justify-center gap-2 rounded-lg px-4 py-2 text-sm font-medium shadow-sm transition focus:outline-none focus:ring-2 disabled:opacity-50 disabled:pointer-events-none';
@endphp

<button type="{{ $type }}"
    {{ $attributes->merge(['class' => $base . ' ' . ($variants[$variant] ?? $variants['primary'])]) }}>
    {{ $slot }}
</button>
