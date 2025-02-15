<?php

namespace App\Http\Livewire;
use App\Models\requestedappointment;
use App\Models\doctoravailabilty;
use Illuminate\Support\Facades\Mail;
use App\Mail\AppointmentConfirmation;
use Livewire\Component;

class Appointmentform extends Component
{
    public $patient_name, $patient_phone, $patient_age, $patient_gender, $patient_email, $appointment_date;
    public $doctor_id, $shift, $amount, $room, $specialization, $slot, $description;
    public $doctorDetails;public $availableSlots = [];  // New property to hold formatted slots
    public function mount()
    {
        $this->appointment_date = now()->format('Y-m-d');
    }

    protected $rules = [
        'patient_name' => 'required|string',
        'patient_phone' => 'required|string',
        'patient_age' => 'required|integer',
        'patient_gender' => 'required',
        'patient_email' => 'required|email',
        'appointment_date' => 'required|date',
        'doctor_id' => 'required',
        'description' => 'nullable|string'
    ];

public function updatedDoctorId($value)
{
    $this->doctorDetails = doctoravailabilty::find($value);

    if ($this->doctorDetails) {
        $this->shift = $this->doctorDetails->shift;
        $this->amount = $this->doctorDetails->amount;
        $this->room = $this->doctorDetails->room_assignment;
        $this->specialization = $this->doctorDetails->specializations;

        // Decode and format the schedule
        $schedule = json_decode($this->doctorDetails->schedule, true);
        $this->availableSlots = [];  // Reset the slots

        foreach ($schedule as $day => $slots) {
            if (!empty($slots)) {
                foreach ($slots as $slot) {
                    $this->availableSlots[] = [
                        'day' => $day,
                        'from' => $slot['from'],
                        'to' => $slot['to'],
                        'label' => "{$day}: {$slot['from']} - {$slot['to']}"
                    ];
                }
            }
        }
    }
}

    public function bookAppointment()
    {
        $this->validate();

        $appointment = requestedappointment::create([
            'patient_name' => $this->patient_name,
            'patient_phone' => $this->patient_phone,
            'patient_age' => $this->patient_age,
            'patient_gender' => $this->patient_gender,
            'patient_email' => $this->patient_email,
            'appointment_date' => $this->appointment_date,
            'doctor_id' => $this->doctor_id,
            'shift' => $this->shift,
            'amount' => $this->amount,
            'room' => $this->room,
            'specialization' => $this->specialization,
            'slot' => $this->slot,
            'description' => $this->description,
        ]);
        Mail::to($this->patient_email)->send(new AppointmentConfirmation($appointment));
        // Send email notification
        session()->flash('message', '✔️  Appointment booked successfully and confirmation email sent!');
        $this->reset();
    }
    public function render()
    {
        return view('livewire.appointmentform', [
            'doctors' => doctoravailabilty::all(),
        ]);
    }
}
