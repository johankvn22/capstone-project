<?php

namespace App\Livewire\Admin;

use App\Helper\FrontendHelper;
use App\Models\Bangunan;
use Livewire\Component;
use Livewire\Attributes\Title;

#[Title('Admin - Cek Perubahan Data')]
class CekPerubahanData extends Component
{
    use FrontendHelper;
    public $search = '';
    public $checked = 0;

    public function check($cond) 
    {
        $this->checked = $cond;
    }
    public function render()
    {
        $bangunan_query = Bangunan::
        where(function ($query) {
            $query->where('nama', 'like', '%' . $this->search . '%')
                ->orWhereHas('user', function ($query) {
                    $query->where('nama', 'like', '%' . $this->search . '%');
                });
        })->whereNot('status','ditolak')
        ->whereHas('record_log', function ($query) {
            $query->where('is_checked', '=', $this->checked);
        });
        $bangunans = $bangunan_query->with(['user', 'record_log'])
        ->get();
        return view('livewire.admin.cek-perubahan-data',[
            'bangunans' => $bangunans
        ]);
    }
}
