<?php

namespace App\Livewire\Admin;

use App\Helper\FrontendHelper;
use App\Models\Alamat;
use App\Models\Bangunan;
use App\Models\BiayaTambahan;
use App\Models\Fasilitas;
use App\Models\Foto;
use App\Models\KetersediaanKamar;
use App\Models\Report;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\Attributes\Title;

#[Title('Admin - Cek Validasi Data')]
class CekValidasiDataDetail extends Component
{
    use FrontendHelper;
    public $table = 'bangunan';
    public $status;
    public $list_peraturan = [
        'Tamu tidak boleh menginap',
        'Kamar hanya bisa diisi 1 orang',
        'Tidak untuk pasutri',
        'Ada jam malam untuk tamu',
        'Dilarang bawa hewan',
        'Denda kerusakan barang kos',
        'Tamu menginap dikenakan biaya',
        'Dilarang merokok di kamar',
    ];
    public $id_bangunan;
    public $pesan_penolakan;
    public $tolak_pop_up = false;
    public function showTolakPropertiPopUp($cond) 
    {
        $this->tolak_pop_up = $cond;
    }
    public function changeTable($table) 
    {
        $this->table = $table;
    }
    public function changeStatus($status) 
    {
        try {
            Bangunan::where('id', '=', $this->id_bangunan)->update([
                'status' => $status
            ]);
            if($status == 'ditolak') {
                Report::create([
                    'id_bangunan' => $this->id_bangunan,
                    'keterangan' => $this->pesan_penolakan,
                ]);
            }
            $this->status = $status;
            session()->flash('success','Berhasil memperbarui status properti.');
            if($status == 'ditolak') {
                redirect()->route('admin.cekValidasiData');
            }
            $this->tolak_pop_up = false;
            return;
        } catch (\Exception $error) {
            session()->flash('error',$error->getMessage());
            return;
        }
    }
    public function render()
    {
        if(!isset($this->id_bangunan)) {
            $this->id_bangunan = Crypt::decrypt(request()->query('id'));
        }
        $this->status = DB::table('bangunans')->where('id','=',$this->id_bangunan)->value('status');
        if($this->table == 'bangunan') {
            $data = Bangunan::where('id','=',$this->id_bangunan)->first([
                'nama',
                'jenis',
                'tipe',
                'deskripsi',
                'peraturan',
                'status',
                'kategori'
            ])->toArray();
            $data['peraturan'] = json_decode($data['peraturan']);
            $result = [];
            foreach($data['peraturan'] as $index => $exist) {
                if($exist) {
                    $result[] = $this->list_peraturan[$index];
                } 
            }
            $data['peraturan'] = json_encode($result);
        } else if ($this->table == 'alamat') {
            $data = Alamat::where('id_bangunan','=',$this->id_bangunan)->first([
                'lokasi',
                'deskripsi_alamat'
            ])->toArray();
        } else if ($this->table == 'foto') {
            $data = Foto::where('id_bangunan','=',$this->id_bangunan)->first([
                'bangunan_depan',
                'tampilan_dalam',
                'tampak_jalan',
                'depan_kamar',
                'dalam_kamar',
                'kamar_mandi',
                'foto_lainnya',
            ])->toArray();
        } else if ($this->table == 'fasilitas') {
            $data = [];
            $fasilitas_kamar = [
                'wifi',
                'ac',
                'kasur',
                'lemari_baju',
                'meja',
                'kursi',
            ];
            $records = Fasilitas::where('id_bangunan','=',$this->id_bangunan)->first([
                'penjaga_kos',
                'ruang_tamu',
                'dapur',
                'kulkas',
                'dispenser',
                'cctv',
                'jemuran',
                'balkon',
                'wifi',
                'ac',
                'kasur',
                'lemari_baju',
                'meja',
                'kursi',
            ])->toArray();
            foreach ($records as $record => $exist) {
                if($exist) {
                    if(in_array($record,$fasilitas_kamar)) {
                        $data['fasilitas_kamar'][] = $record; 
                    } else {
                        $data['fasilitas_umum'][] = $record; 
                    }
                }
            }
        } else if ($this->table == 'ketersediaan_kamar') {
            $data = KetersediaanKamar::where('id_bangunan','=',$this->id_bangunan)->first([
                'panjang',
                'lebar',
                'jumlah_total_kamar',
                'jumlah_kamar_tersedia',
            ])->toArray();
        } else if ($this->table == 'biaya_tambahan') {
            $data = BiayaTambahan::where('id_bangunan','=',$this->id_bangunan)->first([
                'biaya_listrik',
                'biaya_air',
                'biaya_wifi',
            ])->toArray();
        }
        // dd($this->table);
        return view('livewire.admin.cek-validasi-data-detail',[
            'data' => $data
        ]);
    }
}
