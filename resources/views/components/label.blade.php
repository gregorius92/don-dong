@props(['value'])

<label {{ $attributes->merge(['class' => 'block font-bold text-xs uppercase tracking-wider text-[#163d27]']) }}>
    {{ $value ?? $slot }}
</label>
