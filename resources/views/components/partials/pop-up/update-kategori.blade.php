@if ($update_pop_up)
<div class="p-5 flex-col min-w-32 flex border-2 shadow-lg rounded-lg justify-center items-center fixed top-52 bg-white left-1/2 -translate-y-1/2 -translate-x-1/2 z-[999]">
    <svg class="w-6 h-6" viewBox="0 0 66 66" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M33 60.5C17.8118 60.5 5.5 48.1882 5.5 33C5.5 17.8118 17.8118 5.5 33 5.5C48.1882 5.5 60.5 17.8118 60.5 33C60.5 48.1882 48.1882 60.5 33 60.5ZM30.25 41.25V46.75H35.75V41.25H30.25ZM35.75 36.7262C37.9601 36.0601 39.8574 34.6224 41.0964 32.6748C42.3354 30.7272 42.8337 28.3994 42.5005 26.1153C42.1673 23.8312 41.0248 21.7427 39.281 20.2303C37.5373 18.7178 35.3083 17.882 33 17.875C30.7747 17.8743 28.6179 18.6447 26.8967 20.0551C25.1754 21.4655 23.996 23.4287 23.5593 25.6107L28.9548 26.6915C29.1079 25.9254 29.4754 25.2186 30.0145 24.6532C30.5536 24.0879 31.2422 23.6872 32.0002 23.4979C32.7581 23.3086 33.5542 23.3385 34.2959 23.5839C35.0375 23.8294 35.6942 24.2804 36.1895 24.8845C36.6849 25.4886 36.9985 26.2209 37.0939 26.9963C37.1893 27.7717 37.0625 28.5582 36.7284 29.2644C36.3942 29.9705 35.8664 30.5672 35.2064 30.9852C34.5464 31.4031 33.7812 31.625 33 31.625C32.2707 31.625 31.5712 31.9147 31.0555 32.4305C30.5397 32.9462 30.25 33.6457 30.25 34.375V38.5H35.75V36.7262Z" fill="#379777"/>
        </svg>
    <h3 class="font-bold text-center text-lg text-primary-200">Konfirmasi Ubah Kategori</h3>
    <p class="w-[70%] text-center">Apakah Anda yakin ingin mengubah kategori kos ini menjadi Rekomendasi?</p>
    <div class="w-full grid grid-cols-2 gap-5">
        <button wire:click="closeUpdateKategoriPopUp()" class="w-full mt-5 py-3 px-4 inline-flex justify-center items-center gap-x-2 text-sm font-medium border-primary-200 border-2 text-primary-200 hover:bg-gray-50 rounded-full focus:outline-none focus:bg-gray-50 disabled:opacity-50 disabled:pointer-events-none">Batal</button>
        <button wire:click="update" class="w-full mt-5 py-3 px-4 inline-flex justify-center items-center gap-x-2 text-sm font-medium border border-transparent bg-primary-200 text-white hover:bg-primary-300 rounded-full focus:outline-none focus:bg-primary-300 disabled:opacity-50 disabled:pointer-events-none">Ya, Ubah</button>
    </div>
</div>
@endif