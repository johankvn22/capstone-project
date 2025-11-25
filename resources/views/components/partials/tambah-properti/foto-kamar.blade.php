<div id="tambah-properti-3">
    <h3 class="font-semibold text-xl">Ayo lengkapi informasi kos kamu!</h3>
    <div class="flex flex-col gap-3 mt-5">
        <div class="max-w-sm space-y-3">
            <label for="input-label" class="block text-sm font-medium mb-2 dark:text-white">Foto Bangunan Depan</label>
            <div class="flex items-center justify-center w-full">
                <label for="foto-bangunan-depan" class="flex flex-col items-center justify-center w-full h-48 border-2 border-gray-500 border-dashed rounded-lg cursor-pointer bg-[#E9E9E9] dark:bg-gray-700 hover:bg-gray-100 dark:border-gray-600 dark:hover:border-gray-500 dark:hover:bg-gray-600">
                    @if ($bangunan_depan)
                    <img class="max-w-full max-h-full" src="{{ $bangunan_depan->temporaryUrl() }}" alt="">
                    @else
                    <div class="flex flex-col items-center justify-center p-4">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M7.882 2H16.118L17.618 5H23V21H1V5H6.382L7.882 2ZM9.118 4L7.618 7H3V19H21V7H16.382L14.882 4H9.118ZM12 9.5C11.606 9.5 11.2159 9.5776 10.8519 9.72836C10.488 9.87913 10.1573 10.1001 9.87868 10.3787C9.6001 10.6573 9.37913 10.988 9.22836 11.3519C9.0776 11.7159 9 12.106 9 12.5C9 12.894 9.0776 13.2841 9.22836 13.6481C9.37913 14.012 9.6001 14.3427 9.87868 14.6213C10.1573 14.8999 10.488 15.1209 10.8519 15.2716C11.2159 15.4224 11.606 15.5 12 15.5C12.7956 15.5 13.5587 15.1839 14.1213 14.6213C14.6839 14.0587 15 13.2956 15 12.5C15 11.7044 14.6839 10.9413 14.1213 10.3787C13.5587 9.81607 12.7956 9.5 12 9.5ZM7 12.5C7 11.1739 7.52678 9.90215 8.46447 8.96447C9.40215 8.02678 10.6739 7.5 12 7.5C13.3261 7.5 14.5979 8.02678 15.5355 8.96447C16.4732 9.90215 17 11.1739 17 12.5C17 13.8261 16.4732 15.0979 15.5355 16.0355C14.5979 16.9732 13.3261 17.5 12 17.5C10.6739 17.5 9.40215 16.9732 8.46447 16.0355C7.52678 15.0979 7 13.8261 7 12.5Z" fill="black"/>
                        </svg>
                        <p class="mb-2 text-sm"><span class="font-semibold">Tambah foto bangunan depan</span></p>
                    </div>
                    @endif
                    <input wire:model="bangunan_depan" id="foto-bangunan-depan" type="file" class="hidden" />
                </label>
            </div> 
        </div>
        <div class="max-w-sm space-y-3">
            <label for="input-label" class="block text-sm font-medium mb-2 dark:text-white">Foto Tampilan Dalam</label>
            <div class="flex items-center justify-center w-full">
                <label for="foto-tampilan-dalam" class="flex flex-col items-center justify-center w-full h-48 border-2 border-gray-500 border-dashed rounded-lg cursor-pointer bg-[#E9E9E9] dark:bg-gray-700 hover:bg-gray-100 dark:border-gray-600 dark:hover:border-gray-500 dark:hover:bg-gray-600">
                    @if ($tampilan_dalam)
                    <img class="max-w-full max-h-full" src="{{ $tampilan_dalam->temporaryUrl() }}" alt="">
                    @else
                    <div class="flex flex-col items-center justify-center p-4">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M7.882 2H16.118L17.618 5H23V21H1V5H6.382L7.882 2ZM9.118 4L7.618 7H3V19H21V7H16.382L14.882 4H9.118ZM12 9.5C11.606 9.5 11.2159 9.5776 10.8519 9.72836C10.488 9.87913 10.1573 10.1001 9.87868 10.3787C9.6001 10.6573 9.37913 10.988 9.22836 11.3519C9.0776 11.7159 9 12.106 9 12.5C9 12.894 9.0776 13.2841 9.22836 13.6481C9.37913 14.012 9.6001 14.3427 9.87868 14.6213C10.1573 14.8999 10.488 15.1209 10.8519 15.2716C11.2159 15.4224 11.606 15.5 12 15.5C12.7956 15.5 13.5587 15.1839 14.1213 14.6213C14.6839 14.0587 15 13.2956 15 12.5C15 11.7044 14.6839 10.9413 14.1213 10.3787C13.5587 9.81607 12.7956 9.5 12 9.5ZM7 12.5C7 11.1739 7.52678 9.90215 8.46447 8.96447C9.40215 8.02678 10.6739 7.5 12 7.5C13.3261 7.5 14.5979 8.02678 15.5355 8.96447C16.4732 9.90215 17 11.1739 17 12.5C17 13.8261 16.4732 15.0979 15.5355 16.0355C14.5979 16.9732 13.3261 17.5 12 17.5C10.6739 17.5 9.40215 16.9732 8.46447 16.0355C7.52678 15.0979 7 13.8261 7 12.5Z" fill="black"/>
                        </svg>
                        <p class="mb-2 text-sm"><span class="font-semibold">Tambah foto tampilan dalam</span></p>
                    </div>
                    @endif
                    <input wire:model="tampilan_dalam" id="foto-tampilan-dalam" type="file" class="hidden" />
                </label>
            </div> 
        </div>
        <div class="max-w-sm space-y-3">
            <label for="input-label" class="block text-sm font-medium mb-2 dark:text-white">Foto Tampak Jalan</label>
            <div class="flex items-center justify-center w-full">
                <label for="foto-tampak-jalan" class="flex flex-col items-center justify-center w-full h-48 border-2 border-gray-500 border-dashed rounded-lg cursor-pointer bg-[#E9E9E9] dark:bg-gray-700 hover:bg-gray-100 dark:border-gray-600 dark:hover:border-gray-500 dark:hover:bg-gray-600">
                    @if ($tampak_jalan)
                    <img class="max-w-full max-h-full" src="{{ $tampak_jalan->temporaryUrl() }}" alt="">
                    @else
                    <div class="flex flex-col items-center justify-center p-4">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M7.882 2H16.118L17.618 5H23V21H1V5H6.382L7.882 2ZM9.118 4L7.618 7H3V19H21V7H16.382L14.882 4H9.118ZM12 9.5C11.606 9.5 11.2159 9.5776 10.8519 9.72836C10.488 9.87913 10.1573 10.1001 9.87868 10.3787C9.6001 10.6573 9.37913 10.988 9.22836 11.3519C9.0776 11.7159 9 12.106 9 12.5C9 12.894 9.0776 13.2841 9.22836 13.6481C9.37913 14.012 9.6001 14.3427 9.87868 14.6213C10.1573 14.8999 10.488 15.1209 10.8519 15.2716C11.2159 15.4224 11.606 15.5 12 15.5C12.7956 15.5 13.5587 15.1839 14.1213 14.6213C14.6839 14.0587 15 13.2956 15 12.5C15 11.7044 14.6839 10.9413 14.1213 10.3787C13.5587 9.81607 12.7956 9.5 12 9.5ZM7 12.5C7 11.1739 7.52678 9.90215 8.46447 8.96447C9.40215 8.02678 10.6739 7.5 12 7.5C13.3261 7.5 14.5979 8.02678 15.5355 8.96447C16.4732 9.90215 17 11.1739 17 12.5C17 13.8261 16.4732 15.0979 15.5355 16.0355C14.5979 16.9732 13.3261 17.5 12 17.5C10.6739 17.5 9.40215 16.9732 8.46447 16.0355C7.52678 15.0979 7 13.8261 7 12.5Z" fill="black"/>
                        </svg>
                        <p class="mb-2 text-sm"><span class="font-semibold">Tambah foto tampak jalan</span></p>
                    </div>
                    @endif
                    <input wire:model="tampak_jalan" id="foto-tampak-jalan" type="file" class="hidden" />
                </label>
            </div> 
        </div>
        <div class="max-w-sm space-y-3">
            <label for="input-label" class="block text-sm font-medium mb-2 dark:text-white">Foto Dalam Kamar</label>
            <div class="flex items-center justify-center w-full">
                <label for="foto-dalam-kamar" class="flex flex-col items-center justify-center w-full h-48 border-2 border-gray-500 border-dashed rounded-lg cursor-pointer bg-[#E9E9E9] dark:bg-gray-700 hover:bg-gray-100 dark:border-gray-600 dark:hover:border-gray-500 dark:hover:bg-gray-600">
                    @if ($dalam_kamar)
                    <img class="max-w-full max-h-full" src="{{ $dalam_kamar->temporaryUrl() }}" alt="">
                    @else
                    <div class="flex flex-col items-center justify-center p-4">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M7.882 2H16.118L17.618 5H23V21H1V5H6.382L7.882 2ZM9.118 4L7.618 7H3V19H21V7H16.382L14.882 4H9.118ZM12 9.5C11.606 9.5 11.2159 9.5776 10.8519 9.72836C10.488 9.87913 10.1573 10.1001 9.87868 10.3787C9.6001 10.6573 9.37913 10.988 9.22836 11.3519C9.0776 11.7159 9 12.106 9 12.5C9 12.894 9.0776 13.2841 9.22836 13.6481C9.37913 14.012 9.6001 14.3427 9.87868 14.6213C10.1573 14.8999 10.488 15.1209 10.8519 15.2716C11.2159 15.4224 11.606 15.5 12 15.5C12.7956 15.5 13.5587 15.1839 14.1213 14.6213C14.6839 14.0587 15 13.2956 15 12.5C15 11.7044 14.6839 10.9413 14.1213 10.3787C13.5587 9.81607 12.7956 9.5 12 9.5ZM7 12.5C7 11.1739 7.52678 9.90215 8.46447 8.96447C9.40215 8.02678 10.6739 7.5 12 7.5C13.3261 7.5 14.5979 8.02678 15.5355 8.96447C16.4732 9.90215 17 11.1739 17 12.5C17 13.8261 16.4732 15.0979 15.5355 16.0355C14.5979 16.9732 13.3261 17.5 12 17.5C10.6739 17.5 9.40215 16.9732 8.46447 16.0355C7.52678 15.0979 7 13.8261 7 12.5Z" fill="black"/>
                        </svg>
                        <p class="mb-2 text-sm"><span class="font-semibold">Tambah foto dalam kamar</span></p>
                    </div>
                    @endif
                    <input wire:model="dalam_kamar" id="foto-dalam-kamar" type="file" class="hidden" />
                </label>
            </div> 
        </div>
        <div class="max-w-sm space-y-3">
            <label for="input-label" class="block text-sm font-medium mb-2 dark:text-white">Foto Depan Kamar</label>
            <div class="flex items-center justify-center w-full">
                <label for="foto-depan-kamar" class="flex flex-col items-center justify-center w-full h-48 border-2 border-gray-500 border-dashed rounded-lg cursor-pointer bg-[#E9E9E9] dark:bg-gray-700 hover:bg-gray-100 dark:border-gray-600 dark:hover:border-gray-500 dark:hover:bg-gray-600">
                    @if ($depan_kamar)
                    <img class="max-w-full max-h-full" src="{{ $depan_kamar->temporaryUrl() }}" alt="">
                    @else
                    <div class="flex flex-col items-center justify-center p-4">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M7.882 2H16.118L17.618 5H23V21H1V5H6.382L7.882 2ZM9.118 4L7.618 7H3V19H21V7H16.382L14.882 4H9.118ZM12 9.5C11.606 9.5 11.2159 9.5776 10.8519 9.72836C10.488 9.87913 10.1573 10.1001 9.87868 10.3787C9.6001 10.6573 9.37913 10.988 9.22836 11.3519C9.0776 11.7159 9 12.106 9 12.5C9 12.894 9.0776 13.2841 9.22836 13.6481C9.37913 14.012 9.6001 14.3427 9.87868 14.6213C10.1573 14.8999 10.488 15.1209 10.8519 15.2716C11.2159 15.4224 11.606 15.5 12 15.5C12.7956 15.5 13.5587 15.1839 14.1213 14.6213C14.6839 14.0587 15 13.2956 15 12.5C15 11.7044 14.6839 10.9413 14.1213 10.3787C13.5587 9.81607 12.7956 9.5 12 9.5ZM7 12.5C7 11.1739 7.52678 9.90215 8.46447 8.96447C9.40215 8.02678 10.6739 7.5 12 7.5C13.3261 7.5 14.5979 8.02678 15.5355 8.96447C16.4732 9.90215 17 11.1739 17 12.5C17 13.8261 16.4732 15.0979 15.5355 16.0355C14.5979 16.9732 13.3261 17.5 12 17.5C10.6739 17.5 9.40215 16.9732 8.46447 16.0355C7.52678 15.0979 7 13.8261 7 12.5Z" fill="black"/>
                        </svg>
                        <p class="mb-2 text-sm"><span class="font-semibold">Tambah foto depan kamar</span></p>
                    </div>
                    @endif
                    <input wire:model="depan_kamar" id="foto-depan-kamar" type="file" class="hidden" />
                </label>
            </div> 
        </div>
        <div class="max-w-sm space-y-3">
            <label for="input-label" class="block text-sm font-medium mb-2 dark:text-white">Foto Kamar Mandi</label>
            <div class="flex items-center justify-center w-full">
                <label for="foto-kamar-mandi" class="flex flex-col items-center justify-center w-full h-48 border-2 border-gray-500 border-dashed rounded-lg cursor-pointer bg-[#E9E9E9] dark:bg-gray-700 hover:bg-gray-100 dark:border-gray-600 dark:hover:border-gray-500 dark:hover:bg-gray-600">
                    @if ($kamar_mandi)
                    <img class="max-w-full max-h-full" src="{{ $kamar_mandi->temporaryUrl() }}" alt="">
                    @else
                    <div class="flex flex-col items-center justify-center p-4">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M7.882 2H16.118L17.618 5H23V21H1V5H6.382L7.882 2ZM9.118 4L7.618 7H3V19H21V7H16.382L14.882 4H9.118ZM12 9.5C11.606 9.5 11.2159 9.5776 10.8519 9.72836C10.488 9.87913 10.1573 10.1001 9.87868 10.3787C9.6001 10.6573 9.37913 10.988 9.22836 11.3519C9.0776 11.7159 9 12.106 9 12.5C9 12.894 9.0776 13.2841 9.22836 13.6481C9.37913 14.012 9.6001 14.3427 9.87868 14.6213C10.1573 14.8999 10.488 15.1209 10.8519 15.2716C11.2159 15.4224 11.606 15.5 12 15.5C12.7956 15.5 13.5587 15.1839 14.1213 14.6213C14.6839 14.0587 15 13.2956 15 12.5C15 11.7044 14.6839 10.9413 14.1213 10.3787C13.5587 9.81607 12.7956 9.5 12 9.5ZM7 12.5C7 11.1739 7.52678 9.90215 8.46447 8.96447C9.40215 8.02678 10.6739 7.5 12 7.5C13.3261 7.5 14.5979 8.02678 15.5355 8.96447C16.4732 9.90215 17 11.1739 17 12.5C17 13.8261 16.4732 15.0979 15.5355 16.0355C14.5979 16.9732 13.3261 17.5 12 17.5C10.6739 17.5 9.40215 16.9732 8.46447 16.0355C7.52678 15.0979 7 13.8261 7 12.5Z" fill="black"/>
                        </svg>
                        <p class="mb-2 text-sm"><span class="font-semibold">Tambah foto kamar mandi</span></p>
                    </div>
                    @endif
                    <input wire:model="kamar_mandi" id="foto-kamar-mandi" type="file" class="hidden" />
                </label>
            </div> 
        </div>
        <div class="max-w-sm space-y-3">
            <label for="input-label" class="block text-sm font-medium mb-2 dark:text-white">Foto Lainnya</label>
            <div class="flex items-center justify-center w-full">
                <label for="foto-lainnya" class="flex flex-col items-center justify-center w-full h-48 border-2 border-gray-500 border-dashed rounded-lg cursor-pointer bg-[#E9E9E9] dark:bg-gray-700 hover:bg-gray-100 dark:border-gray-600 dark:hover:border-gray-500 dark:hover:bg-gray-600">
                    @if ($foto_lainnya)
                    <img class="max-w-full max-h-full" src="{{ $foto_lainnya->temporaryUrl() }}" alt="">
                    @else
                    <div class="flex flex-col items-center justify-center p-4">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M7.882 2H16.118L17.618 5H23V21H1V5H6.382L7.882 2ZM9.118 4L7.618 7H3V19H21V7H16.382L14.882 4H9.118ZM12 9.5C11.606 9.5 11.2159 9.5776 10.8519 9.72836C10.488 9.87913 10.1573 10.1001 9.87868 10.3787C9.6001 10.6573 9.37913 10.988 9.22836 11.3519C9.0776 11.7159 9 12.106 9 12.5C9 12.894 9.0776 13.2841 9.22836 13.6481C9.37913 14.012 9.6001 14.3427 9.87868 14.6213C10.1573 14.8999 10.488 15.1209 10.8519 15.2716C11.2159 15.4224 11.606 15.5 12 15.5C12.7956 15.5 13.5587 15.1839 14.1213 14.6213C14.6839 14.0587 15 13.2956 15 12.5C15 11.7044 14.6839 10.9413 14.1213 10.3787C13.5587 9.81607 12.7956 9.5 12 9.5ZM7 12.5C7 11.1739 7.52678 9.90215 8.46447 8.96447C9.40215 8.02678 10.6739 7.5 12 7.5C13.3261 7.5 14.5979 8.02678 15.5355 8.96447C16.4732 9.90215 17 11.1739 17 12.5C17 13.8261 16.4732 15.0979 15.5355 16.0355C14.5979 16.9732 13.3261 17.5 12 17.5C10.6739 17.5 9.40215 16.9732 8.46447 16.0355C7.52678 15.0979 7 13.8261 7 12.5Z" fill="black"/>
                        </svg>
                        <p class="mb-2 text-sm"><span class="font-semibold">Tambah foto lainnya</span></p>
                    </div>
                    @endif
                    <input wire:model="foto_lainnya" id="foto-lainnya" type="file" class="hidden" />
                </label>
            </div> 
        </div>
    </div>
</div>