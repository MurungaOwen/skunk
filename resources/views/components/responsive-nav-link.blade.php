@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full ps-3 pe-4 py-2 text-start text-base font-semibold rounded-lg bg-indigo-50 text-indigo-700 border border-indigo-100 shadow-sm'
            : 'block w-full ps-3 pe-4 py-2 text-start text-base font-semibold rounded-lg text-slate-600 hover:text-indigo-700 hover:bg-indigo-50 transition';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
