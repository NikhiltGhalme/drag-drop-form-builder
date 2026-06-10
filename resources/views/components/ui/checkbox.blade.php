@props(['label' => null])

<label class="inline-flex items-center gap-2 cursor-pointer select-none {{ $attributes->get('class') }}">
    <input type="checkbox"
        {{ $attributes->except('class')->merge([
            'class' => 'h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-300',
        ]) }}>
    @if ($label)
        <span class="text-sm font-medium text-slate-700">{{ $label }}</span>
    @endif
</label>
