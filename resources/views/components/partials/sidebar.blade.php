<!-- Sidebar -->
@php
  $kos_menu = [
    'Dashboard' => 'overkos.dashboard',
    'Kelola Properti' => 'overkos.kelolaProperti',
    'Tambah Properti' => 'overkos.tambahProperti',
  ];  
  $admin_menu = [
    'Dashboard' => 'admin.dashboard',
    'Cek Perubahan Data' => 'admin.cekPerubahanData',
    'Cek Validasi Data' => 'admin.cekValidasiData',
    'Kelola Akun' => 'admin.kelolaAkun',
    'Atur Kategori' => 'admin.aturKategori',
  ];  
  $current_route = request()->url();
@endphp
  <div id="hs-offcanvas-example" class="w-[20%] hs-overlay [--auto-close:lg] hs-overlay-open:translate-x-0 -translate-x-full transition-all duration-300 transform hidden fixed top-0 start-0 bottom-0 z-[60] bg-white pt-7 pb-10 overflow-y-auto lg:block lg:translate-x-0 lg:end-auto lg:bottom-0 [&::-webkit-scrollbar]:w-2 [&::-webkit-scrollbar-thumb]:rounded-full [&::-webkit-scrollbar-track]:bg-gray-100 [&::-webkit-scrollbar-thumb]:bg-gray-300 dark:[&::-webkit-scrollbar-track]:bg-neutral-700 dark:[&::-webkit-scrollbar-thumb]:bg-neutral-500 dark:bg-neutral-800" role="dialog" tabindex="-1" aria-label="Sidebar">
    <div class="px-6">
      <a class="flex-none font-semibold text-xl text-black focus:outline-none focus:opacity-80 dark:text-white" href="#" aria-label="Brand">
        <img src="{{ asset('images/logo.png') }}" alt="">
      </a>
    </div>
    <nav class="hs-accordion-group py-6 w-full flex flex-col flex-wrap" data-hs-accordion-always-open>
      <ul class="gap-2 flex flex-col">
        @if (str_contains(request()->path(),'kos'))
        @foreach ($kos_menu as $name => $route)
        <li class="flex justify-center relative">
          @if ($current_route == route($route) || $current_route == (route($route) . '/detail'))
          <div class="bg-primary-200 w-1 h-full absolute left-0 rounded-r-sm"></div>
          @endif
          <a wire:navigate class="flex w-[80%] items-center px-5 hover:bg-gray-100 @if ($current_route == route($route) || $current_route == (route($route) . '/detail'))
            text-white font-semibold bg-primary-200 hover:bg-primary-300
          @endif gap-x-3.5 py-4 text-sm rounded-lg dark:bg-neutral-700 dark:text-white" href="{{ route($route) }}">
            {{ $name }}
          </a>
        </li>
        @endforeach
        @elseif (str_contains(request()->path(),'admin'))
        @foreach ($admin_menu as $name => $route)
        <li class="flex justify-center relative">
          @if ($current_route == route($route) || $current_route == (route($route) . '/detail'))
          <div class="bg-primary-200 w-1 h-full absolute left-0 rounded-r-sm"></div>
          @endif
          <a class="flex w-[80%] items-center px-5 @if ($current_route == route($route) || $current_route == (route($route) . '/detail'))
            text-white font-semibold bg-primary-200 hover:bg-primary-300
          @endif gap-x-3.5 py-4 text-sm rounded-lg hover:bg-gray-100 dark:bg-neutral-700 dark:text-white" href="{{ route($route) }}">
            {{ $name }}
          </a>
        </li>
        @endforeach
        @endif
        <li class="flex justify-center relative">
          <a class="flex w-[80%] items-center px-5 gap-x-3.5 py-4 text-sm rounded-lg hover:bg-gray-100 dark:bg-neutral-700 dark:text-white" href="{{ route('logout') }}">
            Logout
          </a>
        </li>
        
      </ul>
    </nav>
  </div>
  <!-- End Sidebar -->