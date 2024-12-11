<?php

namespace App\Http\Livewire\Admins;

use Livewire\Component;
use app\models\makeappointments;
class Makeappointment extends Component
{
    // public $name;
    // public $email;
    // public $phone;
    // public $address;
    // public $time;
    // public $doctor;
    // public $description;
    // public function submit()
    // {
    //     $this->validate([
    //         'name' => 'required',
    //         'email' => 'required',
    //         'phone' => 'required',
    //         'address' => 'required',
    //         'doctor' => 'required',
    //         'time' => 'required',
    //         'description' => 'required',
    //     ]);

    //     $app = new makeappointments();
    //     $app->name = $this->name;
    //     $app->email = $this->email;
    //     $app->phone = $this->phone;
    //     $app->address = $this->address;
    //     $app->doctor = $this->doctor;
    //     $app->time = $this->time;
    //     $app->description = $this->description;
    //     $app->save();
    //     $this->resetfilters();
    //     session()->flash('success','Congratulation! Your Appointment Submitted Successfully.');
    // }
    // public function resetfilters()
    // {
    //     $this->reset(
    //         $this->name = 'name',
    //         $this->phone = 'phone',
    //         $this->email = 'email',
    //         $this->address = 'address',
    //         $this->time = 'time',
    //         $this->doctor = 'doctor',
    //         $this->description = 'description',
    //     );
    // }
    // public function render()
    // {
    //     return view('livewire.admins.makeappointment');
    // }
}
