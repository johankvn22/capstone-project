<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css">
        <title>{{ $title ?? 'Info Kost Telkom' }}</title>
        @vite(['resources/css/app.css','resources/js/app.js'])
        @livewireStyles
    </head>
        @php
            $dashboard = str_contains(request()->path(), 'kos') || str_contains(request()->path(), 'admin');
            $paths = explode('/', request()->path());
        @endphp
    <body class="flex @if (!$dashboard)
        flex-col
    @endif justify-end bg-gray-100">
        @if ($dashboard)
            @include('components.partials.sidebar')
        @endif
        <main class="relative @if ($dashboard)
        px-10 pt-24 pb-12
        w-[80%]
        @else 
        w-full
        @endif">
        @if (request()->path() !== 'login' && request()->path() !== 'logout')
        @include('components.partials.navbar')
        @endif
        @if ($dashboard)
            <div class="mb-5">
                @if (last($paths) != 'dashboard')
                    <p class="font-semibold">
                        <span class="text-[#A0A0A0]">Dashboard</span> 
                        @foreach ($paths as $index => $path)
                            @if ($index > 0)
                                @if ($index < count($paths) - 1)
                                <span class="text-[#A0A0A0]">&gt;</span>
                                <span class="text-[#A0A0A0]">{{ ucwords(str_replace('-', ' ', $path)) }}</span>
                                @else
                                <span class="text-[#A0A0A0]">&gt;</span>
                                <span>{{ ucwords(str_replace('-', ' ', $path)) }}</span>
                                @endif
                            @endif
                        @endforeach
                    </p>
                @endif
                <h1 class="font-bold text-3xl mt-4">{{ ucwords(str_replace('-', ' ', last($paths))) }}</h1>
            </div>
        @endif
        {{ $slot }}
        </main>
        @if (!$dashboard && request()->path() !== 'login')
        @include('components.partials.footer')
        @endif
        
        @livewireScripts
        <script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>
        
    </body>
</html>