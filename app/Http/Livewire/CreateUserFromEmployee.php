<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Employee;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class CreateUserFromEmployee extends Component
{
    public $employees;
    public $roles;
    public $selectedEmployee = null;
    public $selectedRole = null;
    public $password;
    public $password_confirmation;
    public function mount()
    {
        $this->employees = Employee::all();
        $this->roles = Role::all();
    }

    public function createUser()
    { 
        $this->validate([
            'selectedEmployee' => 'required|exists:employees,id',
            'selectedRole' => 'required|exists:roles,id',
            'password' => 'required|min:6|confirmed',
        ]);

        $employee = Employee::findOrFail($this->selectedEmployee);

        // Check if user already exists
        if (User::where('email', $employee->email)->exists()) {
            session()->flash('error', 'User already exists.');
            $this->reset(['selectedEmployee', 'selectedRole', 'password','password_confirmation']);
            return;
        }

        // Create new user
        User::create([
            'name' => $employee->first_name . ' ' . $employee->last_name,
            'email' => $employee->email,
            'image' => $employee->photo,
            'password' => Hash::make($this->password),
            'role_id' => $this->selectedRole,
        ]);

        session()->flash('message', 'User created successfully!');
        $this->reset(['selectedEmployee', 'selectedRole', 'password','password_confirmation']);
    }
    public function render()
    {
        return view('livewire.create-user-from-employee')->layout('admins.layouts.app');
    }
}
