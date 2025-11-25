<div id="tambah-properti-5">
    <h3 class="font-semibold text-xl">Informasi ketersediaan kamar kos</h3>
    <div class="flex flex-col gap-3 mt-5">
        <div class="max-w-sm">
            <label for="jumlah_total_kamar" class="block text-sm font-medium mb-2 dark:text-white">Total Jumlah Kamar</label>
            @if (auth()->user()->grup == 'overkos')
            <input min="0" readonly type="number" wire:model="jumlah_total_kamar" id="jumlah_total_kamar" class="py-3 border px-4 block w-full border-gray-200 rounded-lg text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:placeholder-neutral-500 dark:focus:ring-neutral-600" placeholder="Masukkan jumlah kamar">
            @else
            <input min="0" type="number" wire:model="jumlah_total_kamar" id="jumlah_total_kamar" class="py-3 border px-4 block w-full border-gray-200 rounded-lg text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:placeholder-neutral-500 dark:focus:ring-neutral-600" placeholder="Masukkan jumlah kamar">
            @endif
        </div>
        <div class="max-w-sm">
            <label for="jumlah_kamar_tersedia" class="block text-sm font-medium mb-2 dark:text-white">Jumlah Kamar Tersedia</label>
            @if (auth()->user()->grup == 'overkos')
            <input min="0" readonly type="number" wire:model="jumlah_kamar_tersedia" id="jumlah_kamar_tersedia" class="py-3 border px-4 block w-full border-gray-200 rounded-lg text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:placeholder-neutral-500 dark:focus:ring-neutral-600" placeholder="Masukkan jumlah kamar tersedia">
            @else
            <input min="0" type="number" wire:model="jumlah_kamar_tersedia" id="jumlah_kamar_tersedia" class="py-3 border px-4 block w-full border-gray-200 rounded-lg text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:placeholder-neutral-500 dark:focus:ring-neutral-600" placeholder="Masukkan jumlah kamar tersedia">
            @endif
        </div>
        <div class="max-w-sm">
            <label for="panjang" class="block text-sm font-medium mb-2 dark:text-white">Ukuran Kamar</label>
            <div class="flex gap-5 items-center">
                <div class="flex gap-1 items-center">
                    <input min="0" type="number" id="panjang" wire:model="panjang" class="py-1 border px-4 block w-full border-gray-200 rounded-lg text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:placeholder-neutral-500 dark:focus:ring-neutral-600" placeholder="Panjang">
                    <span>M</span>
                </div>
                <span>X</span>
                <div class="flex gap-1 items-center">
                    <input min="0" type="number" wire:model="lebar" class="py-1 border px-4 block w-full border-gray-200 rounded-lg text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:placeholder-neutral-500 dark:focus:ring-neutral-600" placeholder="Lebar">
                    <span>M</span>
                </div>
            </div>
        </div>
    </div>
</div>