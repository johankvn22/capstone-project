<?php

namespace App\Livewire\Admin\KelolaAkun;

use App\Helper\FrontendHelper;
use App\Models\User;
use Illuminate\Support\Facades\Crypt;
use Livewire\Component;
use Livewire\Attributes\Title;

#[Title('Admin - Edit Akun')]
class Edit extends Component
{
    use FrontendHelper;
    public $id;
    public $nama;
    public $nomor_telepon;
    public $username;
    public $email;
    public $password;
    public $grup;
    public function update() 
    {
        try {
            $validated = $this->validate([
                'nama' => 'required',
                'nomor_telepon' => 'required|max:20',
                'username' => 'required',
                'email' => 'required|email|unique:users,email,' . $this->id,
                'password' => 'required|min:6',
                'grup' => 'required|in:admin,overkos,pemilik_kos',
            ]);
            User::where('id','=',$this->id)->update($validated);
            session()->flash('success','Berhasil memperbarui pengguna');
            redirect()->route('admin.kelolaAkun');
            return;
        } catch (\Exception $error) {
            session()->flash('error',$error->getMessage());
            return;
        }
    }
    public function mount() 
    {
        $id = Crypt::decrypt(request()->query('id'));
        $user = User::find($id);
        $this->id = $user->id;
        $this->nama = $user->nama;
        $this->nomor_telepon = $user->nomor_telepon;
        $this->username = $user->username;
        $this->email = $user->email;
        $this->password = $user->password;
        $this->grup = $user->grup;
    }
    public function render()
    {
        return view('livewire.admin.kelola-akun.edit');
    }
}
