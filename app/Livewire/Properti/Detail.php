<?php

namespace App\Livewire\Properti;

use App\Models\Alamat;
use App\Models\Bangunan;
use App\Models\BiayaTambahan;
use App\Models\Fasilitas;
use App\Models\Foto;
use App\Models\KetersediaanKamar;
use Illuminate\Support\Facades\Crypt;
use Livewire\Component;

class Detail extends Component
{
    public function render()
    {
        $id = Crypt::decrypt(request()->query('id'));
        $bangunan_rekoms = Bangunan::where('status','=','diterima')->with(['fasilitas', 'foto','ketersediaan_kamar'])->get();
        $bangunan = Bangunan::where('id','=',$id)->with('user')->first();
        $alamat = Alamat::where('id_bangunan',$id)->first();
        $foto = Foto::where('id_bangunan',$id)->first();
        $fasilitas = Fasilitas::where('id_bangunan',$id)->first();
        $ketersediaan_kamar = KetersediaanKamar::where('id_bangunan',$id)->first();
        $biaya_tambahan = BiayaTambahan::where('id_bangunan',$id)->first();
        return view('livewire.properti.detail',[
            'bangunan' => $bangunan,
            'alamat' => $alamat,
            'foto' => $foto,
            'fasilitas' => $fasilitas,
            'ketersediaan_kamar' => $ketersediaan_kamar,
            'biaya_tambahan' => $biaya_tambahan,
            'bangunan_rekoms' => $bangunan_rekoms,
        ]);
    }
}
