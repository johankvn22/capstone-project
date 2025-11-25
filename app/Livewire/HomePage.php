<?php

namespace App\Livewire;

use App\Helper\FrontendHelper;
use App\Models\Bangunan;
use Livewire\Component;

class HomePage extends Component
{
    use FrontendHelper;
    public $per_page = 3;
    public $is_limited;
    public $is_less = true;
    // public $search = '';
    // public function attemptSearch() 
    // {
    //     return redirect()->route('search',['keyword' => $this->search]);
    // }
    public function redirectSearch() 
    {
        return redirect()->route('search');
    }
    public function paginationToggle() 
    {
        $this->is_less = !$this->is_less;
    }
    public function mount() 
    {
        $this->is_limited = Bangunan::count() > $this->per_page;
    }
    public function render()
    {
        if($this->is_less) {
            $bangunans = Bangunan::with(['fasilitas', 'foto','ketersediaan_kamar'])->where('status','=','diterima')->limit($this->per_page)->get();
        } else {
            $bangunans = Bangunan::with(['fasilitas', 'foto','ketersediaan_kamar'])->where('status','=','diterima')->get();
        }
        $bangunan_rekoms = Bangunan::where('kategori','=','rekomendasi')->where('status','=','diterima')->with(['fasilitas', 'foto'])->get();
        return view('livewire.home-page',[
            'bangunans' => $bangunans,
            'bangunan_rekoms' => $bangunan_rekoms
        ]);
    }
}
