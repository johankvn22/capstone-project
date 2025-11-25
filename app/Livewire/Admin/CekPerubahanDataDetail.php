<?php

namespace App\Livewire\Admin;

use App\Helper\FrontendHelper;
use App\Models\Bangunan;
use App\Models\RecordLog;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\Attributes\Title;

#[Title('Admin - Cek Perubahan Data Detail')]
class CekPerubahanDataDetail extends Component
{
    use FrontendHelper;
    public $list_peraturan =[
        'Tamu tidak boleh menginap',
        'Kamar hanya bisa diisi 1 orang',
        'Tidak untuk pasutri',
        'Ada jam malam untuk tamu',
        'Dilarang bawa hewan',
        'Denda kerusakan barang kos',
        'Tamu menginap dikenakan biaya',
        'Dilarang merokok di kamar',
    ];
    public $bangunan;
    public $log;
    public $record_log;
    public function check() 
    {
        try {
            RecordLog::where('id',$this->record_log->id)->update([
                'is_checked' => true
            ]);
            session()->flash('success','Berhasil memperbarui properti.');
            redirect()->route('admin.cekPerubahanData');
            return;
        } catch (\Exception $error) {
            session()->flash('error',$error->getMessage());
            return;
        }
    }
    public function inactive() 
    {
        try {
            $bangunan = Bangunan::find($this->bangunan->id);
            $bangunan->status = 'ditolak';
            $bangunan->save();
            session()->flash('success','Berhasil memperbarui properti.');
            redirect()->route('admin.cekPerubahanData');
            return;
        } catch (\Exception $error) {
            session()->flash('error',$error->getMessage());
            return;
        }
    }
    public function mount() 
    {
        $id = Crypt::decrypt(request()->query('id'));
        $this->bangunan = DB::table('bangunans as b')->where('b.id','=',$id)
        ->join('alamats as a','b.id','=','a.id_bangunan')
        ->join('fotos as f','b.id','=','f.id_bangunan')
        ->join('fasilitas as fs','b.id','=','fs.id_bangunan')
        ->join('ketersediaan_kamars as kk','b.id','=','kk.id_bangunan')
        ->join('biaya_tambahans as bt','b.id','=','bt.id_bangunan')
        ->join('users as u','b.id_user','=','u.id')
        ->select('b.*','f.*','fs.*','kk.*','a.*','bt.*','u.nama as nama_user', 'u.grup','u.nomor_telepon')
        ->first();

        $this->record_log = RecordLog::where('id','=',$this->bangunan->id_record_log)->first();
        $this->log = json_decode($this->record_log->log);
        if(isset($this->log->bangunan->peraturan)) {
            $result_bangunan = [];
            $result_log = [];
            $this->bangunan->peraturan = json_decode($this->bangunan->peraturan);
            $this->log->bangunan->peraturan = json_decode($this->log->bangunan->peraturan);
            foreach($this->bangunan->peraturan as $index => $exist) {
                if($exist) {
                    $result_bangunan[] = $this->list_peraturan[$index];
                } 
            }
            foreach($this->log->bangunan->peraturan as $index => $exist) {
                if($exist) {
                    $result_log[] = $this->list_peraturan[$index];
                } 
            }
            $this->bangunan->peraturan = json_encode($result_bangunan);
            $this->log->bangunan->peraturan = json_encode($result_log);
        }
    }
    public function render()
    {
        return view('livewire.admin.cek-perubahan-data-detail');
    }
}
