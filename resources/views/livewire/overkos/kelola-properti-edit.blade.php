<section class="min-h-[34rem] flex justify-between flex-col">
    @include('components.partials.alert.sukses')
    @include('components.partials.alert.gagal')
    <div class="w-full justify-center py-4 flex mt-5">
        <ul class="flex items-center gap-10 w-fit">
            <li class="flex flex-col items-center relative {{ $page == 1 ? 'text-primary-200' : '' }}">
                <div class="flex items-center justify-center relative">
                    <div class="w-10 h-10 flex items-center justify-center rounded-full border-2 border-primary-200 bg-white font-bold">1</div>
                    <div class="w-10 border border-primary-200 absolute top-1/2 -translate-y-1/2 left-[100%]"></div>
                </div>
              <span class="mt-2 font-medium">Data Kos</span>
            </li>
            <li class="flex flex-col items-center relative {{ $page == 2 ? 'text-primary-200' : '' }}">
                <div class="flex items-center justify-center relative">
                    <div class="w-10 h-10 flex items-center justify-center rounded-full border-2 border-primary-200 bg-white font-bold">2</div>
                    <div class="w-10 border border-primary-200 absolute top-1/2 -translate-y-1/2 left-[100%]"></div>
                    <div class="w-10 border border-primary-200 absolute top-1/2 -translate-y-1/2 right-[100%]"></div>
                </div>
              <span class="mt-2 font-medium">Alamat</span>
            </li>
            <li class="flex flex-col items-center relative {{ $page == 3 ? 'text-primary-200' : '' }}">
                <div class="flex items-center justify-center relative">
                    <div class="w-10 h-10 flex items-center justify-center rounded-full border-2 border-primary-200 bg-white font-bold">3</div>
                    <div class="w-10 border border-primary-200 absolute top-1/2 -translate-y-1/2 left-[100%]"></div>
                    <div class="w-10 border border-primary-200 absolute top-1/2 -translate-y-1/2 right-[100%]"></div>
                </div>
              <span class="mt-2 font-medium">Foto Kamar</span>
            </li>
            <li class="flex flex-col items-center relative {{ $page == 4 ? 'text-primary-200' : '' }}">
                <div class="flex items-center justify-center relative">
                    <div class="w-10 h-10 flex items-center justify-center rounded-full border-2 border-primary-200 bg-white font-bold">4</div>
                    <div class="w-12 border border-primary-200 absolute top-1/2 -translate-y-1/2 left-[100%]"></div>
                    <div class="w-12 border border-primary-200 absolute top-1/2 -translate-y-1/2 right-[100%]"></div>
                </div>
              <span class="mt-2 font-medium">Fasilitas Kos</span>
            </li>
            <li class="flex flex-col items-center relative {{ $page == 5 ? 'text-primary-200' : '' }}">
                <div class="flex items-center justify-center relative">
                    <div class="w-10 h-10 flex items-center justify-center rounded-full border-2 border-primary-200 bg-white font-bold">5</div>
                    <div class="w-10 border border-primary-200 absolute top-1/2 -translate-y-1/2 left-[100%]"></div>
                    <div class="w-12 border border-primary-200 absolute top-1/2 -translate-y-1/2 right-[100%]"></div>
                </div>
              <span class="mt-2 font-medium">Ketersediaan</span>
            </li>
            <li class="flex flex-col items-center relative {{ $page == 6 ? 'text-primary-200' : '' }}">
                <div class="flex items-center justify-center relative">
                    <div class="w-10 h-10 flex items-center justify-center rounded-full border-2 border-primary-200 bg-white font-bold">6</div>
                    <div class="w-10 border border-primary-200 absolute top-1/2 -translate-y-1/2 right-[100%]"></div>
                </div>
              <span class="mt-2 font-medium">Harga</span>
            </li>
        </ul>
    </div>
    <form wire:submit.prevent="update" enctype="multipart/form-data" class="w-full">
        @switch($page)
            @case(1)
                @include('components.partials.kelola-properti.data-kos')
                @break
            @case(2)
                @include('components.partials.kelola-properti.alamat')
                @break
            @case(3)
                @include('components.partials.kelola-properti.foto-kamar')
                @break
            @case(4)
                @include('components.partials.kelola-properti.fasilitas-kos')
                @break
            @case(5)
                @include('components.partials.kelola-properti.ketersediaan')
                @break
            @case(6)
                @include('components.partials.kelola-properti.harga')
                @break
        @endswitch
        <div class="w-full flex justify-between mt-10 select-none">
            @if ($page > 1)
            <a id="prev-btn" wire:click="prevPage()" class="cursor-pointer py-3 px-4 justify-center items-center gap-x-2 text-sm font-medium border-primary-200 text-primary-200 hover:bg-[#f9f9f9] border-2 rounded-lg focus:outline-none focus:bg-primary-300 disabled:opacity-50 disabled:pointer-events-none">Sebelumnya</a>
            @endif
            @if ($page == 6)
            @if (auth()->user()->grup !== 'overkos')
            <button id="submit-btn" type="submit" class="cursor-pointer py-3 px-4 inline-flex justify-center items-center gap-x-2 text-sm font-medium border bg-primary-200 text-white hover:bg-primary-300 rounded-lg focus:outline-none focus:bg-primary-300 disabled:opacity-50 disabled:pointer-events-none">Ubah</button>
            @endif
            @else
            <a id="next-btn" wire:click="nextPage()" class="cursor-pointer py-3 px-4 inline-flex justify-center items-center gap-x-2 text-sm font-medium border bg-primary-200 text-white hover:bg-primary-300 rounded-lg focus:outline-none focus:bg-primary-300 disabled:opacity-50 disabled:pointer-events-none">Selanjutnya</a>
            @endif
        </div>
    </form>
</section>