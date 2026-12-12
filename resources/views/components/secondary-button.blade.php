<button {{ $attributes->merge([
    'type' => 'button',
    'class' => 'inline-flex items-center gap-2 px-4 py-2 text-sm font-semibold text-indigo-700 bg-indigo-50 border border-indigo-100 rounded-lg shadow-sm hover:bg-white hover:border-indigo-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-200 disabled:opacity-50 transition ease-in-out duration-150'
]) }}>
    {{ $slot }}
</button>
