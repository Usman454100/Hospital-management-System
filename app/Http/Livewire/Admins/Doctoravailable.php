<?php

namespace App\Http\Livewire\Admins;

use Livewire\Component;
use App\Models\doctoravailabilty;
use App\Models\employee;
use App\Models\rooms;

class Doctoravailable extends Component
{
    public $doctorname;
    public $duration;
    public $shift;
    public $charges;
    public $amount;
    public $room;
    public $specialization;
    public $schedule = [];
    public $doctors;
    public $rooms;
    public $doctorId;

    public function mount()
    {
        $this->resetForm();
    }

    public function resetForm()
    {
        $this->doctorname = null;
        $this->duration = null;
        $this->shift = null;
        $this->charges = null;
        $this->amount = null;
        $this->room = null;
        $this->specialization = null;
        $this->schedule = [
            'Monday' => [],
            'Tuesday' => [],
            'Wednesday' => [],
            'Thursday' => [],
            'Friday' => [],
            'Saturday' => [],
            'Sunday' => [],
        ];
        $this->doctorId = null;
    }

    public function updatedDoctorname($value)
    { 
        $doctor = doctoravailabilty::where('doctor_id', $value)->first();
 
        if ($doctor) {
            $this->doctorId = $doctor->id;
            $this->duration = $doctor->consultation_duration;
            $this->shift = $doctor->shift;
            $this->charges = $doctor->charge_type;
            $this->amount = $doctor->amount;
            $this->room = $doctor->room_assignment;
            $this->specialization = $doctor->specializations;
            // $this->schedule = json_decode($doctor->schedule, true);
            $this->schedule = json_decode(is_string($doctor->schedule) ? $doctor->schedule : json_encode($doctor->schedule), true);
        } else {
            $this->resetForm();
            $this->doctorname = $value;
        }
    }

    public function addTimeSlot($day)
    {
        $this->schedule[$day][] = ['from' => null, 'to' => null];
    }

    public function removeTimeSlot($day, $index)
    {
        unset($this->schedule[$day][$index]);
        $this->schedule[$day] = array_values($this->schedule[$day]);
    }

    public function save()
    {
        $this->validate([
            'doctorname' => 'required',
            'duration' => 'required|integer',
            'shift' => 'required',
            'charges' => 'required',
            'amount' => 'required|numeric',
            'room' => 'required',
            'specialization' => 'required',
            'schedule' => 'array|required',
        ]);

        // $filteredSchedule = array_filter($this->schedule, fn($times) => !empty($times));

        if ($this->doctorId) {
            doctoravailabilty::find($this->doctorId)->update([
                'consultation_duration' => $this->duration,
                'shift' => $this->shift,
                'charge_type' => $this->charges,
                'amount' => $this->amount,
                'room_assignment' => $this->room,
                'specializations' => $this->specialization,
                'schedule' => json_encode($this->schedule),
            ]);
            session()->flash('success', 'Doctor Profile updated successfully!');
        } else {
            doctoravailabilty::create([
                'doctor_id' => $this->doctorname,
                'consultation_duration' => $this->duration,
                'shift' => $this->shift,
                'charge_type' => $this->charges,
                'amount' => $this->amount,
                'room_assignment' => $this->room,
                'specializations' => $this->specialization,
                'schedule' => json_encode($this->schedule),
            ]);
            session()->flash('success', 'Doctor Profile created successfully!');
        }

        $this->resetForm();
    }

    public function render()
    {
        $this->rooms = rooms::all();
        return view('livewire.admins.doctoravailable', [
            'employedoctor' => employee::where('position', 'doctor')->get() ?? [],
            'doctoravailabilty' => doctoravailabilty::all() ?? [],
        ])->layout('admins.layouts.app');
    }
}
