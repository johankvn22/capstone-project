<section>
    @include('components.partials.alert.sukses')
    @include('components.partials.alert.gagal')
    @include('components.partials.pop-up.remove-akun')
    <div class="flex flex-col">
        <div class="-m-1.5 overflow-x-auto">
          <div class="p-1.5 min-w-full align-middle flex flex-col gap-3">
            <div class="w-full flex justify-end gap-5">
                <a wire:navigate href="{{ route('admin.kelolaAkunTambah') }}" class="bg-primary-200 text-white hover:bg-primary-300 focus:bg-primary-300 py-2 px-4 inline-flex justify-center items-center gap-x-2 text-sm font-medium rounded-full focus:outline-none disabled:opacity-50 disabled:pointer-events-none">
                    <span><span class="font-bold">+</span> Tambah Akun</span>
                </a>
            </div>
            <div class="border rounded-lg overflow-hidden dark:border-neutral-700">
              <table class="min-w-full divide-y divide-gray-200 dark:divide-neutral-700">
                <thead class="bg-gray-50 dark:bg-neutral-700">
                  <tr class="divide-x">
                    <th scope="col" class="px-1 py-3 text-center text-xs font-medium text-gray-500 uppercase dark:text-neutral-400">No</th>
                    <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase dark:text-neutral-400">Nama</th>
                    <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase dark:text-neutral-400">Pengguna</th>
                    <th scope="col" class="px-6 py-3 text-xs font-medium text-gray-500 text-center uppercase dark:text-neutral-400">Action</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-neutral-700">
                  @forelse ($users as $index => $user)
                  <tr class="divide-x bg-white" wire:key="{{ Crypt::encrypt($user->id) }}">
                    <td class="px-1 text-center py-3 whitespace-nowrap text-sm font-medium text-gray-800 dark:text-neutral-200">{{ $index + 1 }}</td>
                    <td class="px-6 py-3 whitespace-nowrap text-sm font-medium text-gray-800 dark:text-neutral-200">{{ ucwords($user->nama) }}</td>
                    <td class="px-6 py-3 whitespace-nowrap text-sm font-medium text-gray-800 dark:text-neutral-200">{{ ucwords($user->grup == 'pemilik_kos' ? 'Pemilik Kos' : $user->grup) }}</td>
                    <td class="px-6 py-3 whitespace-nowrap text-end text-sm font-medium grid grid-cols-3 gap-5">
                      <a wire:navigate href="{{ route('admin.kelolaAkunDetail', ['id' => Crypt::encrypt($user->id)]) }}" class="w-full py-3 px-4 inline-flex justify-center items-center gap-x-2 text-sm font-medium border border-transparent bg-blue-800 text-white hover:bg-blue-900 rounded-full focus:outline-none focus:bg-blue-900 disabled:opacity-50 disabled:pointer-events-none">
                          <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                          <path d="M20 3H4C2.897 3 2 3.897 2 5V19C2 20.103 2.897 21 4 21H20C21.103 21 22 20.103 22 19V5C22 3.897 21.103 3 20 3ZM4 19V5H20L20.002 19H4Z" fill="white"/>
                          <path d="M6 7H18V9H6V7ZM6 11H18V13H6V11ZM6 15H12V17H6V15Z" fill="white"/>
                          </svg>
                          <span>Detail</span>
                      </a>
                      <a wire:navigate href="{{ route('admin.kelolaAkunEdit', ['id' => Crypt::encrypt($user->id)]) }}" class="w-full py-3 px-4 inline-flex justify-center items-center gap-x-2 text-sm font-medium border border-transparent bg-green-800 text-white hover:bg-green-900 rounded-full focus:outline-none focus:bg-green-900 disabled:opacity-50 disabled:pointer-events-none">
                            <svg class="w-4 h-4" viewBox="0 0 21 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M19.5001 9.99994C19.2349 9.99994 18.9806 10.1053 18.793 10.2928C18.6055 10.4804 18.5001 10.7347 18.5001 10.9999V16.9999C18.5001 17.2652 18.3948 17.5195 18.2072 17.707C18.0197 17.8946 17.7653 17.9999 17.5001 17.9999H3.50012C3.23491 17.9999 2.98055 17.8946 2.79302 17.707C2.60548 17.5195 2.50012 17.2652 2.50012 16.9999V2.99994C2.50012 2.73472 2.60548 2.48037 2.79302 2.29283C2.98055 2.1053 3.23491 1.99994 3.50012 1.99994H9.50012C9.76534 1.99994 10.0197 1.89458 10.2072 1.70705C10.3948 1.51951 10.5001 1.26516 10.5001 0.999939C10.5001 0.734722 10.3948 0.480368 10.2072 0.292832C10.0197 0.105296 9.76534 -6.10352e-05 9.50012 -6.10352e-05H3.50012C2.70447 -6.10352e-05 1.94141 0.31601 1.3788 0.878619C0.816193 1.44123 0.500122 2.20429 0.500122 2.99994V16.9999C0.500122 17.7956 0.816193 18.5587 1.3788 19.1213C1.94141 19.6839 2.70447 19.9999 3.50012 19.9999H17.5001C18.2958 19.9999 19.0588 19.6839 19.6214 19.1213C20.1841 18.5587 20.5001 17.7956 20.5001 16.9999V10.9999C20.5001 10.7347 20.3948 10.4804 20.2072 10.2928C20.0197 10.1053 19.7653 9.99994 19.5001 9.99994ZM4.50012 10.7599V14.9999C4.50012 15.2652 4.60548 15.5195 4.79302 15.707C4.98055 15.8946 5.23491 15.9999 5.50012 15.9999H9.74012C9.87173 16.0007 10.0022 15.9755 10.124 15.9257C10.2459 15.8759 10.3567 15.8026 10.4501 15.7099L17.3701 8.77994L20.2101 5.99994C20.3039 5.90698 20.3782 5.79637 20.429 5.67452C20.4798 5.55266 20.5059 5.42195 20.5059 5.28994C20.5059 5.15793 20.4798 5.02722 20.429 4.90536C20.3782 4.7835 20.3039 4.6729 20.2101 4.57994L15.9701 0.289939C15.8772 0.196211 15.7666 0.121816 15.6447 0.0710475C15.5228 0.0202789 15.3921 -0.00585938 15.2601 -0.00585938C15.1281 -0.00585938 14.9974 0.0202789 14.8755 0.0710475C14.7537 0.121816 14.6431 0.196211 14.5501 0.289939L11.7301 3.11994L4.79012 10.0499C4.69744 10.1434 4.62412 10.2542 4.57435 10.376C4.52459 10.4979 4.49936 10.6283 4.50012 10.7599ZM15.2601 2.40994L18.0901 5.23994L16.6701 6.65994L13.8401 3.82994L15.2601 2.40994ZM6.50012 11.1699L12.4301 5.23994L15.2601 8.06994L9.33012 13.9999H6.50012V11.1699Z" fill="white"/>
                                </svg>
                          <span>Edit</span>
                      </a>
                      <a wire:click="showRemoveAkunPopUp(true,{{ $user->id }})" class="w-full py-3 px-4 inline-flex justify-center items-center gap-x-2 text-sm font-medium border border-transparent bg-red-500 text-white hover:bg-red-600 rounded-full focus:outline-none focus:bg-red-600 disabled:opacity-50 disabled:pointer-events-none">
                            <svg class="w-4 h-4" viewBox="0 0 25 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M7.16675 21C6.61675 21 6.14608 20.8043 5.75475 20.413C5.36341 20.0217 5.16741 19.5507 5.16675 19V6H4.16675V4H9.16675V3H15.1667V4H20.1667V6H19.1667V19C19.1667 19.55 18.9711 20.021 18.5797 20.413C18.1884 20.805 17.7174 21.0007 17.1667 21H7.16675ZM17.1667 6H7.16675V19H17.1667V6ZM9.16675 17H11.1667V8H9.16675V17ZM13.1667 17H15.1667V8H13.1667V17Z" fill="white"/>
                                </svg>
                          <span>Hapus</span>
                      </a>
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