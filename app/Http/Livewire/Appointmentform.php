<?php
namespace App\Http\Livewire;

use App\Models\doctorappointments;
use App\Models\doctoravailabilty;
use Livewire\Component;
use Livewire\WithFileUploads;

class Appointmentform extends Component
{
    use WithFileUploads;

    public $patient_name, $email, $phone, $address, $cnic, $age, $gender, $discount, $type, $message;
    public $doctor_id, $shift, $slot, $fee, $payment_mode, $payment_status = 'pending', $payment_proof;
    public $doctorDetails, $availableSlots = [], $token;

    protected $rules = [
        'patient_name' => 'required|string',
        'email' => 'required|email',
        'phone' => 'required|digits_between:10,15',
        'address' => 'required|string',
        'cnic' => 'required|digits:13',
        'age' => 'required|integer|min:1|max:120',
        'doctor_id' => 'required',
        'shift' => 'required',
        'slot' => 'required',
        'fee' => 'required|numeric',
        'payment_mode' => 'nullable|string',
        'gender' => 'required|in:Male,Female,Other',
        'type' => 'required|string',
        'message' => 'nullable|string',
        'payment_proof' => 'nullable|image|max:2048',
    ];

    public function updatedDoctorId($value)
    {
        $this->doctorDetails = doctoravailabilty::find($value);

        if ($this->doctorDetails) {
            $this->shift = $this->doctorDetails->shift;
            $this->fee = $this->doctorDetails->amount;

            // Decode schedule JSON and populate available slots
            $schedule = json_decode($this->doctorDetails->schedule, true);
            $this->availableSlots = [];

            if (!empty($schedule)) {
                foreach ($schedule as $day => $slots) {
                    foreach ($slots as $slot) {
                        $this->availableSlots[] = "{$day}: {$slot['from']} - {$slot['to']}";
                    }
                }
            }

            // Generate appointment token
            $this->token = doctorappointments::generateToken($value);
        }
    }

    public function save()
    {
        $this->validate();

        // Handle file upload
        $proofPath = null;
        if ($this->payment_proof) {
            $proofPath = $this->payment_proof->store('payment_proofs', 'public');
        }

        doctorappointments::create([
            'patient_name' => $this->patient_name,
            'email' => $this->email,
            'phone' => $this->phone,
            'address' => $this->address,
            'cnic' => $this->cnic,
            'age' => $this->age,
            'doctor_id' => $this->doctor_id,
            'shift' => $this->shift,
            'slot' => $this->slot,
            'fee' => $this->fee,
            'payment_mode' => $this->payment_mode,
            'payment_status' => 'pending',
            'payment_proof' => $proofPath,
            'gender' => $this->gender,
            'discount' => $this->discount,
            'type' => $this->type,
            'message' => $this->message,
            'token' => $this->token,
        ]);

        session()->flash('message', '✔️ Appointment booked successfully!');
        $this->reset();
    }

    public function render()
    {
        return view('livewire.appointmentform', [
            'doctors' => doctoravailabilty::all(),
        ]);
    }
}
