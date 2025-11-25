<div id="tambah-properti-1" class="block">
    <h3 class="font-semibold text-xl">Ayo lengkapi informasi kos kamu!</h3>
    <div class="flex flex-col gap-3 mt-5">
        <div class="max-w-sm">
            <label class="block text-sm font-medium mb-2 dark:text-white">Nama Kos</label>
            <input @if (auth()->user()->grup == 'overkos')
                readonly
            @endif type="text" wire:model="nama" class="py-3 border px-4 block w-full border-gray-200 rounded-lg text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:placeholder-neutral-500 dark:focus:ring-neutral-600" placeholder="Masukkan nama kos">
        </div>
        <div class="max-w-sm">
            <label class="block text-sm font-medium mb-2 dark:text-white">Jenis Kos</label>
            <select @if (auth()->user()->grup == 'overkos')
                disabled
            @endif wire:model="tipe" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                <option selected>Pilih jenis kos</option>
                <option value="putra">Kos Putra</option>
                <option value="putri">Kos Putri</option>
                <option value="campur">Kos Campur</option>
            </select>
        </div>
        <div class="max-w-sm space-y-3">
            <label class="block text-sm font-medium mb-2 dark:text-white">Deskripsi</label>
            <textarea @if (auth()->user()->grup == 'overkos')
                readonly
            @endif wire:model="deskripsi" class="py-3 px-4 block w-full border-gray-200 rounded-lg border text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:placeholder-neutral-500 dark:focus:ring-neutral-600" rows="3" placeholder="Masukkan deskripsi kos"></textarea>
        </div>
        <div class=" flex flex-col gap-2 text-sm">
            <label class="block text-sm font-medium dark:text-white">Peraturan Kos</label>
            <p>Tentukan aturan kos kamu di sini untuk membantu calon penyewa memahami lingkungan yang ditawarkan. (opsional)</p>
            <ul class="flex flex-col gap-2">
                <li class="flex">
                    <input @if (auth()->user()->grup == 'overkos')
                disabled
            @endif type="checkbox" wire:model="peraturan.0" class="shrink-0 mt-0.5 border-gray-200 rounded text-blue-600 focus:ring-blue-500  disabled:pointer-events-none dark:bg-neutral-800 dark:border-neutral-700 dark:checked:bg-blue-500 dark:checked:border-blue-500 dark:focus:ring-offset-gray-800">
                    <label for="hs-default-checkbox" class="text-sm text-gray-500 ms-3 dark:text-neutral-400 font-semibold">Tamu tidak boleh menginap</label>
                </li>
                <li class="flex">
                    <input @if (auth()->user()->grup == 'overkos')
                disabled
            @endif type="checkbox" wire:model="peraturan.1" class="shrink-0 mt-0.5 border-gray-200 rounded text-blue-600 focus:ring-blue-500 disabled:pointer-events-none dark:bg-neutral-800 dark:border-neutral-700 dark:checked:bg-blue-500 dark:checked:border-blue-500 dark:focus:ring-offset-gray-800">
                    <label for="hs-default-checkbox" class="text-sm text-gray-500 ms-3 dark:text-neutral-400 font-semibold">Kamar hanya bisa diisi 1 orang</label>
                </li>
                <li class="flex">
                    <input @if (auth()->user()->grup == 'overkos')
                disabled
            @endif type="checkbox" wire:model="peraturan.2" class="shrink-0 mt-0.5 border-gray-200 rounded text-blue-600 focus:ring-blue-500 disabled:pointer-events-none dark:bg-neutral-800 dark:border-neutral-700 dark:checked:bg-blue-500 dark:checked:border-blue-500 dark:focus:ring-offset-gray-800">
                    <label for="hs-default-checkbox" class="text-sm text-gray-500 ms-3 dark:text-neutral-400 font-semibold">Tidak untuk pasutri</label>
                </li>
                <li class="flex">
                    <input @if (auth()->user()->grup == 'overkos')
                disabled
            @endif type="checkbox" wire:model="peraturan.3" class="shrink-0 mt-0.5 border-gray-200 rounded text-blue-600 focus:ring-blue-500 disabled:pointer-events-none dark:bg-neutral-800 dark:border-neutral-700 dark:checked:bg-blue-500 dark:checked:border-blue-500 dark:focus:ring-offset-gray-800">
                    <label for="hs-default-checkbox" class="text-sm text-gray-500 ms-3 dark:text-neutral-400 font-semibold">Ada jam malam untuk tamu</label>
                </li>
                <li class="flex">
                    <input @if (auth()->user()->grup == 'overkos')
                disabled
            @endif type="checkbox" wire:model="peraturan.4" class="shrink-0 mt-0.5 border-gray-200 rounded text-blue-600 focus:ring-blue-500 disabled:pointer-events-none dark:bg-neutral-800 dark:border-neutral-700 dark:checked:bg-blue-500 dark:checked:border-blue-500 dark:focus:ring-offset-gray-800">
                    <label for="hs-default-checkbox" class="text-sm text-gray-500 ms-3 dark:text-neutral-400 font-semibold">Dilarang bawa hewan</label>
                </li>
                <li class="flex">
                    <input @if (auth()->user()->grup == 'overkos')
                disabled
            @endif type="checkbox" wire:model="peraturan.5" class="shrink-0 mt-0.5 border-gray-200 rounded text-blue-600 focus:ring-blue-500 disabled:pointer-events-none dark:bg-neutral-800 dark:border-neutral-700 dark:checked:bg-blue-500 dark:checked:border-blue-500 dark:focus:ring-offset-gray-800">
                    <label for="hs-default-checkbox" class="text-sm text-gray-500 ms-3 dark:text-neutral-400 font-semibold">Denda kerusakan barang kos</label>
                </li>
                <li class="flex">
                    <input @if (auth()->user()->grup == 'overkos')
                disabled
            @endif type="checkbox" wire:model="peraturan.6" class="shrink-0 mt-0.5 border-gray-200 rounded text-blue-600 focus:ring-blue-500 disabled:pointer-events-none dark:bg-neutral-800 dark:border-neutral-700 dark:checked:bg-blue-500 dark:checked:border-blue-500 dark:focus:ring-offset-gray-800">
                    <label for="hs-default-checkbox" class="text-sm text-gray-500 ms-3 dark:text-neutral-400 font-semibold">Tamu menginap dikenakan biaya</label>
                </li>
                <li class="flex">
                    <input @if (auth()->user()->grup == 'overkos')
                disabled
            @endif type="checkbox" wire:model="peraturan.7" class="shrink-0 mt-0.5 border-gray-200 rounded text-blue-600 focus:ring-blue-500 disabled:pointer-events-none dark:bg-neutral-800 dark:border-neutral-700 dark:checked:bg-blue-500 dark:checked:border-blue-500 dark:focus:ring-offset-gray-800">
                    <label for="hs-default-checkbox" class="text-sm text-gray-500 ms-3 dark:text-neutral-400 font-semibold">Dilarang merokok di kamar</label>
                </li>
            </ul>
        </div>
        <div class="flex flex-col gap-2 text-sm">
            <label class="block text-sm font-medium dark:text-white">Jenis Properti</label>
            <p>Pilih Jenis Properti yang Sesuai dengan Kebutuhan Anda</p>
            <ul  class="flex flex-col gap-2">
                <li class="flex">
                    <input @if (auth()->user()->grup == 'overkos')
                disabled
            @endif type="radio" wire:model="jenis" value="kos" class="shrink-0 mt-0.5 border-gray-200 rounded-full text-blue-600 focus:ring-blue-500 disabled:pointer-events-none dark:bg-neutral-800 dark:border-neutral-700 dark:checked:bg-blue-500 dark:checked:border-blue-500 dark:focus:ring-offset-gray-800">
                    <label class="text-sm text-gray-500 ms-2 dark:text-neutral-400">Kos</label>
                </li>
                <li class="flex">
                    <input @if (auth()->user()->grup == 'overkos')
                disabled
            @endif type="radio" wire:model="jenis" value="apartemen" class="shrink-0 mt-0.5 border-gray-200 rounded-full text-blue-600 focus:ring-blue-500 disabled:pointer-events-none dark:bg-neutral-800 dark:border-neutral-700 dark:checked:bg-blue-500 dark:checked:border-blue-500 dark:focus:ring-offset-gray-800">
                    <label class="text-sm text-gray-500 ms-2 dark:text-neutral-400">Apartemen</label>
                </li>
                <li class="flex">
                    <input @if (auth()->user()->grup == 'overkos')
                disabled
            @endif type="radio" wire:model="jenis" value="kontrakan" class="shrink-0 mt-0.5 border-gray-200 rounded-full text-blue-600 focus:ring-blue-500 disabled:pointer-events-none dark:bg-neutral-800 dark:border-neutral-700 dark:checked:bg-blue-500 dark:checked:border-blue-500 dark:focus:ring-offset-gray-800">
                    <label class="text-sm text-gray-500 ms-2 dark:text-neutral-400">Kontrakan</label>
                </li>
            </ul>
        </div>
    </div>
</div>