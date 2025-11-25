<?php

namespace App\Livewire\Overkos;

use App\Helper\FrontendHelper;
use App\Models\Alamat;
use App\Models\Bangunan;
use App\Models\BiayaTambahan;
use App\Models\Fasilitas;
use App\Models\Foto;
use App\Models\KetersediaanKamar;
use App\Models\RecordLog;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\WithFileUploads;

#[Title('Kos - Detail Kelola Properti')]
class KelolaPropertiEdit extends Component
{
    use WithFileUploads, FrontendHelper;

    // bangunan
    public string $nama;
    public string $jenis;
    public string $tipe;
    public string $deskripsi;
    public array $peraturan = [];

    // alamat
    public string $lokasi;
    public string $deskripsi_alamat;

    // foto
    public $bangunan_depan;
    public $tampilan_dalam;
    public $tampak_jalan;
    public $depan_kamar;
    public $dalam_kamar;
    public $kamar_mandi;
    public $foto_lainnya;
    public $existing_bangunan_depan;
    public $existing_tampilan_dalam;
    public $existing_tampak_jalan;
    public $existing_depan_kamar;
    public $existing_dalam_kamar;
    public $existing_kamar_mandi;
    public $existing_foto_lainnya;
    
    // fasilitas
    public bool $penjaga_kos;
    public bool $ruang_tamu;
    public bool $dapur;
    public bool $kulkas;
    public bool $dispenser;
    public bool $cctv;
    public bool $jemuran;
    public bool $balkon;
    public bool $wifi;
    public bool $ac;
    public bool $kasur;
    public bool $lemari_baju;
    public bool $meja;
    public bool $kursi;
    
    // ketersediaan kamar
    public int $jumlah_total_kamar;
    public int $jumlah_kamar_tersedia;
    public int $panjang;
    public int $lebar;

    // harga
    public int $harga;
    public bool $is_nego;
    public bool $biaya_listrik;
    public bool $biaya_air;
    public bool $biaya_wifi;


    public int $page = 1;
    public string $id_bangunan;
    public array $record_logs = [];

    public function update() 
    {
        try {
            $this->validate([
                'nama' => 'nullable',
                'jenis' => 'nullable|in:kos,apartemen,kontrakan',
                'tipe' => 'nullable|in:putra,putri,campur',
                'deskripsi' => 'nullable',
                'peraturan' => 'nullable|array',
                'lokasi' => 'nullable',
                'deskripsi_alamat' => 'nullable|max:100',
                'bangunan_depan' => 'nullable|mimes:jpg,png',
                'tampilan_dalam' => 'nullable|mimes:jpg,png',
                'tampak_jalan' => 'nullable|mimes:jpg,png',
                'depan_kamar' => 'nullable|mimes:jpg,png',
                'dalam_kamar' => 'nullable|mimes:jpg,png',
                'kamar_mandi' => 'nullable|mimes:jpg,png',
                'foto_lainnya' => 'nullable|mimes:jpg,png',
                'penjaga_kos' => 'nullable|boolean',
                'ruang_tamu' => 'nullable|boolean',
                'dapur' => 'nullable|boolean',
                'kulkas' => 'nullable|boolean',
                'dispenser' => 'nullable|boolean',
                'cctv' => 'nullable|boolean',
                'jemuran' => 'nullable|boolean',
                'balkon' => 'nullable|boolean',
                'wifi' => 'nullable|boolean',
                'ac' => 'nullable|boolean',
                'kasur' => 'nullable|boolean',
                'lemari_baju' => 'nullable|boolean',
                'meja' => 'nullable|boolean',
                'kursi' => 'nullable|boolean',
                'jumlah_total_kamar' => 'nullable|integer',
                'jumlah_kamar_tersedia' => 'nullable|integer',
                'panjang' => 'nullable|integer',
                'lebar' => 'nullable|integer',
                'harga' => 'nullable|integer',
                'is_nego' => 'nullable|boolean',
                'biaya_listrik' => 'nullable|boolean',
                'biaya_air' => 'nullable|boolean',
                'biaya_wifi' => 'nullable|boolean',
            ]);

            DB::beginTransaction();

            // bangunan
            $bangunan = Bangunan::find($this->id_bangunan);
            
            // alamat
            $alamat = Alamat::where('id_bangunan',$this->id_bangunan)->first();
            if($alamat->lokasi !== $this->lokasi) {
                $this->record_logs['alamat']['lokasi'] = $alamat->lokasi;
                $alamat->lokasi = $this->lokasi;
            }
            if($alamat->deskripsi_alamat !== $this->deskripsi_alamat) {
                $this->record_logs['alamat']['deskripsi_alamat'] = $alamat->deskripsi_alamat;
                $alamat->deskripsi_alamat = $this->deskripsi_alamat;
            }
            $alamat->save();
            
            // foto
            $foto = Foto::where('id_bangunan', $this->id_bangunan)->first();
            $unique = uniqid();
            if($this->bangunan_depan) {
                $this->record_logs['foto']['bangunan_depan'] = $foto->bangunan_depan;
                $this->bangunan_depan->storeAs('bangunan_depans', $unique . '_bangunan_depan.' . $this->bangunan_depan->getClientOriginalExtension(),'public');
                $foto->bangunan_depan = $unique . '_bangunan_depan.' . $this->bangunan_depan->getClientOriginalExtension();
            }
            if($this->tampilan_dalam) {
                $this->record_logs['foto']['tampilan_dalam'] = $foto->tampilan_dalam;
                $this->tampilan_dalam->storeAs('tampilan_dalams', $unique . '_tampilan_dalam.' . $this->tampilan_dalam->getClientOriginalExtension(),'public');
                $foto->tampilan_dalam = $unique . '_tampilan_dalam.' . $this->tampilan_dalam->getClientOriginalExtension();
            }
            if($this->tampak_jalan) {
                $this->record_logs['foto']['tampak_jalan'] = $foto->tampak_jalan;
                $this->tampak_jalan->storeAs('tampak_jalans', $unique . '_tampak_jalan.' . $this->tampak_jalan->getClientOriginalExtension(),'public');
                $foto->tampak_jalan = $unique . '_tampak_jalan.' . $this->tampak_jalan->getClientOriginalExtension();
            }
            if($this->depan_kamar) {
                $this->depan_kamar->storeAs('depan_kamars', $unique . '_depan_kamar.' . $this->depan_kamar->getClientOriginalExtension(),'public');
                $this->record_logs['foto']['depan_kamar'] = $foto->depan_kamar;
                $foto->depan_kamar = $unique . '_depan_kamar.' . $this->depan_kamar->getClientOriginalExtension();
            }
            if($this->dalam_kamar) {
                $this->dalam_kamar->storeAs('dalam_kamars', $unique . '_dalam_kamar.' . $this->dalam_kamar->getClientOriginalExtension(),'public');
                $this->record_logs['foto']['dalam_kamar'] = $foto->dalam_kamar;
                $foto->dalam_kamar = $unique . '_dalam_kamar.' . $this->dalam_kamar->getClientOriginalExtension();
            }
            if($this->kamar_mandi) {
                $this->record_logs['foto']['kamar_mandi'] = $foto->kamar_mandi;
                $this->kamar_mandi->storeAs('kamar_mandis', $unique . '_kamar_mandi.' . $this->kamar_mandi->getClientOriginalExtension(),'public');
                $foto->kamar_mandi = $unique . '_kamar_mandi.' . $this->kamar_mandi->getClientOriginalExtension();
            }
            if($this->foto_lainnya) {
                $this->record_logs['foto']['foto_lainnya'] = $foto->foto_lainnya;
                $this->foto_lainnya->storeAs('foto_lainnyas', $unique . '_foto_lainnya.' . $this->foto_lainnya->getClientOriginalExtension(),'public');
                $foto->foto_lainnya = $unique . '_foto_lainnya.' . $this->foto_lainnya->getClientOriginalExtension();
            }
            $foto->save();
            
            // fasilitas
            $fasilitas = Fasilitas::where('id_bangunan',$this->id_bangunan)->first();
            if((bool) $fasilitas->penjaga_kos !== $this->penjaga_kos) {
                $this->record_logs['fasilitas']['penjaga_kos'] = (bool) $fasilitas->penjaga_kos;
                $fasilitas->penjaga_kos = $this->penjaga_kos;
            }
            if((bool) $fasilitas->ruang_tamu !== $this->ruang_tamu) {
                $this->record_logs['fasilitas']['ruang_tamu'] = (bool) $fasilitas->ruang_tamu;
                $fasilitas->ruang_tamu = $this->ruang_tamu;
            }
            if((bool) $fasilitas->dapur !== $this->dapur) {
                $this->record_logs['fasilitas']['dapur'] = (bool) $fasilitas->dapur;
                $fasilitas->dapur = $this->dapur;
            }
            if((bool) $fasilitas->kulkas !== $this->kulkas) {
                $this->record_logs['fasilitas']['kulkas'] = (bool) $fasilitas->kulkas;
                $fasilitas->kulkas = $this->kulkas;
            }
            if((bool) $fasilitas->dispenser !== $this->dispenser) {
                $this->record_logs['fasilitas']['dispenser'] = (bool) $fasilitas->dispenser;
                $fasilitas->dispenser = $this->dispenser;
            }
            if((bool) $fasilitas->cctv !== $this->cctv) {
                $this->record_logs['fasilitas']['cctv'] = (bool) $fasilitas->cctv;
                $fasilitas->cctv = $this->cctv;
            }
            if((bool) $fasilitas->jemuran !== $this->jemuran) {
                $this->record_logs['fasilitas']['jemuran'] = (bool) $fasilitas->jemuran;
                $fasilitas->jemuran = $this->jemuran;
            }
            if((bool) $fasilitas->balkon !== $this->balkon) {
                $this->record_logs['fasilitas']['balkon'] = (bool) $fasilitas->balkon;
                $fasilitas->balkon = $this->balkon;
            }
            if((bool) $fasilitas->wifi !== $this->wifi) {
                $this->record_logs['fasilitas']['wifi'] = (bool) $fasilitas->wifi;
                $fasilitas->wifi = $this->wifi;
            }
            if((bool) $fasilitas->ac !== $this->ac) {
                $this->record_logs['fasilitas']['ac'] = (bool) $fasilitas->ac;
                $fasilitas->ac = $this->ac;
            }
            if((bool) $fasilitas->lemari_baju !== $this->lemari_baju) {
                $this->record_logs['fasilitas']['lemari_baju'] = (bool) $fasilitas->lemari_baju;
                $fasilitas->lemari_baju = $this->lemari_baju;
            }
            if((bool) $fasilitas->kasur !== $this->kasur) {
                $this->record_logs['fasilitas']['kasur'] = (bool) $fasilitas->kasur;
                $fasilitas->kasur = $this->kasur;
            }
            if((bool) $fasilitas->meja !== $this->meja) {
                $this->record_logs['fasilitas']['meja'] = (bool) $fasilitas->meja;
                $fasilitas->meja = $this->meja;
            }
            if((bool) $fasilitas->kursi !== $this->kursi) {
                $this->record_logs['fasilitas']['kursi'] = (bool) $fasilitas->kursi;
                $fasilitas->kursi = $this->kursi;
            }
            $fasilitas->save();
            
            // ketersediaan kamar
            $ketersediaan_kamar = KetersediaanKamar::where('id_bangunan',$this->id_bangunan)->first();
            if($ketersediaan_kamar->jumlah_total_kamar !== $this->jumlah_total_kamar) {
                $this->record_logs['ketersediaan_kamar']['jumlah_total_kamar'] = $ketersediaan_kamar->jumlah_total_kamar;
                $ketersediaan_kamar->jumlah_total_kamar = $this->jumlah_total_kamar;
            }
            if($ketersediaan_kamar->jumlah_kamar_tersedia !== $this->jumlah_kamar_tersedia) {
                $this->record_logs['ketersediaan_kamar']['jumlah_kamar_tersedia'] = $ketersediaan_kamar->jumlah_kamar_tersedia;
                $ketersediaan_kamar->jumlah_kamar_tersedia = $this->jumlah_kamar_tersedia;
            }
            if($ketersediaan_kamar->panjang !== $this->panjang) {
                $this->record_logs['ketersediaan_kamar']['panjang'] = $ketersediaan_kamar->panjang;
                $ketersediaan_kamar->panjang = $this->panjang;
            }
            if($ketersediaan_kamar->lebar !== $this->lebar) {
                $this->record_logs['ketersediaan_kamar']['lebar'] = $ketersediaan_kamar->lebar;
                $ketersediaan_kamar->lebar = $this->lebar;
            }
            $ketersediaan_kamar->save();
            
            // biaya tambahan
            $biaya_tambahan = BiayaTambahan::where('id_bangunan',$this->id_bangunan)->first();
            if((bool) $biaya_tambahan->biaya_listrik !== $this->biaya_listrik) {
                $this->record_logs['biaya_tambahan']['biaya_listrik'] = (bool) $biaya_tambahan->biaya_listrik;
                $biaya_tambahan->biaya_listrik = $this->biaya_listrik;
            }
            if((bool) $biaya_tambahan->biaya_air !== $this->biaya_air) {
                $this->record_logs['biaya_tambahan']['biaya_air'] = (bool) $biaya_tambahan->biaya_air;
                $biaya_tambahan->biaya_air = $this->biaya_air;
            }
            if((bool) $biaya_tambahan->biaya_wifi !== $this->biaya_wifi) {
                $this->record_logs['biaya_tambahan']['biaya_wifi'] = (bool) $biaya_tambahan->biaya_wifi;
                $biaya_tambahan->biaya_wifi = $this->biaya_wifi;
            }
            $biaya_tambahan->save();

            if($bangunan->nama !== $this->nama) {
                $this->record_logs['bangunan']['nama'] = $bangunan->nama;
                $bangunan->nama = $this->nama;
            }
            if($bangunan->jenis !== $this->jenis) {
                $this->record_logs['bangunan']['jenis'] = $bangunan->jenis;
                $bangunan->jenis = $this->jenis;
            }
            if($bangunan->tipe !== $this->tipe) {
                $this->record_logs['bangunan']['tipe'] = $bangunan->tipe;
                $bangunan->tipe = $this->tipe;
            }
            if($bangunan->deskripsi !== $this->deskripsi) {
                $this->record_logs['bangunan']['deskripsi'] = $bangunan->deskripsi;
                $bangunan->deskripsi = $this->deskripsi;
            }
            $peraturan = json_encode($this->peraturan);
            if($bangunan->peraturan !== $peraturan) {
                $this->record_logs['bangunan']['peraturan'] = $bangunan->peraturan;
                $bangunan->peraturan = $peraturan;
            }
            if((bool) $bangunan->is_nego !== $this->is_nego) {
                $this->record_logs['bangunan']['is_nego'] = (bool) $bangunan->is_nego;
                $bangunan->is_nego = $this->is_nego;
            }
            
            $record_log = RecordLog::create([
                'log' => json_encode($this->record_logs)
            ]);
            
            $bangunan->id_record_log = $record_log->id;
            $bangunan->save();

            DB::commit();

            session()->flash('success','Berhasil memperbarui properti.');
            redirect()->route('overkos.kelolaProperti');
            return;

        } catch(\Exception $error) {
            DB::rollBack();
            session()->flash('error',$error->getMessage());
            return;
        }
    }

    public function mount() 
    {
        $encrypted_id = request()->query('id');
        $this->id_bangunan = Crypt::decrypt($encrypted_id);
        $bangunan = Bangunan::find($this->id_bangunan);
        $alamat = Alamat::where('id_bangunan',$this->id_bangunan)->first();
        $foto = Foto::where('id_bangunan',$this->id_bangunan)->first();
        $fasilitas = Fasilitas::where('id_bangunan',$this->id_bangunan)->first();
        $ketersediaan_kamar = KetersediaanKamar::where('id_bangunan',$this->id_bangunan)->first();
        $biaya_tambahan = BiayaTambahan::where('id_bangunan',$this->id_bangunan)->first();

        // bangunan
        $this->nama = $bangunan->nama;
        $this->jenis = $bangunan->jenis;
        $this->tipe = $bangunan->tipe;
        $this->deskripsi = $bangunan->deskripsi;
        $this->peraturan = (array) json_decode($bangunan->peraturan);
        $this->harga = $bangunan->harga;
        $this->is_nego = $bangunan->is_nego;

        // alamat
        $this->lokasi = $alamat->lokasi;
        $this->deskripsi_alamat = $alamat->deskripsi_alamat;

        // foto
        $this->existing_bangunan_depan = $foto->bangunan_depan;
        $this->existing_tampilan_dalam = $foto->tampilan_dalam;
        $this->existing_tampak_jalan = $foto->tampak_jalan;
        $this->existing_depan_kamar = $foto->depan_kamar;
        $this->existing_dalam_kamar = $foto->dalam_kamar;
        $this->existing_kamar_mandi = $foto->kamar_mandi;
        $this->existing_foto_lainnya = $foto->foto_lainnya;
    
        // fasilitas
        $this->penjaga_kos = $fasilitas->penjaga_kos;
        $this->ruang_tamu = $fasilitas->ruang_tamu;
        $this->dapur = $fasilitas->dapur;
        $this->kulkas = $fasilitas->kulkas;
        $this->dispenser = $fasilitas->dispenser;
        $this->cctv = $fasilitas->cctv;
        $this->jemuran = $fasilitas->jemuran;
        $this->balkon = $fasilitas->balkon;
        $this->wifi = $fasilitas->wifi;
        $this->ac = $fasilitas->ac;
        $this->kasur = $fasilitas->kasur;
        $this->lemari_baju = $fasilitas->lemari_baju;
        $this->meja = $fasilitas->meja;
        $this->kursi = $fasilitas->kursi;
    
        // ketersediaan kamar
        $this->jumlah_total_kamar = $ketersediaan_kamar->jumlah_total_kamar;
        $this->jumlah_kamar_tersedia = $ketersediaan_kamar->jumlah_kamar_tersedia;
        $this->panjang = $ketersediaan_kamar->panjang;
        $this->lebar = $ketersediaan_kamar->lebar;

        // biaya tambahan
        $this->biaya_listrik = $biaya_tambahan->biaya_listrik;
        $this->biaya_air = $biaya_tambahan->biaya_air;
        $this->biaya_wifi = $biaya_tambahan->biaya_wifi;
    }
    public function render()
    {
        return view('livewire.overkos.kelola-properti-edit');
    }
    public function nextPage() 
    {
        if ($this->page < 6) {
            $this->page++;
        }
        return;
    }
    public function prevPage() 
    {
        if ($this->page > 1) {
            $this->page--;
        }
        return;
    }
}
