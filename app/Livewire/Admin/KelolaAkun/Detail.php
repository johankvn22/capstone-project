<?php

namespace App\Livewire\Admin\KelolaAkun;

use App\Models\User;
use Illuminate\Support\Facades\Crypt;
use Livewire\Component;
use Livewire\Attributes\Title;

#[Title('Admin - Detail Akun')]
class Detail extends Component
{
    public $nama;
    public $nomor_telepon;
    public $username;
    public $email;
    public $password;
    public $grup;
    public function mount() 
    {
        $id = Crypt::decrypt(request()->query('id'));
        $user = User::find($id);
        $this->nama = $user->nama;
        $this->nomor_telepon = $user->nomor_telepon;
        $this->username = $user->username;
        $this->email = $user->email;
        $this->password = $user->password;
        $this->grup = $user->grup;
    }
    public function render()
    {
        return view('livewire.admin.kelola-akun.detail');
    }
}
