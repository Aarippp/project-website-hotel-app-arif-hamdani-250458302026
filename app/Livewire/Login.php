<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Auth;

class Login extends Component
{

    #[Layout('components.layouts.auth')]

    public $email;
    public $password;
    public function render()
    {
        return view('livewire.login');
    }

    public function login()
    {
        if(Auth::attempt([
            'email' => $this->email, 
            'password' => $this->password
        ])){   
            return $this->redirect('/dashboard', navigate: true);
        }

        return $this->redirect('/login', navigate: true);
    }
}
