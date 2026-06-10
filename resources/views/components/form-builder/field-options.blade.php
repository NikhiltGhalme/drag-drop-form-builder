{{-- Field Options panel. Controls are gated with data-cap so the JS can show
     only the controls a given field type supports. Built entirely from the
     reusable <x-ui.*> components — no loose raw inputs. --}}
<div class="space-y-4">
    <div class="flex items-center justify-between">
        <h3 class="text-sm font-semibold text-slate-700">Field Options</h3>
        <span id="fbOptionType"
              class="rounded-full bg-indigo-50 px-2.5 py-0.5 text-xs font-medium text-indigo-600"></span>
    </div>

    {{-- Label — all fields --}}
    <x-ui.input label="Label" id="fbLabel" data-bind="label" placeholder="Field label" />

    {{-- Placeholder — text, number, email, phone, textarea --}}
    <div data-cap="placeholder">
        <x-ui.input label="Placeholder" id="fbPlaceholder" data-bind="placeholder"
                    placeholder="Placeholder text" />
    </div>

    {{-- Default value — text, number, email, hidden --}}
    <div data-cap="default">
        <x-ui.input label="Default value" id="fbDefault" data-bind="defaultValue"
                    placeholder="Default value" />
    </div>

    {{-- Min / Max characters — text, textarea --}}
    <div data-cap="minmax" class="grid grid-cols-2 gap-3">
        <x-ui.input label="Min characters" type="number" min="0" id="fbMin" data-bind="min" placeholder="0" />
        <x-ui.input label="Max characters" type="number" min="0" id="fbMax" data-bind="max" placeholder="∞" />
    </div>

    {{-- Options list — dropdown, radio, checkbox --}}
    <div data-cap="options" class="space-y-2">
        <span class="text-sm font-medium text-slate-700">Options</span>
        <div id="fbOptionsList" class="space-y-2"></div>
        <x-ui.button variant="outline" id="fbAddOption" class="w-full">
            <span class="text-base leading-none">+</span> Add option
        </x-ui.button>
    </div>

    {{-- CSS class — all fields --}}
    <x-ui.input label="CSS class" id="fbCssClass" data-bind="cssClass"
                placeholder="e.g. col-span-2 my-class" />

    {{-- Required — all fields --}}
    <div class="rounded-lg border border-slate-200 bg-slate-50 px-3 py-2.5">
        <x-ui.checkbox label="Required field" id="fbRequired" data-bind="required" />
    </div>

    <hr class="border-slate-200">

    <x-ui.button variant="danger" id="fbRemove" class="w-full">
        <x-ui.icon name="trash" class="h-4 w-4" /> Remove Element
    </x-ui.button>
</div>

{{-- Template for a single editable option row (cloned by JS) --}}
<template id="fb-tpl-option-row">
    <div class="fb-option-row flex items-center gap-2">
        <input type="text"
               class="fb-option-input w-full rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 focus:outline-none">
        <button type="button"
                class="fb-option-remove flex h-8 w-8 shrink-0 items-center justify-center rounded-lg border border-slate-200 text-slate-400 transition hover:border-red-300 hover:bg-red-50 hover:text-red-500"
                title="Remove option">&times;</button>
    </div>
</template>
