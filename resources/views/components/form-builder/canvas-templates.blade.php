{{-- Canvas templates. Every placed-field card and every field preview widget
     is authored here in Blade and cloned by the JS at runtime — so no field
     markup is hand-built as raw HTML strings in JavaScript. --}}

{{-- Placed-field card chrome --}}
<template id="fb-tpl-card">
    <div class="fb-card group relative rounded-xl border border-slate-200 bg-white p-4 shadow-sm transition hover:border-indigo-300 hover:shadow">
        <div class="flex items-start justify-between gap-3">
            <div class="min-w-0 flex-1">
                <div class="flex items-center gap-1.5">
                    <span class="fb-card-label text-sm font-medium text-slate-800"></span>
                    <span class="fb-card-required hidden text-red-500">*</span>
                </div>
                <div class="fb-card-body mt-2"></div>
            </div>

            <div class="flex shrink-0 items-center gap-0.5 opacity-60 transition group-hover:opacity-100">
                <button type="button" class="fb-handle flex h-7 w-7 cursor-grab items-center justify-center rounded-md text-slate-400 hover:bg-slate-100 hover:text-slate-600 active:cursor-grabbing" title="Drag to reorder">
                    <x-ui.icon name="drag" class="h-4 w-4" />
                </button>
                <button type="button" data-action="edit" class="flex h-7 w-7 items-center justify-center rounded-md text-slate-400 hover:bg-indigo-50 hover:text-indigo-600" title="Edit">
                    <x-ui.icon name="edit" class="h-4 w-4" />
                </button>
                <button type="button" data-action="duplicate" class="flex h-7 w-7 items-center justify-center rounded-md text-slate-400 hover:bg-slate-100 hover:text-slate-600" title="Duplicate">
                    <x-ui.icon name="copy" class="h-4 w-4" />
                </button>
                <button type="button" data-action="delete" class="flex h-7 w-7 items-center justify-center rounded-md text-slate-400 hover:bg-red-50 hover:text-red-600" title="Delete">
                    <x-ui.icon name="trash" class="h-4 w-4" />
                </button>
            </div>
        </div>

        {{-- Inline delete confirmation (bonus) --}}
        <div class="fb-confirm mt-3 hidden items-center justify-between gap-2 rounded-lg bg-red-50 px-3 py-2 text-sm text-red-700">
            <span>Remove this field?</span>
            <span class="flex gap-2">
                <button type="button" data-action="confirm-delete" class="rounded-md bg-red-600 px-2.5 py-1 text-xs font-medium text-white hover:bg-red-700">Delete</button>
                <button type="button" data-action="cancel-delete" class="rounded-md border border-red-200 bg-white px-2.5 py-1 text-xs font-medium text-red-600 hover:bg-red-50">Cancel</button>
            </span>
        </div>
    </div>
</template>

@php $preview = 'w-full rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-500'; @endphp

{{-- Preview widgets (disabled) — covers text/number/email/phone/date/file --}}
<template id="fb-prev-input">
    <input class="fb-bind-input {{ $preview }}" disabled>
</template>

<template id="fb-prev-textarea">
    <textarea class="fb-bind-input {{ $preview }}" rows="3" disabled></textarea>
</template>

{{-- Select (dropdown / state / city) --}}
<template id="fb-prev-select">
    <select class="fb-bind-select {{ $preview }}" disabled></select>
</template>
<template id="fb-prev-option"><option></option></template>

{{-- Radio / checkbox choice group --}}
<template id="fb-prev-choice">
    <div class="fb-bind-choice space-y-1.5"></div>
</template>
<template id="fb-prev-choice-row">
    <label class="flex items-center gap-2 text-sm text-slate-500">
        <input class="fb-choice-control h-4 w-4 border-slate-300" disabled>
        <span class="fb-choice-label"></span>
    </label>
</template>

{{-- State & City combined --}}
<template id="fb-prev-statecity">
    <div class="grid grid-cols-2 gap-2">
        <select class="{{ $preview }}" disabled><option>State</option></select>
        <select class="{{ $preview }}" disabled><option>City</option></select>
    </div>
</template>

{{-- Structural / layout --}}
<template id="fb-prev-heading"><h3 class="fb-bind-text text-xl font-semibold text-slate-800"></h3></template>
<template id="fb-prev-paragraph"><p class="fb-bind-text text-sm text-slate-500"></p></template>
<template id="fb-prev-spacer"><div class="h-5 rounded border border-dashed border-slate-200"></div></template>
<template id="fb-prev-divider">
    <div class="relative py-2 text-center">
        <div class="absolute inset-x-0 top-1/2 border-t-2 border-dashed border-slate-300"></div>
        <span class="relative bg-white px-2 text-xs font-medium uppercase tracking-wide text-slate-400">Page Break</span>
    </div>
</template>
<template id="fb-prev-hidden">
    <div class="flex items-center gap-1.5 text-xs italic text-slate-400">
        <x-ui.icon name="eye-off" class="h-3.5 w-3.5" />
        <span>Hidden field<span class="fb-bind-hidden"></span></span>
    </div>
</template>
