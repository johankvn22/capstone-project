<div class="p-10">
    @include('components.partials.alert.sukses')
    @include('components.partials.alert.gagal')
    {{-- HERO START --}}
    <div class="w-full flex flex-col gap-4">
        <h1 class="text-6xl font-bold w-[70%] leading-tight">Temukan Kos Nyaman dan Terjangkau di CariKostTelkom</h1>
        <p class="w-[70%] text-2xl">Dapatkan kamar kos dengan fasilitas lengkap, akses mudah, dan harga yang terjangkau. Cari kos ideal Anda di sini!</p>
        <form wire:submit.prevent="redirectSearch()" class="relative w-fit">
            <svg class="w-4 h-4 absolute top-1/2 -translate-y-1/2 left-4" viewBox="0 0 20 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M14.0625 14.5625L17.8125 18.3125" stroke="#B2B2B2" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M9.375 15.8125C12.6542 15.8125 15.3125 13.1542 15.3125 9.875C15.3125 6.59581 12.6542 3.9375 9.375 3.9375C6.09581 3.9375 3.4375 6.59581 3.4375 9.875C3.4375 13.1542 6.09581 15.8125 9.375 15.8125Z" stroke="#B2B2B2" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            <button type="submit" class="w-8 absolute py-1 font-normal top-1/2 -translate-y-1/2 right-2 px-8 inline-flex justify-center items-center gap-x-2 text-sm bg-primary-200 text-white hover:bg-primary-300 rounded-full focus:outline-none focus:bg-primary-300 disabled:opacity-50 disabled:pointer-events-none">Cari</button>
            <input type="text" wire:click="redirectSearch()" class="py-2 w-[29rem] border ps-10 pe-4 block border-gray-200 rounded-full focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:placeholder-neutral-500 dark:focus:ring-neutral-600" placeholder="Cari kost sesuai kebutuhan anda sekarang juga">
        </form>
    </div>
    {{-- HERO END --}}

    {{-- SLIDER START --}}
    <div class="w-full my-8 overflow-hidden flex justify-center items-center gap-10">
        <div wire:ignore.self class="swiper-button-prev static after:content-none bg-white w-10 h-10 rounded-full border border-gray-100 shadow-md">
            <svg style="height: 1rem !important;" viewBox="0 0 10 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M7.604 15.5834L0.58317 8.58341C0.499837 8.50008 0.440948 8.4098 0.406504 8.31258C0.371504 8.21536 0.354004 8.11119 0.354004 8.00008C0.354004 7.88897 0.371504 7.7848 0.406504 7.68758C0.440948 7.59036 0.499837 7.50008 0.58317 7.41675L7.604 0.395915C7.79845 0.20147 8.0415 0.104248 8.33317 0.104248C8.62484 0.104248 8.87484 0.208415 9.08317 0.416748C9.2915 0.625081 9.39567 0.868137 9.39567 1.14591C9.39567 1.42369 9.2915 1.66675 9.08317 1.87508L2.95817 8.00008L9.08317 14.1251C9.27761 14.3195 9.37484 14.559 9.37484 14.8434C9.37484 15.1284 9.27067 15.3751 9.06234 15.5834C8.854 15.7917 8.61095 15.8959 8.33317 15.8959C8.05539 15.8959 7.81234 15.7917 7.604 15.5834Z" fill="#06283D"/>
            </svg>
        </div>
        <div wire:ignore class="swiper-container relative w-[60%] overflow-hidden">
            <div class="swiper-wrapper">
                @forelse ($bangunan_rekoms as $bangunan_rekom)
                <div class="swiper-slide">
                    <a href="{{ route('properti',['id' => Crypt::encrypt($bangunan_rekom->id)]) }}" class="w-96 h-60 rounded-lg relative flex justify-center items-center overflow-hidden">
                        <img src="{{ asset('storage/bangunan_depans/' . $bangunan_rekom->foto->bangunan_depan) }}" alt="" class="max-w-full max-h-full">
                        <div class="p-5 bg-[rgba(0,0,0,0.25)] absolute flex justify-start items-end z-10 top-0 left-0 w-full h-full">
                            <div class="w-full">
                                <div class="flex text-xs items-center gap-2">
                                    <div class=" px-2 py-1 bg-white rounded-md">{{ ucwords($bangunan_rekom->tipe) }}</div>
                                    <p class=" italic text-white">Tersisa {{ $bangunan_rekom->ketersediaan_kamar->jumlah_kamar_tersedia }} kamar</p>
                                </div>
                                <h4 class="w-[50%] font-bold text-white">{{ $bangunan_rekom->nama }}</h4>
                                <p class="text-sm text-white">
                                    @php
                                        $filtered_fasilitas = array_keys(array_filter($bangunan_rekom->fasilitas->toArray(), function ($value, $key) {
                                            return $value == 1 && !str_starts_with($key, 'id');
                                        }, ARRAY_FILTER_USE_BOTH));
                                        $imploded_fasilitas = implode(' - ',array_map(function ($key) {
                                            return ucwords(str_replace('_', ' ', $key)); 
                                        },$filtered_fasilitas));
                                    @endphp
                                    {{ $imploded_fasilitas }}
                                </p>
                            </div>
                        </div>
                    </a>
                </div>
                @empty
                {{-- <p class="text-center font-bold text-xl">Tidak Tersedia Rekomendasi.</p> --}}
                @endforelse
            </div>
        </div>

        <div wire:ignore class="swiper-button-next static after:content-none bg-white w-10 h-10 rounded-full border border-gray-100 shadow-md">
            <svg style="height: 1rem !important;" viewBox="0 0 10 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M2.39575 0.416585L9.41659 7.41659C9.49992 7.49992 9.55881 7.5902 9.59325 7.68742C9.62825 7.78464 9.64575 7.88881 9.64575 7.99992C9.64575 8.11103 9.62825 8.2152 9.59325 8.31242C9.55881 8.40964 9.49992 8.49992 9.41659 8.58325L2.39575 15.6041C2.20131 15.7985 1.95825 15.8958 1.66659 15.8958C1.37492 15.8958 1.12492 15.7916 0.916586 15.5833C0.708253 15.3749 0.604086 15.1319 0.604086 14.8541C0.604086 14.5763 0.708253 14.3333 0.916586 14.1249L7.04159 7.99992L0.916586 1.87492C0.722141 1.68047 0.624919 1.44103 0.624919 1.15659C0.624919 0.871586 0.729086 0.624918 0.937419 0.416585C1.14575 0.208252 1.38881 0.104085 1.66659 0.104085C1.94436 0.104085 2.18742 0.208252 2.39575 0.416585Z" fill="#06283D"/>
                </svg>
        </div>
    </div>
    {{-- SLIDER END --}}

    {{-- CATALOG START --}}
    <div class="w-full">
        <h2 class="font-bold text-4xl mb-8">Kos di Sekitar Kamu!</h2>
        <ul class="w-full grid-cols-3 grid gap-12">
            @foreach ($bangunans as $bangunan)
            <li wire:key="{{ $bangunan->id }}" class="w-full rounded-xl h-full">
                <a href="{{ route('properti', ['id' => Crypt::encrypt($bangunan->id)]) }}" class="h-[28rem] flex flex-col gap-3 cursor-pointer justify-between">
                    <img src="{{ asset('storage/bangunan_depans/' . $bangunan->foto->bangunan_depan) }}" alt="" class="w-full rounded-lg h-[70%]">
                    <div class="flex flex-col gap-1 h-[30%]">
                        <div class="flex text-xs items-center gap-2">
                            <div class=" px-2 py-1 bg-white border-2 border-gray-300 rounded-md">{{ ucwords($bangunan->tipe) }}</div>
                            <p class=" italic text-red-500">Tersisa {{ $bangunan->ketersediaan_kamar->jumlah_kamar_tersedia }} kamar</p>
                        </div>
                        <p class="font-semibold text-xl">{{ $bangunan->nama }}</p>
                        <p class="text">
                            @php
                                $filtered_fasilitas = array_keys(array_filter($bangunan->fasilitas->toArray(), function ($value, $key) {
                                    return $value == 1 && !str_starts_with($key, 'id');
                                }, ARRAY_FILTER_USE_BOTH));
                                $imploded_fasilitas = implode(' - ',array_map(function ($key) {
                                    return ucwords(str_replace('_', ' ', $key)); 
                                },$filtered_fasilitas));
                            @endphp
                            {{ $imploded_fasilitas }}
                        </p>
                        <p class="text font-bold">Rp {{ number_format($bangunan->harga, 0, ',', '.')  }}/bulan</p>
                    </div>
                </a>
            </li>
            @endforeach
        </ul>
        <div class="w-full justify-center flex mt-10">
            @if ($is_limited)
            <button wire:click="paginationToggle()" class="py-2 font-normal px-4 inline-flex justify-center items-center gap-x-2 text-lg border border-primary-200 text-primary-200 hover:bg-gray-200 rounded-lg focus:outline-none focus:bg-gray-200 disabled:opacity-50 disabled:pointer-events-none">
                @if ($is_less)
                    Lihat Semua
                @else
                    Lihat Sedikit
                @endif
            </button>
            @endif
        </div>
    </div>
    {{-- CATALOG END --}}
</div>
@assets
<script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>
@endassets
@script
<script>
    const swiper = new Swiper('.swiper-container', {
        loop: true,
        slidesPerView: 2,
        spaceBetween: 20,
        navigation: {
            nextEl: '.swiper-button-next',
            prevEl: '.swiper-button-prev',
        },
        pagination: {
            el: '.swiper-pagination',
            clickable: true,
        },
    });
</script>
@endscript