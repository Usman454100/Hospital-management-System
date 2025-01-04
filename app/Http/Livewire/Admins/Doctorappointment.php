<?php

namespace App\Http\Livewire\Admins;

use Livewire\Component;
use App\Models\doctorappointments;
use App\Models\employee;
use Livewire\WithPagination;
class Doctorappointment extends Component
{
    use WithPagination;
    public $doctorappointments;
    public $a_id;
    public $name;
    public $email;
    public $phone;
    public $doctor_id;
    public $message;
    public $address;
    public $time;
    public $editMode = false;
    public function render()
    {
        return view('livewire.admins.doctorappointment',[
            'employees' => employee::where('position','doctor')->get(),
            'appointment' => doctorappointments::with('employee')->get(),
        ])->layout('admins.layouts.app');
    }
    public function makeappointment()
    {
        $this->validate([
            "name" => "required",
            "email" => "required",
            "phone" => "required",
            "doctor_id" => "required",
            "message" => "required",
            "address" => "required",
            "time" => "required",
        ]);

        $app = new doctorappointments();
        $app->name = $this->name;
        $app->email = $this->email;
        $app->phone = $this->phone;
        $app->address = $this->address;
        $app->doctor_id = $this->doctor_id;
        $app->time = $this->time;
        $app->message = $this->message;
        $app->save();
        session()->flash('success','Congratulation! Your Appointment Submitted Successfully.');
        $this->resetfilters();
    }
    public function resetfilters()
    {
        $this->reset(
            $this->name = 'name',
            $this->email = 'email',
            $this->address = 'address',
            $this->phone = 'phone',
            $this->time = 'time',
            $this->doctor_id = 'doctor_id',
            $this->message = 'message',
        );
    }
    public function delete($id)
    {
        $doctorappointments = doctorappointments::find($id)->delete();
        session()->flash('success','Appointment Deleted Successfully.');
    }
    public function edit($id)
    {
        $this->a_id = $id;
        $app = doctorappointments::find($id);
        $this->name = $app->name;
        $this->email = $app->email;
        $this->phone = $app->phone;
        $this->address = $app->address;
        $this->doctor_id = $app->doctor_id;
        $this->time = $app->time;
        $this->message = $app->message;
        $this->editMode = true;
    }
    public function updateappointment()
    {
        $this->validate([
            "name" => "required",
            "email" => "required",
            "phone" => "required",
            "doctor_id" => "required",
            "message" => "required",
            "address" => "required",
            "time" => "required",
        ]);
        $app = doctorappointments::find($this->a_id);
        $app->name = $this->name;
        $app->email = $this->email;
        $app->phone = $this->phone;
        $app->address = $this->address;
        $app->doctor_id = $this->doctor_id;
        $app->time = $this->time;
        $app->message = $this->message;
        $app->save();
        session()->flash('success','Congratulation! Your Appointment Updated Successfully.');
        $this->resetfilters();
        $this->editMode = false;
    }
}
