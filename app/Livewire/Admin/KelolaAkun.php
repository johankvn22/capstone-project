<?php

namespace App\Livewire\Admin;

use App\Helper\FrontendHelper;
use App\Models\User;
use Livewire\Component;
use Livewire\Attributes\Title;

#[Title('Admin - Kelola Akun')]
class KelolaAkun extends Component
{
    use FrontendHelper;
    public $id_remove;
    public $remove_pop_up = false;
    public function showRemoveAkunPopUp($cond, $id = null) 
    {
        if($cond) {
            $this->id_remove = $id;
        }
        $this->remove_pop_up = $cond;
    }
    public function remove() 
    {
        try {
            User::where('id','=',$this->id_remove)->delete();
            $this->remove_pop_up = false;
            session()->flash('success','Berhasil menghapus pengguna.');
            return;
        } catch (\Exception $error) {
            session()->flash('error',$error->getMessage());
            return;
        }
    }
    public function render()
    {
        $users = User::all();
        return view('livewire.admin.kelola-akun',[
            'users' => $users
        ]);
    }
}
