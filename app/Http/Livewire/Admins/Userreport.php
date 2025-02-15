<?php

namespace App\Http\Livewire\Admins;
use Livewire\Component;
use App\Models\user;
class Userreport extends Component
{
    public $users;
    public function mount()
    {
        $this->users = user::all();
    }
    public function toggleStatus($userId)
    {
        $user = user::find($userId);
        $user->is_active = !$user->is_active;
        $user->save();
        session()->flash('message', $user->name . ($user->is_active ? ' activated' : ' deactivated') . ' successfully.');
        $this->mount();
    }
    public function delete($id)
    {
        $user = user::find($id);
        $user->delete();
    }
    public function render()
    {
        return view('livewire.admins.userreport')->layout('admins.layouts.app');
    }
}
