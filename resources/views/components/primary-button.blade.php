<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center px-4 py-2 bg-sumi border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-shu focus:bg-shu active:bg-shu-dark focus:outline-none focus:ring-2 focus:ring-shu focus:ring-offset-2 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
