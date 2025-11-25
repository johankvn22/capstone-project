<div class="flex flex-col gap-5">
    @include('components.partials.alert.sukses')
    @include('components.partials.alert.gagal')
    <div class="w-full p-8 flex justify-between items-center bg-primary-200 rounded-xl">
        <div class="font-bold text-4xl text-white">
            <p>Halo,</p>
            <p>Selamat Datang</p>
            <p>di CariKostTelkom!</p>
        </div>
        <img src="{{ asset('images/hero.png') }}" class="w-64" alt="">
    </div>
    @include('components.partials.alert.report')
</div>
