@props(['name' => 'input'])

@php
    // Compact, single source of truth for the inline icons used across the
    // builder (palette tiles + action buttons). Heroicons-style stroke paths.
    $paths = [
        'input'     => '<path d="M4 7h16M4 12h10M4 17h7"/>',
        'textarea'  => '<rect x="4" y="5" width="16" height="14" rx="2"/><path d="M8 9h8M8 13h6"/>',
        'hash'      => '<path d="M5 9h14M5 15h14M11 4 9 20M16 4l-2 16"/>',
        'mail'      => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>',
        'phone'     => '<path d="M5 4h4l2 5-3 2a11 11 0 0 0 5 5l2-3 5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2"/>',
        'list'      => '<path d="M8 6h12M8 12h12M8 18h12M4 6h.01M4 12h.01M4 18h.01"/>',
        'radio'     => '<circle cx="12" cy="12" r="8"/><circle cx="12" cy="12" r="3"/>',
        'check'     => '<rect x="4" y="4" width="16" height="16" rx="3"/><path d="m8 12 3 3 5-6"/>',
        'calendar'  => '<rect x="4" y="5" width="16" height="16" rx="2"/><path d="M4 9h16M8 3v4M16 3v4"/>',
        'upload'    => '<path d="M12 16V4m0 0L8 8m4-4 4 4M5 20h14"/>',
        'heading'   => '<path d="M6 4v16M18 4v16M6 12h12"/>',
        'text'      => '<path d="M5 6h14M5 10h14M5 14h10M5 18h7"/>',
        'newline'   => '<path d="M4 7h16M20 7v6a2 2 0 0 1-2 2H7m0 0 3-3m-3 3 3 3"/>',
        'pagebreak' => '<path d="M4 12h16M7 4h10M7 20h10" stroke-dasharray="3 3"/>',
        'eye-off'   => '<path d="m3 3 18 18M10.6 10.6a3 3 0 0 0 4.2 4.2M9.9 5.1A9.8 9.8 0 0 1 12 5c5 0 9 4 9 7a11 11 0 0 1-2.2 3M6.2 6.2A11.6 11.6 0 0 0 3 12c0 3 4 7 9 7a9.6 9.6 0 0 0 3-.5"/>',
        'pin'       => '<path d="M12 21s7-6 7-11a7 7 0 1 0-14 0c0 5 7 11 7 11"/><circle cx="12" cy="10" r="2.5"/>',
        // action icons
        'drag'      => '<circle cx="9" cy="6" r="1"/><circle cx="9" cy="12" r="1"/><circle cx="9" cy="18" r="1"/><circle cx="15" cy="6" r="1"/><circle cx="15" cy="12" r="1"/><circle cx="15" cy="18" r="1"/>',
        'edit'      => '<path d="M4 20h4L18 10l-4-4L4 16v4ZM14 6l4 4"/>',
        'copy'      => '<rect x="9" y="9" width="11" height="11" rx="2"/><path d="M5 15V5a2 2 0 0 1 2-2h10"/>',
        'trash'     => '<path d="M4 7h16M9 7V5h6v2M6 7l1 13h10l1-13"/>',
    ];
    $svg = $paths[$name] ?? $paths['input'];
@endphp

<svg {{ $attributes->merge(['class' => 'w-5 h-5', 'aria-hidden' => 'true']) }}
     viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"
     stroke-linecap="round" stroke-linejoin="round">
    {!! $svg !!}
</svg>
