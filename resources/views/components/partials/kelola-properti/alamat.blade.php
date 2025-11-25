<div id="tambah-properti-2">
    <h3 class="font-semibold text-xl">Ayo lengkapi informasi kos kamu!</h3>
    <div class="flex flex-col gap-3 mt-5">
        <div class="max-w-sm">
            <label class="block text-sm font-medium mb-2 dark:text-white">Link Google Maps Lokasi Kos</label>
            <input @if (auth()->user()->grup == 'overkos')
                readonly
            @endif type="text" wire:model="lokasi" class="py-3 border px-4 block w-full border-gray-200 rounded-lg text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:placeholder-neutral-500 dark:focus:ring-neutral-600" placeholder="Masukkan URL dari Google Maps">
        </div>
        <div class="max-w-sm space-y-3">
            <label for="input-label" class="block text-sm font-medium mb-2 dark:text-white">Deskripsi</label>
            <textarea @if (auth()->user()->grup == 'overkos')
                readonly
            @endif wire:model="deskripsi_alamat" class="py-3 px-4 block w-full border-gray-200 rounded-lg border text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:placeholder-neutral-500 dark:focus:ring-neutral-600" rows="3" placeholder="Masukkan deskripsi alamat"></textarea>
        </div>
    </div>
</div>