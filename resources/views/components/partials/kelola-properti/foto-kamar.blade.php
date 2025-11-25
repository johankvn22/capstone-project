<div id="tambah-properti-3">
    <h3 class="font-semibold text-xl">Ayo lengkapi informasi kos kamu!</h3>
    <div class="flex flex-col gap-3 mt-5">
        <div class="flex items-center justify-start gap-8">
            <div class="w-96 space-y-3">
                <label for="input-label" class="block text-sm font-medium mb-2 dark:text-white">Foto Bangunan Depan</label>
                <div class="flex items-center justify-center w-full">
                    <label for="foto-bangunan-depan" class="flex flex-col items-center justify-center w-full h-48 border-2 border-gray-500 border-dashed rounded-lg cursor-pointer bg-[#E9E9E9] dark:bg-gray-700 hover:bg-gray-100 dark:border-gray-600 dark:hover:border-gray-500 dark:hover:bg-gray-600">
                        @if ($bangunan_depan)
                        <img class="max-w-full max-h-full" src="{{ $bangunan_depan->temporaryUrl() }}" alt="">
                        @else
                        <img class="max-w-full max-h-full" src="{{ asset('storage/bangunan_depans/' . $existing_bangunan_depan) }}" alt="">
                        @endif
                        <input @if (auth()->user()->grup == 'overkos')
                disabled
            @endif wire:model="bangunan_depan" id="foto-bangunan-depan" type="file" class="hidden" />
                    </label>
                </div> 
            </div>
        </div>
        <div class="flex items-center justify-start gap-8">
            <div class="w-96 space-y-3">
                <label for="input-label" class="block text-sm font-medium mb-2 dark:text-white">Foto Tampilan Dalam</label>
                <div class="flex items-center justify-center w-full">
                    <label for="foto-tampilan-dalam" class="flex flex-col items-center justify-center w-full h-48 border-2 border-gray-500 border-dashed rounded-lg cursor-pointer bg-[#E9E9E9] dark:bg-gray-700 hover:bg-gray-100 dark:border-gray-600 dark:hover:border-gray-500 dark:hover:bg-gray-600">
                        @if ($tampilan_dalam)
                        <img class="max-w-full max-h-full" src="{{ $tampilan_dalam->temporaryUrl() }}" alt="">
                        @else
                        <img class="max-w-full max-h-full" src="{{ asset('storage/tampilan_dalams/' . $existing_tampilan_dalam) }}" alt="">
                        @endif
                        <input @if (auth()->user()->grup == 'overkos')
                disabled
            @endif wire:model="tampilan_dalam" id="foto-tampilan-dalam" type="file" class="hidden" />
                    </label>
                </div> 
            </div>
        </div>
        
        <div class="flex items-center justify-start gap-8">
            <div class="w-96 space-y-3">
                <label for="input-label" class="block text-sm font-medium mb-2 dark:text-white">Foto Tampak Jalan</label>
                <div class="flex items-center justify-center w-full">
                    <label for="foto-tampak-jalan" class="flex flex-col items-center justify-center w-full h-48 border-2 border-gray-500 border-dashed rounded-lg cursor-pointer bg-[#E9E9E9] dark:bg-gray-700 hover:bg-gray-100 dark:border-gray-600 dark:hover:border-gray-500 dark:hover:bg-gray-600">
                        @if ($tampak_jalan)
                        <img class="max-w-full max-h-full" src="{{ $tampak_jalan->temporaryUrl() }}" alt="">
                        @else
                        <img class="max-w-full max-h-full" src="{{ asset('storage/tampak_jalans/' . $existing_tampak_jalan) }}" alt="">
                        @endif
                        <input @if (auth()->user()->grup == 'overkos')
                disabled
            @endif wire:model="tampak_jalan" id="foto-tampak-jalan" type="file" class="hidden" />
                    </label>
                </div> 
            </div>
        </div>
       
        <div class="flex items-center justify-start gap-8">
            <div class="w-96 space-y-3">
                <label for="input-label" class="block text-sm font-medium mb-2 dark:text-white">Foto Dalam Kamar</label>
                <div class="flex items-center justify-center w-full">
                    <label for="foto-dalam-kamar" class="flex flex-col items-center justify-center w-full h-48 border-2 border-gray-500 border-dashed rounded-lg cursor-pointer bg-[#E9E9E9] dark:bg-gray-700 hover:bg-gray-100 dark:border-gray-600 dark:hover:border-gray-500 dark:hover:bg-gray-600">
                        @if ($dalam_kamar)
                        <img class="max-w-full max-h-full" src="{{ $dalam_kamar->temporaryUrl() }}" alt="">
                        @else
                        <img class="max-w-full max-h-full" src="{{ asset('storage/dalam_kamars/' . $existing_dalam_kamar) }}" alt="">
                        @endif
                        <input @if (auth()->user()->grup == 'overkos')
                disabled
            @endif wire:model="dalam_kamar" id="foto-dalam-kamar" type="file" class="hidden" />
                    </label>
                </div> 
            </div>
        </div>
        <div class="flex items-center justify-start gap-8">
            <div class="w-96 space-y-3">
                <label for="input-label" class="block text-sm font-medium mb-2 dark:text-white">Foto Depan Kamar</label>
                <div class="flex items-center justify-center w-full">
                    <label for="foto-depan-kamar" class="flex flex-col items-center justify-center w-full h-48 border-2 border-gray-500 border-dashed rounded-lg cursor-pointer bg-[#E9E9E9] dark:bg-gray-700 hover:bg-gray-100 dark:border-gray-600 dark:hover:border-gray-500 dark:hover:bg-gray-600">
                        @if ($depan_kamar)
                        <img class="max-w-full max-h-full" src="{{ $depan_kamar->temporaryUrl() }}" alt="">
                        @else
                        <img class="max-w-full max-h-full" src="{{ asset('storage/depan_kamars/' . $existing_depan_kamar) }}" alt="">
                        @endif
                        <input @if (auth()->user()->grup == 'overkos')
                disabled
            @endif wire:model="depan_kamar" id="foto-depan-kamar" type="file" class="hidden" />
                    </label>
                </div> 
            </div>
        </div>
        <div class="flex items-center justify-start gap-8">
            <div class="w-96 space-y-3">
                <label for="input-label" class="block text-sm font-medium mb-2 dark:text-white">Foto Kamar Mandi</label>
                <div class="flex items-center justify-center w-full">
                    <label for="foto-kamar-mandi" class="flex flex-col items-center justify-center w-full h-48 border-2 border-gray-500 border-dashed rounded-lg cursor-pointer bg-[#E9E9E9] dark:bg-gray-700 hover:bg-gray-100 dark:border-gray-600 dark:hover:border-gray-500 dark:hover:bg-gray-600">
                        @if ($kamar_mandi)
                        <img class="max-w-full max-h-full" src="{{ $kamar_mandi->temporaryUrl() }}" alt="">
                        @else
                        <img class="max-w-full max-h-full" src="{{ asset('storage/kamar_mandis/' . $existing_kamar_mandi) }}" alt="">
                        @endif
                        <input @if (auth()->user()->grup == 'overkos')
                disabled
            @endif wire:model="kamar_mandi" id="foto-kamar-mandi" type="file" class="hidden" />
                    </label>
                </div> 
            </div>
        </div>
        <div class="flex items-center justify-start gap-8">
            <div class="w-96 space-y-3">
                <label for="input-label" class="block text-sm font-medium mb-2 dark:text-white">Foto Lainnya</label>
                <div class="flex items-center justify-center w-full">
                    <label for="foto-lainnya" class="flex flex-col items-center justify-center w-full h-48 border-2 border-gray-500 border-dashed rounded-lg cursor-pointer bg-[#E9E9E9] dark:bg-gray-700 hover:bg-gray-100 dark:border-gray-600 dark:hover:border-gray-500 dark:hover:bg-gray-600">
                        @if ($foto_lainnya)
                        <img class="max-w-full max-h-full" src="{{ $foto_lainnya->temporaryUrl() }}" alt="">
                        @else
                        <img class="max-w-full max-h-full" src="{{ asset('storage/foto_lainnyas/' . $existing_foto_lainnya) }}" alt="">
                        @endif
                        <input @if (auth()->user()->grup == 'overkos')
                disabled
            @endif wire:model="foto_lainnya" id="foto-lainnya" type="file" class="hidden" />
                    </label>
                </div> 
            </div>
        </div>
    </div>
</div>