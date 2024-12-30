<?php

namespace App\Http\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class Changepassword extends Component
{
    public $current_password;
    public $new_password;
    public $new_password_confirmation;

    protected $rules = [
        'current_password' => 'required',
        'new_password' => 'required|min:8|confirmed',
    ];


    public function changePassword()
    {
        // Validate the inputs
        $this->validate();
        // Check if the current password matches the stored password
        if (!Hash::check($this->current_password, Auth::user()->password))
        {
            throw ValidationException::withMessages([
                'current_password' => 'The current password is incorrect.',
            ]);
        }
        // Update the password
        Auth::user()->update([
            'password' => Hash::make($this->new_password),
        ]);
        // Reset the input fields
        $this->reset();
        //Success Message
        session()->flash('message', 'Congratulation! Password Changed Successfully.');
    }



    public function render()
    {
        return view('livewire.changepassword')->layout('admins.layouts.app');
    }
}