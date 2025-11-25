<?php

namespace App\Livewire\Overkos;

use App\Helper\FrontendHelper;
use App\Models\Alamat;
use App\Models\Bangunan;
use App\Models\BiayaTambahan;
use App\Models\Fasilitas;
use App\Models\Foto;
use App\Models\KetersediaanKamar;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\Attributes\Title;
use Livewire\WithFileUploads;

#[Title('Kos - Tambah Properti')]
class TambahProperti extends Component
{
    use WithFileUploads, FrontendHelper;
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
    public function add() 
    {
        try {
            $this->validate([
                'nama' => 'required',
                'jenis' => 'required|in:kos,apartemen,kontrakan',
                'tipe' => 'required|in:putra,putri,campur',
                'deskripsi' => 'required',
                'peraturan' => 'required|array',
                'lokasi' => 'required|max:100',
                'deskripsi_alamat' => 'required|max:100',
                'bangunan_depan' => 'required|mimes:jpg,png',
                'tampilan_dalam' => 'required|mimes:jpg,png',
                'tampak_jalan' => 'required|mimes:jpg,png',
                'depan_kamar' => 'required|mimes:jpg,png',
                'dalam_kamar' => 'required|mimes:jpg,png',
                'kamar_mandi' => 'required|mimes:jpg,png',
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
                'jumlah_total_kamar' => 'required|integer',
                'jumlah_kamar_tersedia' => 'required|integer|lte:jumlah_total_kamar',
                'panjang' => 'required|integer',
                'lebar' => 'required|integer',
                'harga' => 'required|integer',
                'is_nego' => 'nullable|boolean',
                'biaya_listrik' => 'nullable|boolean',
                'biaya_air' => 'nullable|boolean',
                'biaya_wifi' => 'nullable|boolean',
            ]);

            DB::beginTransaction();

            foreach (range(0, count($this->list_peraturan) - 1) as $index) {
                $peraturan[$index] = $this->peraturan[$index] ?? false;
            }

            $bangunan = new Bangunan([
                'id_user' => auth()->user()->id,
                'nama' => $this->nama,
                'jenis' => $this->jenis,
                'tipe' => $this->tipe,
                'deskripsi' => $this->deskripsi,
                'peraturan' => json_encode($peraturan),
                'harga' => $this->harga,
                'is_nego' => $this->is_nego ?? false,
            ]);
            if(auth()->user()->grup == 'overkos') {
                $bangunan->is_overkos = true;
            }
            $bangunan->save();
            
            Alamat::insert([
                'id_bangunan' => $bangunan->id,
                'lokasi' => $this->lokasi,
                'deskripsi_alamat' => $this->deskripsi_alamat,
            ]);

            $unique = uniqid();
            $this->bangunan_depan->storeAs('bangunan_depans', $unique . '_bangunan_depan.' . $this->bangunan_depan->getClientOriginalExtension(),'public');
            $this->tampilan_dalam->storeAs('tampilan_dalams', $unique . '_tampilan_dalam.' . $this->tampilan_dalam->getClientOriginalExtension(),'public');
            $this->tampak_jalan->storeAs('tampak_jalans', $unique . '_tampak_jalan.' . $this->tampak_jalan->getClientOriginalExtension(),'public');
            $this->depan_kamar->storeAs('depan_kamars', $unique . '_depan_kamar.' . $this->depan_kamar->getClientOriginalExtension(),'public');
            $this->dalam_kamar->storeAs('dalam_kamars', $unique . '_dalam_kamar.' . $this->dalam_kamar->getClientOriginalExtension(),'public');
            $this->kamar_mandi->storeAs('kamar_mandis', $unique . '_kamar_mandi.' . $this->kamar_mandi->getClientOriginalExtension(),'public');
            
            $foto = Foto::create([
                'id_bangunan' => $bangunan->id,
                'bangunan_depan' => $unique . '_bangunan_depan.' . $this->bangunan_depan->getClientOriginalExtension(),
                'tampilan_dalam' => $unique . '_tampilan_dalam.' . $this->tampilan_dalam->getClientOriginalExtension(),
                'tampak_jalan' => $unique . '_tampak_jalan.' . $this->tampak_jalan->getClientOriginalExtension(),
                'depan_kamar' => $unique . '_depan_kamar.' . $this->depan_kamar->getClientOriginalExtension(),
                'dalam_kamar' => $unique . '_dalam_kamar.' . $this->dalam_kamar->getClientOriginalExtension(),
                'kamar_mandi' => $unique . '_kamar_mandi.' . $this->kamar_mandi->getClientOriginalExtension(),
            ]);

            if($this->foto_lainnya) {
                $this->foto_lainnya->storeAs('foto_lainnyas', $unique . '_foto_lainnya.' . $this->foto_lainnya->getClientOriginalExtension(),'public');
                $foto->foto_lainnya = $unique . '_foto_lainnya.' . $this->foto_lainnya->getClientOriginalExtension();
                $foto->save();
            }

            Fasilitas::insert([
                'id_bangunan' => $bangunan->id,
                'penjaga_kos' => $this->penjaga_kos ?? false,
                'ruang_tamu' => $this->ruang_tamu ?? false,
                'dapur' => $this->dapur ?? false,
                'kulkas' => $this->kulkas ?? false,
                'dispenser' => $this->dispenser ?? false,
                'cctv' => $this->cctv ?? false,
                'jemuran' => $this->jemuran ?? false,
                'balkon' => $this->balkon ?? false,
                'wifi' => $this->wifi ?? false,
                'ac' => $this->ac ?? false,
                'kasur' => $this->kasur ?? false,
                'lemari_baju' => $this->lemari_baju ?? false,
                'meja' => $this->meja ?? false,
                'kursi' => $this->kursi ?? false,
            ]);
            
            KetersediaanKamar::insert([
                'id_bangunan' => $bangunan->id,
                'jumlah_total_kamar' => $this->jumlah_total_kamar,
                'jumlah_kamar_tersedia' => $this->jumlah_kamar_tersedia,
                'panjang' => $this->panjang,
                'lebar' => $this->lebar,
            ]);

            BiayaTambahan::insert([
                'id_bangunan' => $bangunan->id,
                'biaya_listrik' => $this->biaya_listrik ?? false,
                'biaya_air' => $this->biaya_air ?? false,
                'biaya_wifi' => $this->biaya_wifi ?? false,
            ]);

            DB::commit();

            session()->flash('success','Berhasil menambahkan properti.');
            redirect()->route('overkos.kelolaProperti');
            return;

        } catch(\Exception $error) {
            DB::rollBack();
            session()->flash('error',$error->getMessage());
            return;
        }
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
    public function mount() 
    {
        if(auth()->user()->grup == 'overkos') {
            $this->jumlah_kamar_tersedia = 1;
            $this->jumlah_total_kamar = 1;
        }
    }
    public function render()
    {
        return view('livewire.overkos.tambah-properti');
    }
}
