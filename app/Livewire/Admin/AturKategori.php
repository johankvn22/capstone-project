<?php

namespace App\Livewire\Admin;

use App\Helper\FrontendHelper;
use App\Models\Bangunan;
use Livewire\Component;
use Livewire\Attributes\Title;

#[Title('Admin - Atur Kategori')]
class AturKategori extends Component
{
    use FrontendHelper;
    public $search = '';
    public $id_update;
    public $update_pop_up;
    public function showUpdateKategoriPopUp($id, $kategori) 
    {
        if($kategori) {
            $this->id_update = $id;
        }
        $this->update_pop_up = $kategori;
    }
    public function closeUpdateKategoriPopUp() 
    {
        $this->update_pop_up = null;
    }
    public function update() 
    {
        try {
            Bangunan::where('id','=',$this->id_update)->update([
                'kategori' => $this->update_pop_up
            ]);
            $this->closeUpdateKategoriPopUp();
            session()->flash('success','Berhasil memperbarui kategori.');
            return;
        } catch (\Exception $error) {
            session()->flash('error',$error->getMessage());
            return;
        }
    }
    public function render()
    {
        $bangunans = Bangunan::where(function ($query) {
            $query
            ->where('nama', 'like', '%' . $this->search . '%')
                ->orWhereHas('user', function ($query) {
                    $query->where('nama', 'like', '%' . $this->search . '%');
                });
        })
        ->whereNot('status', 'ditolak')
        ->with('user')->get();
        return view('livewire.admin.atur-kategori',[
            'bangunans' => $bangunans
        ]);
    }
}
