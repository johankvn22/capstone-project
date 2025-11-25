@foreach ($reports as $report)
<div  class="mt-2 relative w-fit pe-14 bg-red-500 text-sm text-white rounded-lg p-4" role="alert" tabindex="-1" aria-labelledby="hs-solid-color-danger-label">
    <p><span id="hs-solid-color-danger-label" class="font-bold">Properti {{ $report->bangunan->nama }}</span> ditolak! </p>
    <p class="">
      Alasan: {{ $report->keterangan }}
    </p>
    <button wire:click="clearReport({{ $report->id }})" class="font-bold text-white absolute top-1/2 -translate-y-1/2 cursor-pointer right-3 w-6 pb-1 h-6 rounded-full flex justify-center items-center">
        <span class="w-full text-xl">&times;</span>
    </button>
</div>
@endforeach