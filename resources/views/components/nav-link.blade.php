@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex items-center gap-2 px-3 py-2 text-sm font-semibold rounded-lg bg-indigo-50 text-indigo-700 border border-indigo-100 shadow-sm'
            : 'inline-flex items-center gap-2 px-3 py-2 text-sm font-semibold text-slate-600 rounded-lg border border-transparent hover:text-indigo-700 hover:bg-indigo-50 transition';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
