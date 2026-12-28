<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center min-h-[42px] px-5 py-2.5 bg-[#164b2d] border border-[#164b2d] rounded-[5px] font-bold text-xs text-white uppercase tracking-wider hover:bg-[#276541] hover:border-[#276541] active:bg-[#163d27] focus:outline-none focus:ring-2 focus:ring-[#cf771b] focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
