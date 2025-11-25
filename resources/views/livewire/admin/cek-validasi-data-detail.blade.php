<section>
    @include('components.partials.alert.sukses')
    @include('components.partials.alert.gagal')
    @include('components.partials.pop-up.tolak-properti')
    
    <div class="flex flex-col">
        <div class="-m-1.5 overflow-x-auto">
          <div class="p-1.5 min-w-full align-middle flex flex-col gap-3">
            <div class="w-full flex justify-start gap-5">
                <div class="flex gap-5">
                  <button wire:click="changeTable('bangunan')" class="py-3 px-4 inline-flex justify-center items-center gap-x-2 text-sm font-medium rounded-full focus:outline-none disabled:opacity-50 disabled:pointer-events-none @if ($table == 'bangunan')
                    bg-primary-200 text-white hover:bg-primary-300 focus:bg-primary-300
                      @else
                    bg-white border-primary-200 text-primary-200 border-2 hover:text-white hover:bg-primary-200 focus:bg-primary-200
                      @endif">
                    <span>Data Kos</span>
                  </button>
                  <button wire:click="changeTable('alamat')" class="py-3 px-4 inline-flex justify-center items-center gap-x-2 text-sm font-medium @if ($table == 'alamat')
                    bg-primary-200 text-white hover:bg-primary-300 focus:bg-primary-300
                      @else
                    bg-white border-primary-200 text-primary-200 border-2 hover:bg-primary-200 hover:text-white focus:bg-primary-200
                      @endif rounded-full focus:outline-none disabled:opacity-50 disabled:pointer-events-none">
                    <span>Alamat</span>
                  </button>
                  <button wire:click="changeTable('foto')" class="py-3 px-4 inline-flex justify-center items-center gap-x-2 text-sm font-medium @if ($table == 'foto')
                    bg-primary-200 text-white hover:bg-primary-300 focus:bg-primary-300
                      @else
                    bg-white border-primary-200 text-primary-200 border-2 hover:bg-primary-200 hover:text-white focus:bg-primary-200
                      @endif rounded-full focus:outline-none disabled:opacity-50 disabled:pointer-events-none">
                    <span>Foto Kamar</span>
                  </button>
                  <button wire:click="changeTable('fasilitas')" class="py-3 px-4 inline-flex justify-center items-center gap-x-2 text-sm font-medium @if ($table == 'fasilitas')
                    bg-primary-200 text-white hover:bg-primary-300 focus:bg-primary-300
                      @else
                    bg-white border-primary-200 text-primary-200 border-2 hover:bg-primary-200 hover:text-white focus:bg-primary-200
                      @endif rounded-full focus:outline-none disabled:opacity-50 disabled:pointer-events-none">
                    <span>Fasilitas Kos</span>
                  </button>
                  <button wire:click="changeTable('ketersediaan_kamar')" class="py-3 px-4 inline-flex justify-center items-center gap-x-2 text-sm font-medium @if ($table == 'ketersediaan_kamar')
                    bg-primary-200 text-white hover:bg-primary-300 focus:bg-primary-300
                      @else
                    bg-white border-primary-200 text-primary-200 border-2 hover:bg-primary-200 hover:text-white focus:bg-primary-200
                      @endif rounded-full focus:outline-none disabled:opacity-50 disabled:pointer-events-none">
                    <span>Ketersediaan</span>
                  </button>
                  <button wire:click="changeTable('biaya_tambahan')" class="py-3 px-4 inline-flex justify-center items-center gap-x-2 text-sm font-medium @if ($table == 'biaya_tambahan')
                    bg-primary-200 text-white hover:bg-primary-300 focus:bg-primary-300
                      @else
                    bg-white border-primary-200 text-primary-200 border-2 hover:bg-primary-200 hover:text-white focus:bg-primary-200
                      @endif rounded-full focus:outline-none disabled:opacity-50 disabled:pointer-events-none">
                    <span>Biaya Tambahan</span>
                  </button>
                </div>
              </div>
            <div class="border rounded-lg overflow-hidden dark:border-neutral-700">
              <table class="min-w-full divide-y divide-gray-200 dark:divide-neutral-700">
                <thead class="bg-gray-50 dark:bg-neutral-700">
                  <tr class="divide-x">
                    <th scope="col" class="px-1 py-3 text-center text-xs font-medium text-gray-500 uppercase dark:text-neutral-400">{{ str_replace('_',' ',$table) }}</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-neutral-700">
                @if ($table == 'fasilitas')
                <tr class="divide-x bg-white">
                    <td class="px-6 py-3 whitespace-nowrap text-sm font-medium text-gray-800 dark:text-neutral-200">
                        <p class="font-bold">Fasilitas Umum: </p>
                        <ul>
                          @if (isset($data['fasilitas_umum']))
                          @foreach ($data['fasilitas_umum'] as $fasilitas)
                          <li>&#8226; {{ ucwords(str_replace('_',' ',$fasilitas)) }}</li>
                          @endforeach
                          @endif
                        </ul>
                    </td>
                </tr>
                <tr class="divide-x bg-white">
                    <td class="px-6 py-3 whitespace-nowrap text-sm font-medium text-gray-800 dark:text-neutral-200">
                        <p class="font-bold">Fasilitas Kamar: </p>
                        <ul>
                          @if (isset($data['fasilitas_kamar']))
                          @foreach ($data['fasilitas_kamar'] as $fasilitas)
                          <li>&#8226; {{ ucwords(str_replace('_',' ',$fasilitas)) }}</li>
                          @endforeach
                          @endif
                        </ul>
                    </td>
                </tr>
                @elseif ($table == 'foto')
                  @foreach ($data as $attribute => $value)
                  <tr class="divide-x bg-white">
                    <td class="px-6 py-3 whitespace-nowrap text-sm font-medium text-gray-800 dark:text-neutral-200">
                        <div class="w-full flex justify-between items-center">
                            <p class="font-bold">{{ ucwords(str_replace('_', ' ', $attribute)) }}</p>
                            <div class="h-64 w-80 flex justify-center items-center">
                                @if ($value)
                                <img src="{{ asset('storage/' . $attribute .'s/' . $value) }}" alt="{{ $attribute }}" class="max-h-full max-w-full">
                                @else
                                <span class="font-bold text-gray-500">Tidak ada foto.</span>
                                @endif
                            </div>
                        </div>
                    </td>
                  </tr>
                  @endforeach
                @else
                  @foreach ($data as $attribute => $value)
                    <tr class="divide-x bg-white" wire:key="{{ Crypt::encrypt($attribute) }}">
                        <td class="px-6 text-center py-3 whitespace-nowrap text-sm font-medium text-gray-800 dark:text-neutral-200">
                            <p class="text-start text-wrap">
                                <span class="font-bold">{{ ucwords(str_replace('_', ' ', $attribute)) }}: </span>
                                @if ($table == 'biaya_tambahan' || $attribute == 'is_nego')
                                    @if ($data[$attribute])
                                        &#10004;
                                    @else
                                        &#10006;
                                    @endif
                                @elseif ($attribute == 'peraturan')
                                {{ implode(', ',(array)json_decode($data['peraturan'])) }}
                                @else
                                    @if ($table == 'alamat')
                                        {{ str_replace('_', ' ', $data[$attribute]) }}
                                    @elseif($table == 'foto')
                                        {{ $data[$attribute] }}
                                    @else
                                        {{ ucwords(str_replace('_', ' ', $data[$attribute])) }}
                                    @endif
                                @endif
                            </p>
                        </td>
                    </tr>
                  @endforeach
                @endif
                </tbody>
              </table>
              @if ($table == 'biaya_tambahan' && $status == 'pending')
              <div class="w-full flex justify-end gap-5 mt-5">
                <button wire:click="changeStatus('diterima')" class="py-2 px-4 inline-flex gap-2 justify-center bg-blue-800 hover:bg-blue-900 focus:bg-blue-900 text-white items-center gap-x-2 text-sm font-medium rounded-full focus:outline-none disabled:opacity-50 disabled:pointer-events-none">
                    <svg class="w-4 h-4" viewBox="0 0 20 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M7.00004 16.4199L0.790039 10.2099L3.62004 7.37988L7.00004 10.7699L16.88 0.879883L19.71 3.70988L7.00004 16.4199Z" fill="white"/>
                    </svg>
                    <span>Diterima</span>
                </button>
                <button wire:click="showTolakPropertiPopUp(true)" class="py-2 px-4 inline-flex gap-2 justify-center bg-red-500 hover:bg-red-600 focus:bg-red-600 text-white items-center gap-x-2 text-sm font-medium rounded-full focus:outline-none disabled:opacity-50 disabled:pointer-events-none">
                    <svg class="w-4 h-4" viewBox="0 0 15 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M10.044 7.00001L14.28 11.236L11.736 13.78L7.50001 9.54401L3.25201 13.792L0.708008 11.248L4.95601 7.00001L0.708008 2.75201L3.25201 0.208008L7.50001 4.45601L11.748 0.220008L14.292 2.76401L10.044 7.00001Z" fill="white"/>
                    </svg>
                    <span>Ditolak</span>
                </button>
              </div>
              @endif
            </div>
          </div>
        </div>
    </div>
</section>