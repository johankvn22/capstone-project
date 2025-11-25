<?php

namespace App\Livewire\Admin;

use App\Helper\FrontendHelper;
use App\Models\Bangunan;
use Livewire\Component;
use Livewire\Attributes\Title;

#[Title('Admin - Cek Validasi Data')]
class CekValidasiData extends Component
{
    use FrontendHelper;
    public $search = '';
    public string $status = 'pending';

    public function changeStatus($status) 
    {
        $this->status = $status;
    }
    public function render()
    {
        $bangunans = Bangunan::where('status','=',$this->status)
        ->where(function ($query) {
            $query->where('nama', 'like', '%' . $this->search . '%')
                
                ->orWhereHas('user', function ($query) {
                    $query->where('nama', 'like', '%' . $this->search . '%');
                });
        })->with(['user'])->get();
        return view('livewire.admin.cek-validasi-data',[
            'bangunans' => $bangunans
        ]);
    }
}
