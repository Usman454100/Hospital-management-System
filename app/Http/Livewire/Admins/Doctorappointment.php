<?php

namespace App\Http\Livewire\Admins;

use Livewire\Component;
use App\Models\doctorappointments; 
use App\Models\doctoravailabilty;
use Livewire\WithPagination;
class Doctorappointment extends Component
{
    use WithPagination;
    public $patient_name, $email, $phone, $address, $cnic, $age, $doctor_id, $fee, $shift, $slot, $payment_mode, $message,$gender,$discount, $token;
    public $type = 'front desk';
    public $doctors = [];
    public $slots = [];
    public $searchKey;
    public $showModal = false; // Control modal visibility 
    public $appointmentData = []; // Store data for the popup 
    public $appointments = []; // Store searched appointments
    public $heldAppointments = []; // Store held appointments
    public $showHeldHistory = false; // Control held history visibility

    public function mount()
    {
        $this->doctors = doctoravailabilty::all();
        $this->heldAppointments = session('held_appointments', []); // Load held appointments from session
    }

    public function updatedDoctorId($value)
    {
        $this->updateDoctorDetails($value);
    }
    public function updatedDiscount($value)
    {
        $this->applyDiscount($value);
    }
    private function applyDiscount($discount)
    {
        $doctor = doctoravailabilty::find($this->doctor_id);
        $originalFee = $doctor->amount ?? 0;
        $this->fee = $originalFee - ($originalFee * ($discount / 100));
    }
    public function updateDoctorDetails($doctorId)
    {
        $doctor = doctoravailabilty::find($doctorId);
        $this->fee = $doctor->amount ?? null;
        $this->shift = $doctor->shift ?? null;
        $this->slots = $this->generateSlots($doctor->schedule ?? null);
    }
    private function generateSlots($scheduleJson)
    {
    $slots = [];
    if ($scheduleJson) {
        $schedule = json_decode($scheduleJson, true);
        foreach ($schedule as $day => $times) { 
            foreach ($times as $time) {
                $from = $this->convertTo12HourFormat($time['from']);
                $to = $this->convertTo12HourFormat($time['to']);
                $slots[] = "{$day} : {$from}  -  {$to}";
            }
        }
    }
    return $slots;
}

private function convertTo12HourFormat($time)
{
    $timeObject = new \DateTime($time);
    return $timeObject->format('h:i A'); // Formats to 12-hour with AM/PM
}


public function hold()
{
    $data = $this->validateData();
    $heldAppointments = session()->get('held_appointments', []);
    $heldAppointments[] = $data;
    session()->put('held_appointments', $heldAppointments);

    $this->heldAppointments = $heldAppointments; // Update local variable
    session()->flash('message', 'Appointment Held Successfully.');
    $this->resetForm();
}


    public function save()
    {
        $validatedData = $this->validateData();
    
        // Ensure 'type' is set
        $validatedData['type'] = $this->type;
        // Generate the token based on today's date and doctor_id
        $validatedData['token'] = doctorappointments::generateToken($this->doctor_id);
    
        $this->appointmentData = doctorappointments::create($validatedData);
    
        $this->showModal = true;
        session()->flash('message', 'Appointment Saved Successfully.');
        $this->resetForm();
    }
    public function toggleHeldHistory()
    {
        $this->showHeldHistory = !$this->showHeldHistory;
    }
    public function selectHeldAppointment($index)
    {
        $appointment = $this->heldAppointments[$index] ?? null; 

        if ($appointment) {
            $this->fill($appointment);
            $this->updateDoctorDetails($this->doctor_id);
            unset($this->heldAppointments[$index]);
            session()->put('held_appointments', $this->heldAppointments);
        }
    }

    public function search()
    {
        // Check session data first
        if (session()->has('appointment_data') && empty($this->searchKey)) {
            $this->fill(session()->get('appointment_data'));
            return;
        }

        // Otherwise, search in the database
        $this->appointments = doctorappointments::where('cnic', $this->searchKey)
            ->orWhere('email', $this->searchKey)
            ->orWhere('phone', $this->searchKey)
            ->get();

        if ($this->appointments) {
            $this->fill($this->appointments->toArray());
            $this->updateDoctorDetails($this->doctor_id); // Load slots for the doctor
        } else {
            session()->flash('message','No Data Availlable.');
            $this->resetForm();
        }
    }
    public function fillAppointmentDetails($id)
{
    $appointment = doctorappointments::find($id);

    if ($appointment) {
        $this->patient_name = $appointment->patient_name;
        $this->email = $appointment->email;
        $this->phone = $appointment->phone;
        $this->gender = $appointment->gender;
        $this->discount = $appointment->discount;
        $this->address = $appointment->address;
        $this->cnic = $appointment->cnic;
        $this->age = $appointment->age;
        $this->doctor_id = $appointment->doctor_id;
        $this->fee = $appointment->fee;
        $this->shift = $appointment->shift;
        $this->slot = $appointment->slot;
        $this->payment_mode = $appointment->payment_mode;
        $this->message = $appointment->message;

        $this->updateDoctorDetails($this->doctor_id);
    } else {
        session()->flash('message', 'Appointment not found.');
    }
}


    private function validateData()
    {
        return $this->validate([
            'patient_name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|string',
            'gender' => 'required|string',
            'discount' => 'required|string',
            'address' => 'required|string',
            'cnic' => 'required|string|max:15',
            'age' => 'required|integer|min:1',
            'doctor_id' => 'required|exists:employees,id',
            'shift' => 'required|string',
            'slot' => 'required|string',
            'fee' => 'required|numeric',
            'payment_mode' => 'required|string',
            'message' => 'nullable|string',
            'type' => 'required', // ✅ Add this
        ]);
    }

    private function resetForm()
    {
        $this->reset(['patient_name', 'email', 'phone', 'address', 'cnic', 'age', 'doctor_id', 'fee', 'shift', 'slot', 'payment_mode', 'message','gender','discount']);
    }
    public function render()
    {
        return view('livewire.admins.doctorappointment')->layout('admins.layouts.app');
    }
}
