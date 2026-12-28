@props(['disabled' => false])

<input {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge(['class' => 'rounded-[6px] shadow-xs border-[#dce1d5] text-[#163d27] focus:border-[#164b2d] focus:ring focus:ring-[#164b2d]/20']) !!}>
