<div id="tambah-properti-6">
    <h3 class="font-semibold text-xl">Cantumkan harga sewa per kamar</h3>
    <div class="flex flex-col gap-3 mt-5">
        <div class="max-w-sm">
            <label for="harga" class="block text-sm font-medium mb-2 dark:text-white">Harga Per Bulan</label>
            <input @if (auth()->user()->grup == 'overkos')
                readonly
            @endif type="number" min="0" id="harga" wire:model="harga" class="py-3 border px-4 block w-full border-gray-200 rounded-lg text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:placeholder-neutral-500 dark:focus:ring-neutral-600" placeholder="Masukkan harga per bulan">
            <div class="flex mt-2">
                <input @if (auth()->user()->grup == 'overkos')
                disabled
            @endif wire:model="is_nego" id="is_nego" type="checkbox" class="shrink-0 mt-0.5 border-gray-200 rounded text-blue-600 focus:ring-blue-500 disabled:pointer-events-none dark:bg-neutral-800 dark:border-neutral-700 dark:checked:bg-blue-500 dark:checked:border-blue-500 dark:focus:ring-offset-gray-800">
                <label for="is_nego" class="text-sm text-gray-500 ms-3 dark:text-neutral-400 font-semibold">Nego</label>
            </div>
        </div>
        <div class="flex flex-col gap-2 text-sm">
            <label for="input-label" class="block text-sm font-medium dark:text-white">Biaya Tambahan</label>
            <ul class="flex flex-col gap-2">
                <li class="flex">
                    <input @if (auth()->user()->grup == 'overkos')
                disabled
            @endif wire:model="biaya_listrik" id="biaya_listrik" type="checkbox" class="shrink-0 mt-0.5 border-gray-200 rounded text-blue-600 focus:ring-blue-500 disabled:pointer-events-none dark:bg-neutral-800 dark:border-neutral-700 dark:checked:bg-blue-500 dark:checked:border-blue-500 dark:focus:ring-offset-gray-800">
                    <label for="biaya_listrik" class="text-sm text-gray-500 ms-3 dark:text-neutral-400 font-semibold">Listrik</label>
                </li>
                <li class="flex">
                    <input @if (auth()->user()->grup == 'overkos')
                disabled
            @endif wire:model="biaya_air" id="biaya_air" type="checkbox" class="shrink-0 mt-0.5 border-gray-200 rounded text-blue-600 focus:ring-blue-500 disabled:pointer-events-none dark:bg-neutral-800 dark:border-neutral-700 dark:checked:bg-blue-500 dark:checked:border-blue-500 dark:focus:ring-offset-gray-800">
                    <label for="biaya_air" class="text-sm text-gray-500 ms-3 dark:text-neutral-400 font-semibold">Air</label>
                </li>
                <li class="flex">
                    <input @if (auth()->user()->grup == 'overkos')
                disabled
            @endif wire:model="biaya_wifi" id="biaya_wifi" type="checkbox" class="shrink-0 mt-0.5 border-gray-200 rounded text-blue-600 focus:ring-blue-500 disabled:pointer-events-none dark:bg-neutral-800 dark:border-neutral-700 dark:checked:bg-blue-500 dark:checked:border-blue-500 dark:focus:ring-offset-gray-800">
                    <label for="biaya_wifi" class="text-sm text-gray-500 ms-3 dark:text-neutral-400 font-semibold">Wifi</label>
                </li>
            </ul>
        </div>
    </div>
</div>