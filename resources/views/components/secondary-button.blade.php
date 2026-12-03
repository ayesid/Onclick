<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center px-5 py-2.5 bg-white border border-[#3b5d50] rounded-full font-semibold text-xs text-[#3b5d50] uppercase tracking-widest shadow-sm hover:bg-[#3b5d50]/10 focus:outline-none focus:ring-2 focus:ring-[#3b5d50] focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-200']) }}>
    {{ $slot }}
</button>
