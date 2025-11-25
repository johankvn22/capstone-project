<?php

namespace App\Livewire\Auth;

use App\Helper\FrontendHelper;
use App\Models\User;
use Illuminate\Validation\ValidationException;
use Livewire\Component;
use Livewire\Attributes\Title;
use Illuminate\View\View;

#[Title('Login')]
class LoginPage extends Component
{
    use FrontendHelper;
    public string $email;
    public string $password;
    public function login()
    {
        try {
            $this->validate([
                'email' => 'required|email',
                'password' => 'required',
            ]);
            $user = User::where('email', $this->email)->first();

            if($user && $user->password == $this->password) {
                auth()->login($user);
                switch (auth()->user()->grup) {
                    case 'overkos':
                        return redirect()->route('overkos.dashboard');
                    case 'pemilik_kos':
                        return redirect()->route('overkos.dashboard');
                    case 'admin':
                        return redirect()->route('admin.dashboard');
                    default:
                        break;
                }
                return redirect()->intended();
            }
            
            session()->flash('error','Invalid credentials.');
            return;
        } catch (\Exception $error) {
            if ($error instanceof ValidationException) {
                session()->flash('error',$error->getMessage());
            } else {
                session()->flash('error','Something went wrong.');
            }
        }
    }
    public function render(): View
    {
        return view('livewire.auth.login-page');
    }
}
