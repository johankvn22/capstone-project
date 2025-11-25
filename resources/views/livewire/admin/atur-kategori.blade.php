<section>
    @include('components.partials.alert.sukses')
    @include('components.partials.alert.gagal')
    @include('components.partials.pop-up.update-kategori')
    <div class="flex flex-col">
        <div class="-m-1.5 overflow-x-auto">
          <div class="p-1.5 min-w-full align-middle flex flex-col gap-3">
            <div class="w-full flex justify-end gap-5">
              <div class="relative w-fit">
                <svg class="w-4 h-4 absolute top-1/2 -translate-y-1/2 left-4" viewBox="0 0 20 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M14.0625 14.5625L17.8125 18.3125" stroke="#B2B2B2" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M9.375 15.8125C12.6542 15.8125 15.3125 13.1542 15.3125 9.875C15.3125 6.59581 12.6542 3.9375 9.375 3.9375C6.09581 3.9375 3.4375 6.59581 3.4375 9.875C3.4375 13.1542 6.09581 15.8125 9.375 15.8125Z" stroke="#B2B2B2" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <input type="text" wire:model.live="search" class="py-2 w-52 h-full border ps-10 pe-4 block border-gray-200 rounded-full text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:placeholder-neutral-500 dark:focus:ring-neutral-600" placeholder="Search">
              </div>
            </div>
            <div class="border rounded-lg overflow-hidden dark:border-neutral-700">
              <table class="min-w-full divide-y divide-gray-200 dark:divide-neutral-700">
                <thead class="bg-gray-50 dark:bg-neutral-700">
                  <tr class="divide-x">
                    <th scope="col" class="px-1 py-3 text-center text-xs font-medium text-gray-500 uppercase dark:text-neutral-400">No</th>
                    <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase dark:text-neutral-400">Nama Kos</th>
                    <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase dark:text-neutral-400">Nama Pemilik Kos</th>
                    <th scope="col" class="px-6 py-3 text-xs font-medium text-gray-500 text-center uppercase dark:text-neutral-400">Kategori</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-neutral-700">
                  @forelse ($bangunans as $index => $bangunan)
                  <tr class="divide-x bg-white" wire:key="{{ Crypt::encrypt($bangunan->id) }}">
                    <td class="px-1 text-center py-3 whitespace-nowrap text-sm font-medium text-gray-800 dark:text-neutral-200">{{ $index + 1 }}</td>
                    <td class="px-6 py-3 whitespace-nowrap text-sm font-medium text-gray-800 dark:text-neutral-200">{{ $bangunan->nama }}</td>
                    <td class="px-6 py-3 whitespace-nowrap text-sm font-medium text-gray-800 dark:text-neutral-200">{{ ucwords($bangunan->user->nama) }}</td>
                    <td class="px-6 py-3 whitespace-nowrap text-end text-sm font-medium grid gap-5">
                        <select wire:change="showUpdateKategoriPopUp('{{ $bangunan->id }}', $event.target.value)" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                            <option value="rekomendasi" @if ($bangunan->kategori == 'rekomendasi')
                                selected
                            @endif>Rekomendasi</option>
                            <option value="reguler" @if ($bangunan->kategori == 'reguler')
                              selected
                          @endif>Reguler</option>
                        </select>
                    </td>
                  </tr>
                  @empty
                  <tr class="bg-white"><td colspan="4" class="font-bold text-center py-5 text-gray-500">Tidak ada data.</td></tr>
                  @endforelse
                </tbody>
              </table>
            </div>
          </div>
        </div>
    </div>
</section>