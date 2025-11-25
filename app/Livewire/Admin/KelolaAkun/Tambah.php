<?php

namespace App\Livewire\Admin\KelolaAkun;

use App\Helper\FrontendHelper;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;
use Livewire\Attributes\Title;

#[Title('Admin - Tambah Akun')]
class Tambah extends Component
{
    use FrontendHelper;
    public $nama;
    public $nomor_telepon;
    public $username;
    public $email;
    public $password;
    public $grup;
    public function tambah() 
    {
        try {
            $validated = $this->validate([
                'nama' => 'required',
                'nomor_telepon' => 'required|max:20',
                'username' => 'required',
                'email' => 'required|email|unique:users,email',
                'password' => 'required|min:6',
                'grup' => 'required|in:admin,overkos,pemilik_kos',
            ]);
            User::insert($validated);
            session()->flash('success','Berhasil menambahkan pengguna.');
            redirect()->route('admin.kelolaAkun');
            return;
        } catch (\Exception $error) {
            session()->flash('error',$error->getMessage());
            return;
        }
    }
    public function render()
    {
        return view('livewire.admin.kelola-akun.tambah');
    }
}
