{{-- Right-panel "Add Fields" palette. Tiles are generated from the field
     registry (config/form_builder.php) so there is exactly one place to add a
     field type. Grouped for better UX; each group is a 2-column grid. --}}
@php
    $fields = config('form_builder.fields');
    $groups = config('form_builder.groups');
@endphp

<div class="space-y-5">
    @foreach ($groups as $groupKey => $groupLabel)
        <section>
            <h3 class="mb-2 text-xs font-semibold uppercase tracking-wide text-slate-400">
                {{ $groupLabel }}
            </h3>

            <div class="grid grid-cols-2 gap-2" data-palette-group="{{ $groupKey }}">
                @foreach ($fields as $type => $field)
                    @continue($field['group'] !== $groupKey)
                    <div class="fb-tile group flex cursor-grab items-center gap-2 rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-700 shadow-sm transition hover:border-indigo-400 hover:bg-indigo-50 hover:text-indigo-700 active:cursor-grabbing"
                         data-type="{{ $type }}"
                         title="Drag to canvas">
                        <x-ui.icon :name="$field['icon']" class="h-4 w-4 shrink-0 text-slate-400 group-hover:text-indigo-500" />
                        <span class="truncate">{{ $field['label'] }}</span>
                    </div>
                @endforeach
            </div>
        </section>
    @endforeach
</div>
