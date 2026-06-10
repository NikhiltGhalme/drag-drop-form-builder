@extends('layouts.form-builder')

@section('content')
@php $submissionUrl = url('/forms/submit'); @endphp

<div class="mx-auto max-w-7xl px-4 py-6 lg:px-8" id="formBuilder" data-submission-url="{{ $submissionUrl }}">

    {{-- ───────── Header bar ───────── --}}
    <header class="mb-5 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
            <div class="min-w-0 flex-1 lg:max-w-xl">
                <input id="fbTitle" type="text" maxlength="200" value="Untitled Form"
                       class="w-full border-0 border-b border-transparent bg-transparent px-0 text-2xl font-semibold text-slate-800 transition focus:border-indigo-400 focus:outline-none focus:ring-0"
                       placeholder="Untitled Form">
                <div class="mt-1.5 flex items-center justify-between">
                    <p class="text-sm text-slate-400">
                        Submission URL:
                        <span class="font-medium text-slate-500">{{ $submissionUrl }}</span>
                    </p>
                    <span class="text-xs text-slate-400"><span id="fbTitleCount">0</span>/200</span>
                </div>
            </div>

            {{-- Toolbar: undo / redo / preview --}}
            <div class="flex items-center gap-2">
                <x-ui.button variant="outline" id="fbUndo" title="Undo (Ctrl+Z)" disabled>↶ Undo</x-ui.button>
                <x-ui.button variant="outline" id="fbRedo" title="Redo (Ctrl+Y)" disabled>↷ Redo</x-ui.button>
                <x-ui.button variant="outline" id="fbPreview">👁 Preview</x-ui.button>
            </div>
        </div>

        {{-- Tabs --}}
        <div class="mt-4 flex gap-6 border-b border-slate-200">
            <button data-tab="editor" class="fb-tab -mb-px border-b-2 border-indigo-500 px-1 pb-2.5 text-sm font-medium text-indigo-600">Form Editor</button>
            <button data-tab="settings" class="fb-tab -mb-px border-b-2 border-transparent px-1 pb-2.5 text-sm font-medium text-slate-400 hover:text-slate-600">Settings</button>
        </div>
    </header>

    {{-- ───────── Editor tab ───────── --}}
    <div data-panel="editor" class="grid grid-cols-1 gap-6 lg:grid-cols-3">

        {{-- Drop canvas (left) --}}
        <section class="lg:col-span-2">
            <div id="fbCanvas"
                 class="min-h-[28rem] space-y-3 rounded-2xl border-2 border-dashed border-slate-300 bg-white/60 p-4 transition">
                <div id="fbEmpty" class="flex min-h-[24rem] flex-col items-center justify-center text-center text-slate-400">
                    <x-ui.icon name="input" class="mb-3 h-10 w-10 text-slate-300" />
                    <p class="text-sm font-medium">Drag elements from the right panel to build your form &rarr;</p>
                    <p class="mt-1 text-xs">Drop fields here, then click <span class="font-medium">edit</span> to configure them.</p>
                </div>
            </div>
        </section>

        {{-- Field palette / options (right) --}}
        <aside class="lg:col-span-1">
            <div class="sticky top-6 rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="flex gap-1 border-b border-slate-100 p-2">
                    <button data-subtab="add" class="fb-subtab flex-1 rounded-lg bg-indigo-50 px-3 py-2 text-sm font-medium text-indigo-600">Add Fields</button>
                    <button data-subtab="options" class="fb-subtab flex-1 rounded-lg px-3 py-2 text-sm font-medium text-slate-500 hover:bg-slate-50">Field Options</button>
                </div>

                <div class="max-h-[calc(100vh-12rem)] overflow-y-auto p-4">
                    <div data-subpanel="add">
                        <x-form-builder.palette />
                    </div>
                    <div data-subpanel="options" class="fb-hidden">
                        <div id="fbNoSelection" class="py-10 text-center text-sm text-slate-400">
                            Select a field on the canvas to edit its options.
                        </div>
                        <div id="fbOptionsForm" class="fb-hidden">
                            <x-form-builder.field-options />
                        </div>
                    </div>
                </div>
            </div>
        </aside>
    </div>

    {{-- ───────── Settings tab (non-functional placeholder per spec) ───────── --}}
    <div data-panel="settings" class="fb-hidden">
        <div class="rounded-2xl border border-slate-200 bg-white p-10 text-center text-sm text-slate-400 shadow-sm">
            Settings are out of scope for this assignment — only the Form Editor is functional.
        </div>
    </div>

    {{-- ───────── Footer actions ───────── --}}
    <footer class="mt-6 flex items-center justify-between">
        <x-ui.button variant="outline" id="fbCancel">Cancel</x-ui.button>
        <x-ui.button variant="primary" id="fbNext">Next &rarr;</x-ui.button>
    </footer>
</div>

{{-- ───────── JSON schema modal (Next) ───────── --}}
<div id="fbJsonModal" class="fb-hidden fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
    <div class="flex max-h-[85vh] w-full max-w-2xl flex-col overflow-hidden rounded-2xl bg-white shadow-xl">
        <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
            <h2 class="text-base font-semibold text-slate-800">Form JSON Schema</h2>
            <div class="flex items-center gap-2">
                <x-ui.button variant="outline" id="fbCopyJson">Copy</x-ui.button>
                <button data-close="json" class="flex h-8 w-8 items-center justify-center rounded-lg text-slate-400 hover:bg-slate-100">&times;</button>
            </div>
        </div>
        <pre id="fbJsonOutput" class="flex-1 overflow-auto bg-slate-50 p-5 text-xs leading-relaxed text-slate-700"></pre>
    </div>
</div>

{{-- ───────── Preview modal (bonus) ───────── --}}
<div id="fbPreviewModal" class="fb-hidden fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
    <div class="flex max-h-[85vh] w-full max-w-2xl flex-col overflow-hidden rounded-2xl bg-white shadow-xl">
        <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
            <h2 class="text-base font-semibold text-slate-800">Form Preview</h2>
            <button data-close="preview" class="flex h-8 w-8 items-center justify-center rounded-lg text-slate-400 hover:bg-slate-100">&times;</button>
        </div>
        <form id="fbPreviewBody" class="flex-1 space-y-4 overflow-auto p-6"></form>
    </div>
</div>

{{-- Cloneable templates for cards, previews and option rows --}}
<x-form-builder.canvas-templates />

@push('scripts')
    <script>
        // Single source of truth shared from PHP → JS (field caps, labels, groups)
        window.FB_CONFIG = @json(config('form_builder'));
    </script>
    <script src="{{ asset('js/form-builder.js') }}?v={{ filemtime(public_path('js/form-builder.js')) }}"></script>
@endpush
@endsection
