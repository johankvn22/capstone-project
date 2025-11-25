<div class="">
    <nav class="py-5 px-8 flex justify-between items-center">
        <a href="/">
            <img src="{{ asset('images/logo.png') }}" alt="" class="h-8">
        </a>
        <div class="relative w-fit">
            <svg class="w-4 h-4 absolute top-1/2 -translate-y-1/2 left-4" viewBox="0 0 20 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M14.0625 14.5625L17.8125 18.3125" stroke="#B2B2B2" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M9.375 15.8125C12.6542 15.8125 15.3125 13.1542 15.3125 9.875C15.3125 6.59581 12.6542 3.9375 9.375 3.9375C6.09581 3.9375 3.4375 6.59581 3.4375 9.875C3.4375 13.1542 6.09581 15.8125 9.375 15.8125Z" stroke="#B2B2B2" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            <input type="text" wire:model.live="keyword" class="py-2 w-96 border ps-10 pe-4 block border-gray-200 rounded-full focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:placeholder-neutral-500 dark:focus:ring-neutral-600" placeholder="Cari kost anda">
        </div>
        <div class="flex gap-5 items-center">
            <ul class="flex gap-5">
                <li>
                    <a wire:navigate href="/" class="font-semibold hover:text-primary-200 text-primary-300">Home</a>
                </li>
                <li>
                    <a wire:navigate href="#" class="font-semibold hover:text-primary-200">FAQ</a>
                </li>
                <li>
                    <a wire:navigate href="#" class="font-semibold hover:text-primary-200 whitespace-nowrap">Syarat dan Ketentuan</a>
                </li>
            </ul>
            <a wire:navigate href="{{ route('login') }}" class="w-full py-2 px-8 inline-flex justify-center items-center gap-x-2 text-sm font-medium border border-transparent bg-primary-200 text-white hover:bg-primary-300 rounded-full focus:outline-none focus:bg-primary-300 disabled:opacity-50 disabled:pointer-events-none">Masuk</a>
        </div>
    </nav>
    <div class="p-10 flex justify-center flex-col items-center gap-7">
        <div class="w-full grid grid-cols-5 gap-7">
            <div class="gap-5 flex flex-col">
                <div class="flex gap-1 items-center">
                    <svg class="w-7 h-7" viewBox="0 0 29 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M2.83333 1.375H26.1667C26.5534 1.375 26.9244 1.52865 27.1979 1.80214C27.4714 2.07563 27.625 2.44656 27.625 2.83333V5.14625C27.6249 5.53299 27.4712 5.90387 27.1977 6.17729L17.844 15.531C17.5704 15.8045 17.4167 16.1753 17.4167 16.5621V25.7569C17.4167 25.9786 17.3661 26.1973 17.2689 26.3965C17.1716 26.5957 17.0303 26.7702 16.8555 26.9065C16.6808 27.0429 16.4772 27.1377 16.2603 27.1836C16.0435 27.2295 15.819 27.2253 15.604 27.1715L12.6873 26.4423C12.3719 26.3633 12.092 26.1812 11.892 25.9249C11.692 25.6686 11.5833 25.3528 11.5833 25.0277V16.5621C11.5833 16.1753 11.4296 15.8045 11.156 15.531L1.80229 6.17729C1.52878 5.90387 1.37508 5.53299 1.375 5.14625V2.83333C1.375 2.44656 1.52865 2.07563 1.80214 1.80214C2.07563 1.52865 2.44656 1.375 2.83333 1.375Z" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    <p class="font-bold text-xl">Filter</p>
                </div>
                <ul class="flex flex-col gap-2">
                    <li class="font-bold">Tipe Kos</li>
                    <li class="flex">
                        <input wire:model.live="tipe" value="putra" id="kos_putra" type="checkbox" class="shrink-0 mt-0.5 border-gray-200 rounded text-blue-600 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-800 dark:border-neutral-700 dark:checked:bg-blue-500 dark:checked:border-blue-500 dark:focus:ring-offset-gray-800">
                        <label for="kos_putra" class="text-sm text-gray-500 ms-3 dark:text-neutral-400 font-semibold">Kos Putra</label>
                    </li>
                    <li class="flex">
                        <input wire:model.live="tipe" value="putri" id="kos_putri" type="checkbox" class="shrink-0 mt-0.5 border-gray-200 rounded text-blue-600 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-800 dark:border-neutral-700 dark:checked:bg-blue-500 dark:checked:border-blue-500 dark:focus:ring-offset-gray-800">
                        <label for="kos_putri" class="text-sm text-gray-500 ms-3 dark:text-neutral-400 font-semibold">Kos Putri</label>
                    </li>
                    <li class="flex">
                        <input wire:model.live="tipe" value="campur" id="kos_campur" type="checkbox" class="shrink-0 mt-0.5 border-gray-200 rounded text-blue-600 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-800 dark:border-neutral-700 dark:checked:bg-blue-500 dark:checked:border-blue-500 dark:focus:ring-offset-gray-800">
                        <label for="kos_campur" class="text-sm text-gray-500 ms-3 dark:text-neutral-400 font-semibold">Kos Campur</label>
                    </li>
                </ul>
                <hr class="border bg-primary-300">
                <ul class="flex flex-col gap-2">
                        <li class="font-bold">Fasilitas Kamar</li>
                        <li class="flex">
                            <input wire:model.live="fasilitas" value="wifi" id="wifi" type="checkbox" class="shrink-0 mt-0.5 border-gray-200 rounded text-blue-600 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-800 dark:border-neutral-700 dark:checked:bg-blue-500 dark:checked:border-blue-500 dark:focus:ring-offset-gray-800">
                            <label for="wifi" class="text-sm text-gray-500 ms-3 dark:text-neutral-400 font-semibold">Wifi</label>
                        </li>
                        <li class="flex">
                            <input wire:model.live="fasilitas" value="ac" id="ac" type="checkbox" class="shrink-0 mt-0.5 border-gray-200 rounded text-blue-600 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-800 dark:border-neutral-700 dark:checked:bg-blue-500 dark:checked:border-blue-500 dark:focus:ring-offset-gray-800">
                            <label for="ac" class="text-sm text-gray-500 ms-3 dark:text-neutral-400 font-semibold">AC</label>
                        </li>
                        <li class="flex">
                            <input wire:model.live="fasilitas" value="kasur" id="kasur" type="checkbox" class="shrink-0 mt-0.5 border-gray-200 rounded text-blue-600 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-800 dark:border-neutral-700 dark:checked:bg-blue-500 dark:checked:border-blue-500 dark:focus:ring-offset-gray-800">
                            <label for="kasur" class="text-sm text-gray-500 ms-3 dark:text-neutral-400 font-semibold">Kasur</label>
                        </li>
                        <li class="flex">
                            <input wire:model.live="fasilitas" value="lemari_baju" id="lemari_baju" type="checkbox" class="shrink-0 mt-0.5 border-gray-200 rounded text-blue-600 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-800 dark:border-neutral-700 dark:checked:bg-blue-500 dark:checked:border-blue-500 dark:focus:ring-offset-gray-800">
                            <label for="lemari_baju" class="text-sm text-gray-500 ms-3 dark:text-neutral-400 font-semibold">Lemari Baju</label>
                        </li>
                        <li class="flex">
                            <input wire:model.live="fasilitas" value="meja" id="meja" type="checkbox" class="shrink-0 mt-0.5 border-gray-200 rounded text-blue-600 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-800 dark:border-neutral-700 dark:checked:bg-blue-500 dark:checked:border-blue-500 dark:focus:ring-offset-gray-800">
                            <label for="meja" class="text-sm text-gray-500 ms-3 dark:text-neutral-400 font-semibold">Meja</label>
                        </li>
                        <li class="flex">
                            <input wire:model.live="fasilitas" value="kursi" id="kursi" type="checkbox" class="shrink-0 mt-0.5 border-gray-200 rounded text-blue-600 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-800 dark:border-neutral-700 dark:checked:bg-blue-500 dark:checked:border-blue-500 dark:focus:ring-offset-gray-800">
                            <label for="kursi" class="text-sm text-gray-500 ms-3 dark:text-neutral-400 font-semibold">Kursi</label>
                        </li>
                    </ul>
                </ul>
                <hr class="border bg-primary-300">
                <ul class="flex flex-col gap-2">
                    <li class="font-bold">Fasilitas Umum</li>
                    <li class="flex">
                        <input wire:model.live="fasilitas" value="penjaga_kos" id="penjaga_kos" type="checkbox" class="shrink-0 mt-0.5 border-gray-200 rounded text-blue-600 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-800 dark:border-neutral-700 dark:checked:bg-blue-500 dark:checked:border-blue-500 dark:focus:ring-offset-gray-800">
                        <label for="penjaga_kos" class="text-sm text-gray-500 ms-3 dark:text-neutral-400 font-semibold">Penjaga Kos</label>
                    </li>
                    <li class="flex">
                        <input wire:model.live="fasilitas" value="ruang_tamu" id="ruang_tamu" type="checkbox" class="shrink-0 mt-0.5 border-gray-200 rounded text-blue-600 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-800 dark:border-neutral-700 dark:checked:bg-blue-500 dark:checked:border-blue-500 dark:focus:ring-offset-gray-800">
                        <label for="ruang_tamu" class="text-sm text-gray-500 ms-3 dark:text-neutral-400 font-semibold">Ruang Tamu</label>
                    </li>
                    <li class="flex">
                        <input wire:model.live="fasilitas" value="dapur" id="dapur" type="checkbox" class="shrink-0 mt-0.5 border-gray-200 rounded text-blue-600 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-800 dark:border-neutral-700 dark:checked:bg-blue-500 dark:checked:border-blue-500 dark:focus:ring-offset-gray-800">
                        <label for="dapur" class="text-sm text-gray-500 ms-3 dark:text-neutral-400 font-semibold">Dapur</label>
                    </li>
                    <li class="flex">
                        <input wire:model.live="fasilitas" value="kulkas" id="kulkas" type="checkbox" class="shrink-0 mt-0.5 border-gray-200 rounded text-blue-600 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-800 dark:border-neutral-700 dark:checked:bg-blue-500 dark:checked:border-blue-500 dark:focus:ring-offset-gray-800">
                        <label for="kulkas" class="text-sm text-gray-500 ms-3 dark:text-neutral-400 font-semibold">Kulkas</label>
                    </li>
                    <li class="flex">
                        <input wire:model.live="fasilitas" value="dispenser" id="dispenser" type="checkbox" class="shrink-0 mt-0.5 border-gray-200 rounded text-blue-600 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-800 dark:border-neutral-700 dark:checked:bg-blue-500 dark:checked:border-blue-500 dark:focus:ring-offset-gray-800">
                        <label for="dispenser" class="text-sm text-gray-500 ms-3 dark:text-neutral-400 font-semibold">Dispenser</label>
                    </li>
                    <li class="flex">
                        <input wire:model.live="fasilitas" value="cctv" id="cctv" type="checkbox" class="shrink-0 mt-0.5 border-gray-200 rounded text-blue-600 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-800 dark:border-neutral-700 dark:checked:bg-blue-500 dark:checked:border-blue-500 dark:focus:ring-offset-gray-800">
                        <label for="cctv" class="text-sm text-gray-500 ms-3 dark:text-neutral-400 font-semibold">CCTV</label>
                    </li>
                    <li class="flex">
                        <input wire:model.live="fasilitas" value="jemuran" id="jemuran" type="checkbox" class="shrink-0 mt-0.5 border-gray-200 rounded text-blue-600 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-800 dark:border-neutral-700 dark:checked:bg-blue-500 dark:checked:border-blue-500 dark:focus:ring-offset-gray-800">
                        <label for="jemuran" class="text-sm text-gray-500 ms-3 dark:text-neutral-400 font-semibold">Jemuran</label>
                    </li>
                    <li class="flex">
                        <input wire:model.live="fasilitas" value="balkon" id="balkon" type="checkbox" class="shrink-0 mt-0.5 border-gray-200 rounded text-blue-600 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-800 dark:border-neutral-700 dark:checked:bg-blue-500 dark:checked:border-blue-500 dark:focus:ring-offset-gray-800">
                        <label for="balkon" class="text-sm text-gray-500 ms-3 dark:text-neutral-400 font-semibold">Balkon</label>
                    </li>
                </ul>
                <hr class="border bg-primary-300">
                <ul class="flex flex-col gap-2">
                    <li class="font-bold">Jenis</li>
                    <li class="flex">
                        <input wire:model.live="jenis" value="kos" id="kos" type="checkbox" class="shrink-0 mt-0.5 border-gray-200 rounded text-blue-600 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-800 dark:border-neutral-700 dark:checked:bg-blue-500 dark:checked:border-blue-500 dark:focus:ring-offset-gray-800">
                        <label for="kos" class="text-sm text-gray-500 ms-3 dark:text-neutral-400 font-semibold">Kos</label>
                    </li>
                    <li class="flex">
                        <input wire:model.live="jenis" value="apartemen" id="apartemen" type="checkbox" class="shrink-0 mt-0.5 border-gray-200 rounded text-blue-600 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-800 dark:border-neutral-700 dark:checked:bg-blue-500 dark:checked:border-blue-500 dark:focus:ring-offset-gray-800">
                        <label for="apartemen" class="text-sm text-gray-500 ms-3 dark:text-neutral-400 font-semibold">Apartemen</label>
                    </li>
                    <li class="flex">
                        <input wire:model.live="jenis" value="kontrakan" id="kontrakan" type="checkbox" class="shrink-0 mt-0.5 border-gray-200 rounded text-blue-600 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-800 dark:border-neutral-700 dark:checked:bg-blue-500 dark:checked:border-blue-500 dark:focus:ring-offset-gray-800">
                        <label for="kontrakan" class="text-sm text-gray-500 ms-3 dark:text-neutral-400 font-semibold">Kontrakan</label>
                    </li>
                </ul>
                <hr class="border bg-primary-300">
                <div class="flex flex-col gap-3">
                    <p class="font-bold">Batas Harga</p>
                    <div class="flex gap-5 items-center">
                        <div class="flex gap-1 items-center">
                            <input min="0" type="number" id="minimum_harga" wire:model="minimum_harga" class="py-1 border px-4 block w-full border-gray-200 rounded-lg text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:placeholder-neutral-500 dark:focus:ring-neutral-600" placeholder="Rp MIN">
                        </div>
                        <span>-</span>
                        <div class="flex gap-1 items-center">
                            <input min="0" type="number" wire:model="maksimum_harga" class="py-1 border px-4 block w-full border-gray-200 rounded-lg text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:placeholder-neutral-500 dark:focus:ring-neutral-600" placeholder="Rp MAX">
                        </div>
                        
                    </div>
                    <button wire:click="priceFilter()" type="submit" class="w-full py-2 px-3 inline-flex justify-center items-center gap-x-2 text-sm font-medium border border-transparent bg-primary-200 text-white hover:bg-primary-300 rounded-md focus:outline-none focus:bg-primary-300 disabled:opacity-50 disabled:pointer-events-none">Terapkan</button>
                </div>
            </div>
            <div class="col-span-4 flex flex-col gap-5">
                @forelse ($bangunans as $bangunan)
                    <a wire:navigate href="{{ route('properti', ['id' => Crypt::encrypt($bangunan->id)]) }}" class="border-2 bg-white border-primary-200 p-5 rounded-xl flex gap-5 items-center justify-start">
                        <div class="overflow-hidden rounded-lg w-72 h-40">
                            <img src="storage/bangunan_depans/{{ $bangunan->foto->bangunan_depan }}" alt="">
                        </div>
                        <div class="">
                            <div class="flex text-xs items-center gap-2">
                                <div class=" px-2 py-1 bg-white border-2 border-gray-300 rounded-md">{{ ucwords($bangunan->tipe) }}</div>
                                <p class=" italic text-red-500">Tersisa {{ $bangunan->ketersediaan_kamar->jumlah_kamar_tersedia }} kamar</p>
                            </div>
                            <p class="text-xl font-semibold">{{ $bangunan->nama }}</p>
                            <p class="text-sm">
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
                            <p class="font-bold">Rp {{ number_format($bangunan->harga, 0, ',', '.')  }}/bulan</p>
                        </div>
                    </a>
                @empty
                <div class="w-full flex justify-center items-center py-40">
                    <span class="font-bold text-gray-700">
                        Data tidak tersedia.
                    </span>
                </div>
                @endforelse
            </div>
        </div>
        @if ($total_records > $per_page)
        <nav class="flex items-center gap-x-1" aria-label="Pagination">
            @if ($page > 1)
            <button wire:click="prevPage()" type="button" class="min-h-[38px] min-w-[38px] py-2 px-2.5 inline-flex justify-center items-center gap-x-1.5 text-sm rounded-lg text-gray-800 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 disabled:opacity-50 disabled:pointer-events-none dark:text-white dark:hover:bg-white/10 dark:focus:bg-white/10" aria-label="Previous">
            <svg aria-hidden="true" class="hidden shrink-0 size-3.5" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="m15 18-6-6 6-6"></path>
            </svg>
            <span>Previous</span>
            </button>
            @endif
            <div class="flex items-center gap-x-1">
                @for ($i = 0; $i < $total_page; $i++)
                <button type="button" wire:click="goto({{ $i + 1 }})" class="min-h-[38px] min-w-[38px] flex justify-center items-center text-gray-800 hover:bg-gray-100 py-2 px-3 text-sm rounded-lg focus:outline-none focus:bg-gray-100 disabled:opacity-50 disabled:pointer-events-none dark:text-white dark:hover:bg-white/10 dark:focus:bg-white/10" aria-current="page">{{ $i + 1 }}</button>
                @endfor
            </div>
            @if ($page < $total_page)
            <button wire:click="nextPage()" type="button" class="min-h-[38px] min-w-[38px] py-2 px-2.5 inline-flex justify-center items-center gap-x-1.5 text-sm rounded-lg text-gray-800 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 disabled:opacity-50 disabled:pointer-events-none dark:text-white dark:hover:bg-white/10 dark:focus:bg-white/10" aria-label="Next">
            <span>Next</span>
            <svg aria-hidden="true" class="hidden shrink-0 size-3.5" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="m9 18 6-6-6-6"></path>
            </svg>
            </button>
            @endif
      </nav>
        @endif
    </div>
</div>
