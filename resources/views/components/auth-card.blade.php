<div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-[#fcfcfa] px-4">
    <div class="mb-2">
        <a href="{{ route('home') }}" class="inline-flex items-center">
            <img src="{{ asset('dondong/assets/logo_hero_dong.svg') }}" alt="Don Dong" class="h-14 w-auto object-contain">
        </a>
    </div>

    <div class="w-full sm:max-w-md mt-4 px-6 py-6 bg-white border border-[#dce1d5] shadow-[0_14px_35px_rgba(22,61,39,0.07)] overflow-hidden rounded-xl">
        {{ $slot }}
    </div>
</div>
