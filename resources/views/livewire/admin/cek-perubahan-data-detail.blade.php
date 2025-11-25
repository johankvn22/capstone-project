<section>
    @include('components.partials.alert.sukses')
    @include('components.partials.alert.gagal')
    <div class="flex flex-col">
        <div class="-m-1.5 overflow-x-auto">
          <div class="p-1.5 min-w-full align-middle flex flex-col gap-3">
            <div class="w-full flex justify-start gap-3">
                <a target="_blank" href="https://wa.me/{{ preg_replace('/^0/', '62', $bangunan->nomor_telepon) }}" class="py-1 px-4 inline-flex justify-center items-center gap-x-2 text-sm font-medium border border-transparent bg-primary-200 text-white hover:bg-primary-300 rounded-full focus:outline-none focus:bg-primary-300 disabled:opacity-50 disabled:pointer-events-none">
                    <svg class="w-4 h-4" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M10 0C15.523 0 20 4.477 20 10C20 15.523 15.523 20 10 20C8.29798 20.0024 6.62372 19.5686 5.13701 18.74L4.83201 18.562L1.80001 19.454C1.63501 19.5026 1.46033 19.5083 1.29252 19.4705C1.12472 19.4327 0.969349 19.3526 0.841145 19.238C0.712942 19.1233 0.616152 18.9778 0.559951 18.8152C0.503751 18.6526 0.490002 18.4784 0.520008 18.309L0.546008 18.2L1.43801 15.168C0.495062 13.6093 -0.00231244 11.8218 8.08285e-06 10C8.08285e-06 4.477 4.47701 0 10 0ZM10 2C8.56764 1.99974 7.16146 2.38406 5.92834 3.11281C4.69521 3.84157 3.68036 4.88804 2.98977 6.14294C2.29918 7.39784 1.95817 8.81514 2.00237 10.2468C2.04656 11.6785 2.47433 13.0721 3.24101 14.282C3.43901 14.594 3.52401 14.978 3.45701 15.359L3.41801 15.522L2.97701 17.023L4.47801 16.582C4.91101 16.454 5.36101 16.532 5.71801 16.759C6.76634 17.4228 7.9547 17.8336 9.18915 17.959C10.4236 18.0844 11.6703 17.921 12.8307 17.4816C13.9911 17.0422 15.0334 16.3389 15.8752 15.4273C16.717 14.5157 17.3352 13.4208 17.6809 12.2291C18.0266 11.0374 18.0904 9.78168 17.8673 8.56111C17.6441 7.34053 17.14 6.1886 16.395 5.19638C15.65 4.20415 14.6843 3.39883 13.5744 2.84408C12.4645 2.28933 11.2408 2.00036 10 2ZM7.10201 5.184C7.21283 5.13654 7.33402 5.11851 7.45386 5.13165C7.57369 5.14479 7.68811 5.18866 7.78601 5.259C8.29001 5.627 8.69001 6.121 9.03401 6.603L9.36101 7.077L9.51401 7.302C9.60261 7.43096 9.64614 7.58557 9.63782 7.74182C9.6295 7.89806 9.56981 8.04718 9.46801 8.166L9.39301 8.242L8.46901 8.928C8.42504 8.9606 8.39414 9.00781 8.38186 9.06115C8.36958 9.11449 8.37672 9.17046 8.40201 9.219C8.61201 9.599 8.98301 10.166 9.40901 10.592C9.83601 11.018 10.429 11.414 10.835 11.647C10.923 11.697 11.029 11.681 11.101 11.616L11.139 11.571L11.74 10.656C11.8502 10.5088 12.0131 10.4101 12.1946 10.3806C12.3761 10.3512 12.5619 10.3932 12.713 10.498L13.256 10.877C13.796 11.262 14.315 11.676 14.726 12.201C14.8021 12.2997 14.8504 12.4168 14.866 12.5404C14.8817 12.664 14.8641 12.7895 14.815 12.904C14.419 13.828 13.416 14.615 12.374 14.577L12.215 14.567L12.024 14.549L11.916 14.535L11.678 14.495C10.754 14.321 9.27301 13.797 7.73801 12.263C6.20401 10.728 5.68001 9.247 5.50601 8.323L5.46601 8.085L5.44101 7.877L5.42801 7.702L5.42401 7.627C5.38601 6.583 6.17701 5.58 7.10201 5.184Z" fill="white"/>
                    </svg>
                    <span>Hubungi WhatsApp</span>
                </a>
                @if (!$record_log->is_checked)
                <button wire:click="check" @if ($bangunan->status == 'ditolak')
                    disabled
                    @endif class="py-1 px-4 inline-flex justify-center items-center gap-x-2 text-sm font-medium border border-transparent bg-blue-800 text-white hover:bg-blue-900 rounded-full focus:outline-none focus:bg-blue-900 disabled:opacity-50 disabled:pointer-events-none">
                    <svg class="w-4 h-4" viewBox="0 0 20 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M6.99986 16.4199L0.789856 10.2099L3.61986 7.37988L6.99986 10.7699L16.8799 0.879883L19.7099 3.70988L6.99986 16.4199Z" fill="white"/>
                    </svg>
                    <span>Diterima</span>
                </button>
                @endif
                
                <button wire:click="inactive" @if ($bangunan->status == 'ditolak')
                    disabled
                    @endif class="py-3 px-4 inline-flex justify-center items-center gap-x-2 text-sm font-medium border border-transparent bg-red-500 text-white hover:bg-red-600 rounded-full focus:outline-none focus:bg-red-600 disabled:opacity-50 disabled:pointer-events-none">
                    <svg class="w-4 h-4" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12 20V18H16V20H12ZM6 20V18H10V20H6ZM2 8H0V4H2V8ZM2 14H0V10H2V14ZM4 20H2C1.45 20 0.979333 19.8043 0.588 19.413C0.196667 19.0217 0.000666667 18.5507 0 18V16H2V18H4V20ZM9.9 11.5L12 9.4L14.1 11.5L15.5 10.1L13.4 8L15.5 5.9L14.1 4.5L12 6.6L9.9 4.5L8.5 5.9L10.6 8L8.5 10.1L9.9 11.5ZM6 16C5.45 16 4.97933 15.8043 4.588 15.413C4.19667 15.0217 4.00067 14.5507 4 14V2C4 1.45 4.196 0.979333 4.588 0.588C4.98 0.196667 5.45067 0.000666667 6 0H18C18.55 0 19.021 0.196 19.413 0.588C19.805 0.98 20.0007 1.45067 20 2V14C20 14.55 19.8043 15.021 19.413 15.413C19.0217 15.805 18.5507 16.0007 18 16H6ZM6 14H18V2H6V14Z" fill="white"/>
                    </svg>
                    <span>Inactive</span>
                </button>
                
            </div>
            <div class="border rounded-lg overflow-hidden dark:border-neutral-700">
              <table class="min-w-full divide-y divide-gray-200 dark:divide-neutral-700">
                <thead class="bg-gray-50 dark:bg-neutral-700">
                  <tr class="divide-x">
                    <th scope="col" class="px-1 py-3 text-center text-xs font-medium text-gray-500 uppercase dark:text-neutral-400">Existing</th>
                    <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase dark:text-neutral-400">Perubahan</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-neutral-700">
                  @forelse ($log as $table => $column)
                    @foreach ($column as $attribute => $value)
                    <tr class="divide-x bg-white" wire:key="{{ Crypt::encrypt($attribute) }}">
                        <td class="px-6 py-3 whitespace-nowrap text-sm font-medium text-gray-800 dark:text-neutral-200">
                            <p class="text-start text-wrap flex justify-start gap-3">
                                <span class="font-bold">{{ ucwords(str_replace('_', ' ', $attribute)) }}: </span>
                                @if ($table == 'fasilitas' || $table == 'biaya_tambahan' || $attribute == 'is_nego')
                                @if ($value)
                                &#10004;
                                @else
                                &#10006;
                                @endif
                                @elseif ($table == 'foto')
                                <img src="{{ asset('storage/' . $attribute .'s/' . $value) }}" class="max-w-52 max-h-40" alt="">
                                @elseif ($attribute == 'peraturan')
                                {{ implode(', ',(array)json_decode($value)) }}
                                @else
                                {{ ucwords($value) }}
                                @endif
                            </p>
                        </td>
                        <td class="px-6 text-center py-3 whitespace-nowrap text-sm font-medium text-gray-800 dark:text-neutral-200">
                          <div class="text-start text-wrap flex justify-start gap-3">
                              <span class="font-bold">{{ ucwords(str_replace('_', ' ', $attribute)) }}: </span>
                              @if ($table == 'fasilitas' || $table == 'biaya_tambahan' || $attribute == 'is_nego')
                              @if ($bangunan->$attribute)
                                &#10004;
                                @else
                                &#10006;
                                @endif
                              @elseif ($table == 'foto')
                              
                              <img src="{{ asset('storage/' . $attribute .'s/' . $bangunan->$attribute) }}" class="max-w-52 max-h-40" alt="">
                              @elseif ($attribute == 'peraturan')
                              {{ implode(', ',(array)json_decode($bangunan->peraturan)) }}
                              @else
                              {{ ucwords($bangunan->$attribute) }}
                              @endif
                          </div>
                      </td>
                    </tr>
                    @endforeach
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