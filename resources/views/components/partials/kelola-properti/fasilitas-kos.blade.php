<div id="tambah-properti-4">
    <h3 class="font-semibold text-xl">Daftar fasilitas yang tersedia di kos kamu</h3>
    <div class="flex mt-5 gap-12">
        <div class="flex flex-col gap-2 text-sm">
            <label for="input-label" class="block text-sm font-medium dark:text-white">Fasilitas Umum</label>
            <ul class="flex flex-col gap-2">
                <li class="flex">
                    <input @if (auth()->user()->grup == 'overkos')
                disabled
            @endif wire:model="penjaga_kos" id="penjaga_kos" type="checkbox" class="shrink-0 mt-0.5 border-gray-200 rounded text-blue-600 focus:ring-blue-500 disabled:pointer-events-none dark:bg-neutral-800 dark:border-neutral-700 dark:checked:bg-blue-500 dark:checked:border-blue-500 dark:focus:ring-offset-gray-800">
                    <label for="penjaga_kos" class="text-sm text-gray-500 ms-3 dark:text-neutral-400 font-semibold">Penjaga Kos</label>
                </li>
                <li class="flex">
                    <input @if (auth()->user()->grup == 'overkos')
                disabled
            @endif wire:model="ruang_tamu" id="ruang_tamu" type="checkbox" class="shrink-0 mt-0.5 border-gray-200 rounded text-blue-600 focus:ring-blue-500 disabled:pointer-events-none dark:bg-neutral-800 dark:border-neutral-700 dark:checked:bg-blue-500 dark:checked:border-blue-500 dark:focus:ring-offset-gray-800">
                    <label for="ruang_tamu" class="text-sm text-gray-500 ms-3 dark:text-neutral-400 font-semibold">Ruang Tamu</label>
                </li>
                <li class="flex">
                    <input @if (auth()->user()->grup == 'overkos')
                disabled
            @endif wire:model="dapur" id="dapur" type="checkbox" class="shrink-0 mt-0.5 border-gray-200 rounded text-blue-600 focus:ring-blue-500 disabled:pointer-events-none dark:bg-neutral-800 dark:border-neutral-700 dark:checked:bg-blue-500 dark:checked:border-blue-500 dark:focus:ring-offset-gray-800">
                    <label for="dapur" class="text-sm text-gray-500 ms-3 dark:text-neutral-400 font-semibold">Dapur</label>
                </li>
                <li class="flex">
                    <input @if (auth()->user()->grup == 'overkos')
                disabled
            @endif wire:model="kulkas" id="kulkas" type="checkbox" class="shrink-0 mt-0.5 border-gray-200 rounded text-blue-600 focus:ring-blue-500 disabled:pointer-events-none dark:bg-neutral-800 dark:border-neutral-700 dark:checked:bg-blue-500 dark:checked:border-blue-500 dark:focus:ring-offset-gray-800">
                    <label for="kulkas" class="text-sm text-gray-500 ms-3 dark:text-neutral-400 font-semibold">Kulkas</label>
                </li>
                <li class="flex">
                    <input @if (auth()->user()->grup == 'overkos')
                disabled
            @endif wire:model="dispenser" id="dispenser" type="checkbox" class="shrink-0 mt-0.5 border-gray-200 rounded text-blue-600 focus:ring-blue-500 disabled:pointer-events-none dark:bg-neutral-800 dark:border-neutral-700 dark:checked:bg-blue-500 dark:checked:border-blue-500 dark:focus:ring-offset-gray-800">
                    <label for="dispenser" class="text-sm text-gray-500 ms-3 dark:text-neutral-400 font-semibold">Dispenser</label>
                </li>
                <li class="flex">
                    <input @if (auth()->user()->grup == 'overkos')
                disabled
            @endif wire:model="cctv" id="cctv" type="checkbox" class="shrink-0 mt-0.5 border-gray-200 rounded text-blue-600 focus:ring-blue-500 disabled:pointer-events-none dark:bg-neutral-800 dark:border-neutral-700 dark:checked:bg-blue-500 dark:checked:border-blue-500 dark:focus:ring-offset-gray-800">
                    <label for="cctv" class="text-sm text-gray-500 ms-3 dark:text-neutral-400 font-semibold">CCTV</label>
                </li>
                <li class="flex">
                    <input @if (auth()->user()->grup == 'overkos')
                disabled
            @endif wire:model="jemuran" id="jemuran" type="checkbox" class="shrink-0 mt-0.5 border-gray-200 rounded text-blue-600 focus:ring-blue-500 disabled:pointer-events-none dark:bg-neutral-800 dark:border-neutral-700 dark:checked:bg-blue-500 dark:checked:border-blue-500 dark:focus:ring-offset-gray-800">
                    <label for="jemuran" class="text-sm text-gray-500 ms-3 dark:text-neutral-400 font-semibold">Jemuran</label>
                </li>
                <li class="flex">
                    <input @if (auth()->user()->grup == 'overkos')
                disabled
            @endif wire:model="balkon" id="balkon" type="checkbox" class="shrink-0 mt-0.5 border-gray-200 rounded text-blue-600 focus:ring-blue-500 disabled:pointer-events-none dark:bg-neutral-800 dark:border-neutral-700 dark:checked:bg-blue-500 dark:checked:border-blue-500 dark:focus:ring-offset-gray-800">
                    <label for="balkon" class="text-sm text-gray-500 ms-3 dark:text-neutral-400 font-semibold">Balkon</label>
                </li>
            </ul>
        </div>
        <div class="flex flex-col gap-2 text-sm">
            <label for="input-label" class="block text-sm font-medium dark:text-white">Fasilitas Kamar</label>
            <ul class="flex flex-col gap-2">
                <li class="flex">
                    <input @if (auth()->user()->grup == 'overkos')
                disabled
            @endif wire:model="wifi" id="wifi" type="checkbox" class="shrink-0 mt-0.5 border-gray-200 rounded text-blue-600 focus:ring-blue-500 disabled:pointer-events-none dark:bg-neutral-800 dark:border-neutral-700 dark:checked:bg-blue-500 dark:checked:border-blue-500 dark:focus:ring-offset-gray-800">
                    <label for="wifi" class="text-sm text-gray-500 ms-3 dark:text-neutral-400 font-semibold">Wifi</label>
                </li>
                <li class="flex">
                    <input @if (auth()->user()->grup == 'overkos')
                disabled
            @endif wire:model="ac" id="ac" type="checkbox" class="shrink-0 mt-0.5 border-gray-200 rounded text-blue-600 focus:ring-blue-500 disabled:pointer-events-none dark:bg-neutral-800 dark:border-neutral-700 dark:checked:bg-blue-500 dark:checked:border-blue-500 dark:focus:ring-offset-gray-800">
                    <label for="ac" class="text-sm text-gray-500 ms-3 dark:text-neutral-400 font-semibold">AC</label>
                </li>
                <li class="flex">
                    <input @if (auth()->user()->grup == 'overkos')
                disabled
            @endif wire:model="kasur" id="kasur" type="checkbox" class="shrink-0 mt-0.5 border-gray-200 rounded text-blue-600 focus:ring-blue-500 disabled:pointer-events-none dark:bg-neutral-800 dark:border-neutral-700 dark:checked:bg-blue-500 dark:checked:border-blue-500 dark:focus:ring-offset-gray-800">
                    <label for="kasur" class="text-sm text-gray-500 ms-3 dark:text-neutral-400 font-semibold">Kasur</label>
                </li>
                <li class="flex">
                    <input @if (auth()->user()->grup == 'overkos')
                disabled
            @endif wire:model="lemari_baju" id="lemari_baju" type="checkbox" class="shrink-0 mt-0.5 border-gray-200 rounded text-blue-600 focus:ring-blue-500 disabled:pointer-events-none dark:bg-neutral-800 dark:border-neutral-700 dark:checked:bg-blue-500 dark:checked:border-blue-500 dark:focus:ring-offset-gray-800">
                    <label for="lemari_baju" class="text-sm text-gray-500 ms-3 dark:text-neutral-400 font-semibold">Lemari Baju</label>
                </li>
                <li class="flex">
                    <input @if (auth()->user()->grup == 'overkos')
                disabled
            @endif wire:model="meja" id="meja" type="checkbox" class="shrink-0 mt-0.5 border-gray-200 rounded text-blue-600 focus:ring-blue-500 disabled:pointer-events-none dark:bg-neutral-800 dark:border-neutral-700 dark:checked:bg-blue-500 dark:checked:border-blue-500 dark:focus:ring-offset-gray-800">
                    <label for="meja" class="text-sm text-gray-500 ms-3 dark:text-neutral-400 font-semibold">Meja</label>
                </li>
                <li class="flex">
                    <input @if (auth()->user()->grup == 'overkos')
                disabled
            @endif wire:model="kursi" id="kursi" type="checkbox" class="shrink-0 mt-0.5 border-gray-200 rounded text-blue-600 focus:ring-blue-500 disabled:pointer-events-none dark:bg-neutral-800 dark:border-neutral-700 dark:checked:bg-blue-500 dark:checked:border-blue-500 dark:focus:ring-offset-gray-800">
                    <label for="kursi" class="text-sm text-gray-500 ms-3 dark:text-neutral-400 font-semibold">Kursi</label>
                </li>
            </ul>
        </div>
    </div>
</div>