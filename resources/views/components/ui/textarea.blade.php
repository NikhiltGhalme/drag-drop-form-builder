@props(['label' => null, 'rows' => 3])

<label @class(['block', 'space-y-1' => $label]) {{ $attributes->only('class') }}>
    @if ($label)
        <span class="text-sm font-medium text-slate-700">{{ $label }}</span>
    @endif

    <textarea rows="{{ $rows }}"
        {{ $attributes->except('class')->merge([
            'class' => 'w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 shadow-sm transition placeholder:text-slate-400 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 focus:outline-none disabled:bg-slate-50 disabled:text-slate-400',
        ]) }}>{{ $slot }}</textarea>
</label>
