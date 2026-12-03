<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center px-5 py-2.5 bg-[#3b5d50] border border-[#3b5d50] rounded-full font-semibold text-xs text-white uppercase tracking-widest hover:bg-[#314d43] focus:bg-[#314d43] active:bg-[#284037] focus:outline-none focus:ring-2 focus:ring-[#3b5d50] focus:ring-offset-2 transition ease-in-out duration-200']) }}>
    {{ $slot }}
</button>
