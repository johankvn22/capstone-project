@if (str_contains(request()->path(),'kos') || str_contains(request()->path(),'admin'))
<nav class="w-full bg-white min-h-18 p-4 fixed top-0 left-0 flex justify-end z-50">
    <div class="flex gap-4 items-center">
        <div class="w-10 h-10 bg-gray-200 rounded-full">
            {{-- <img src="" alt=""> --}}
        </div>
        <div class="text-xs">
            <p class="font-bold">{{ ucwords(auth()->user()->nama) }}</p>
            <p class="font-semibold text-gray-600">{{ ucwords(str_replace('_', ' ', auth()->user()->grup)) }}</p>
        </div>
    </div>
</nav>
@elseif(request()->path() !== 'search')
<nav class="py-5 px-8 flex justify-between items-center">
    <a href="/">
        <img src="{{ asset('images/logo.png') }}" alt="" class="h-8">
    </a>
    @if (request()->path() == 'search')
    <div class="relative w-fit">
        <svg class="w-4 h-4 absolute top-1/2 -translate-y-1/2 left-4" viewBox="0 0 20 21" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M14.0625 14.5625L17.8125 18.3125" stroke="#B2B2B2" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M9.375 15.8125C12.6542 15.8125 15.3125 13.1542 15.3125 9.875C15.3125 6.59581 12.6542 3.9375 9.375 3.9375C6.09581 3.9375 3.4375 6.59581 3.4375 9.875C3.4375 13.1542 6.09581 15.8125 9.375 15.8125Z" stroke="#B2B2B2" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
        <input type="text" wire:model.live="keyword" class="py-2 w-96 border ps-10 pe-4 block border-gray-200 rounded-full focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:placeholder-neutral-500 dark:focus:ring-neutral-600" placeholder="Cari kost anda">
    </div>
    @endif
    <div class="flex gap-5 items-center">
        <ul class="flex gap-5">
            <li>
                <a wire:navigate href="/" class="font-semibold hover:text-primary-200 text-primary-300">Home</a>
            </li>
            <li>
                <a wire:navigate href="#" class="font-semibold hover:text-primary-200">FAQ</a>
            </li>
            <li>
                <a wire:navigate href="#" class="font-semibold hover:text-primary-200 whitespace-nowrap">Syarat dan Ketentuan</a>
            </li>
        </ul>
        <a wire:navigate href="{{ route('login') }}" class="w-full py-2 px-8 inline-flex justify-center items-center gap-x-2 text-sm font-medium border border-transparent bg-primary-200 text-white hover:bg-primary-300 rounded-full focus:outline-none focus:bg-primary-300 disabled:opacity-50 disabled:pointer-events-none">Masuk</a>
    </div>
</nav>
@endif