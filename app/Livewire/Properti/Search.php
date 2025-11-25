<?php

namespace App\Livewire\Properti;

use App\Models\Bangunan;
use Illuminate\Support\Facades\Crypt;
use Livewire\Component;
use Livewire\Attributes\Url;
use Livewire\Attributes\Title;

#[Title('Kos - Cari Properti')]
class Search extends Component
{
    public $keyword ='';
    public $per_page = 4;
    public $page = 0;
    public $total_page;
    public $total_records;
    public $current_page;
    public $minimum_harga;
    public $maksimum_harga;
    #[Url]
    public $filter_harga;
    #[Url]
    public array $tipe = [];
    #[Url]
    public array $fasilitas = [];

    #[Url]
    public array $jenis = [];
    public function goto($page) 
    {
        $this->page = $page;
    }
    public function priceFilter() 
    {
        if($this->maksimum_harga && $this->minimum_harga && ($this->maksimum_harga > $this->minimum_harga)) {
            $this->filter_harga[0] = $this->minimum_harga;
            $this->filter_harga[1] = $this->maksimum_harga;
        }
    }
    public function nextPage() 
    {
        if($this->current_page < ($this->total_page)) {
            $this->page++;
        }
    }
    public function prevPage() 
    {
        if($this->current_page > 1) {
            $this->page--;
        }
    }
    public function render()
    {
        if(empty($this->keyword)) {
            $this->keyword = request()->query('keyword');
        }
        // dd($this->keyword);
        $bangunan_query = Bangunan::query()
        ->whereRaw("LOWER(nama) LIKE '%".$this->keyword."%'")
        ->where('status','=','diterima');
        if(!empty($this->jenis)) {
            $bangunan_query->whereIn('jenis',$this->jenis);
        }
        if(!empty($this->tipe)) {
            $bangunan_query->whereIn('tipe',$this->tipe);
        }
        if(!empty($this->fasilitas)) {
            $fasilitas = $this->fasilitas;
            $bangunan_query->whereHas('fasilitas', function ($q) use ($fasilitas) {
                foreach ($fasilitas as $kolom) {
                    $q->where($kolom, true);
                }
            });
        }
        if(!empty($this->filter_harga)) {
            $bangunan_query->whereBetween('harga', $this->filter_harga);
        }
        $bangunans = $bangunan_query->with(['fasilitas', 'foto','ketersediaan_kamar'])->paginate($this->per_page,page:$this->page);
        $this->current_page = $bangunans->currentPage();
        $this->total_page = $bangunans->lastPage();
        $this->total_records = $bangunans->total();
        return view('livewire.properti.search',[
            'bangunans' => $bangunans->items()
        ]);
    }
}
