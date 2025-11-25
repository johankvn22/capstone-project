<?php

namespace App\Livewire\Overkos;

use App\Helper\FrontendHelper;
use App\Models\Bangunan;
use Illuminate\Support\Facades\Crypt;
use Livewire\Component;
use Livewire\Attributes\Title;
use Livewire\WithPagination;

#[Title('Kos - Kelola Properti')]
class KelolaProperti extends Component
{
    use FrontendHelper, WithPagination;
    public $search = '';
    public $id_remove;
    public $remove_pop_up = false;
    public function showRemovePropertiPopUp($cond, $id = null) 
    {
        if($cond) {
            $this->id_remove = $id;
        }
        $this->remove_pop_up = $cond;
    }
    public function remove() 
    {
        try {
            $decryptedId = Crypt::decrypt($this->id_remove);
            Bangunan::where('id','=',$decryptedId)->delete();
            
            $this->remove_pop_up = false;
            session()->flash('success','Berhasil menghapus properti.');
            return;
        } catch(\Exception $error) {
            session()->flash('error',$error->getMessage());
            return;
        }
    }
    public function render()
    {
        $bangunans = Bangunan::where('nama', 'like', '%' . $this->search . '%')
        ->where('id_user','=',auth()->user()->id)
        ->where('status','=','diterima')
        ->get(['id','nama']);
        return view('livewire.overkos.kelola-properti',[
            'bangunans' => $bangunans
        ]);
    }
}
