<?php

namespace App\Http\Livewire\Admins;

use App\Models\doctorappointments; // Update model names to proper conventions
use App\Models\doctoravailabilty; // Update model names to proper conventions
use Livewire\Component;

class Patients extends Component
{
    public $patient_id, $patient_name, $email, $phone, $address, $cnic, $age, $doctor_id, $fee, $shift, $slot, $payment_mode, $message, $gender, $discount, $token, $appointment;
    public $isOpen = false; // Tracks modal visibility
    public $doctorAppointments;
    public $doctors;
    public $check = false;

    // Initialize with data from the model
    public function mount()
    {
        $this->doctorAppointments = doctorappointments::all();
        $this->doctors = doctoravailabilty::all();
    }

    // Open modal to view patient data
    public function view($id)
    {
        $this->viewdata = doctorappointments::find($id);
        $this->isOpen = true; // Open modal and load data
    }

    // Close the modal
    public function closeModal()
    {
        $this->isOpen = false;
        $this->resetForm(); // Reset form after closing modal
    }
    // Close the Form
    public function checkfalse()
    {
        $this->check = false;
        $this->resetForm(); // Reset form after closing modal
    }

    // Edit patient data
    public function edit($id)
    {
        $this->patient_id = $id;
        $appointment = doctorappointments::find($id);

        if ($appointment) {
            $this->fill($appointment->toArray()); // Fill form with data
        }
        $this->check = true;
    }

    // Delete patient appointment
    public function delete($id)
    {
        $appointment = doctorappointments::find($id);

        if ($appointment) {
            $appointment->delete();
            $this->mount(); // Reload the appointment data
            session()->flash('message', 'Patient Data Deleted Successfully.');
        } else {
            session()->flash('error', 'Appointment not found!');
        }
    }

    // Update patient data
    public function update()
    {
        $validatedData = $this->validateData(); // Validate input data
        $appointment = doctorappointments::find($this->patient_id);

        if ($appointment) {
            $appointment->update($validatedData); // Update with validated data
            session()->flash('message', 'Patient Data Updated Successfully.');
            $this->mount();
            $this->check = false;
            $this->resetForm();
        } else {
            session()->flash('error', 'Appointment not found!');
        }
    }

    // Data validation rules
    private function validateData()
    {
        return $this->validate([
            'patient_name' => 'required',
            'email' => 'required|email',
            'phone' => 'required|string',
            'gender' => 'required|string',
            'discount' => 'required|numeric',
            'address' => 'required|string',
            'cnic' => 'required|string|max:15',
            'age' => 'required|integer|min:1',
            'doctor_id' => 'required',
            'shift' => 'required|string',
            'slot' => 'required|string',
            'fee' => 'required|numeric',
            'payment_mode' => 'required|string',
            'message' => 'nullable|string',
        ]);
    }

    // Reset form fields
    private function resetForm()
    {
        $this->reset([
            'patient_id', 'patient_name', 'email', 'phone', 'address', 'cnic', 'age',
            'doctor_id', 'fee', 'shift', 'slot', 'payment_mode', 'message', 'gender', 'discount'
        ]);
    }
    public function render()
    {
        return view('livewire.admins.patients.index')->layout('admins.layouts.app');
    }
}
