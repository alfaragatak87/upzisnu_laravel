@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full rounded-md border border-indigo-200 bg-indigo-50 px-3 py-2 text-start text-base font-semibold text-indigo-700 transition duration-150 ease-in-out'
            : 'block w-full rounded-md border border-transparent px-3 py-2 text-start text-base font-medium text-slate-600 hover:border-slate-200 hover:bg-slate-50 hover:text-slate-900 transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
