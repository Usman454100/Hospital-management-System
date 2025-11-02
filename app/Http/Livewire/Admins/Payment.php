<?php

namespace App\Http\Livewire\Admins;

use Livewire\Component;
use App\Models\Payments;
use App\Models\Patients;
class Payment extends Component
{
    public $patient_id,$amount,$date,$description,$payment_mode,$patients;
    public $payment_modes = ['cash', 'cheque', 'bank transfer', 'jazz cash', 'easy paisa', 'other'];
    public $editMode = false, $check = false;
    // mount Function
    public function mount()
    {
        $this->payments = Payments::all();
        $this->patients = Patients::where('discharge_status', null)->get();
        $this->date = now()->format('Y-m-d\TH:i');
    }
    // Validation Rules
    protected $rules = [
        'patient_id'  => 'required',
        'amount'      => 'required',
        'date'        => 'required',
        'description' => 'required',
        'payment_mode'=> 'required',
    ];
    // Save Data In Datbase
    public function save()
    {
        $this->validate();
        $payments = Payments::create($this->validate());
        session()->flash('message','Payments Add Successfully.');
        $this->mount();
        $this->resetfileds();
        $this->editMode = false;
    }
    // Edit Function 
    public function edit($id)
    {
    $payment = Payments::find($id);
    if ($payment) {
        $this->payments_id = $payment->id;
        $this->patient_id = $payment->patient_id;
        $this->amount = $payment->amount;
        $this->date = $payment->date;
        $this->description = $payment->description;
        $this->payment_mode = $payment->payment_mode;
        $this->editMode = true;
        $this->check = true;
    }
    }  
    // delete function
    public function delete($id)
    {
        $payment = Payments::find($id);
        $payment->delete();
        session()->flash('message','Payments Deleted Successfully.');
    }
    // Update Function
    public function update()
    {
        $this->validate();
        $payment = Payments::find($this->payments_id);
        $payment->update($this->validate());
        session()->flash('message','Payments Updated Successfully.');
        $this->mount();
        $this->resetfileds();
        $this->editMode = false;
    }
    // Reset All Inputs
    public function resetfileds()
    {
        $this->reset(['patient_id','date','amount','payment_mode','description']);
        $this->editMode = false;
    }
    // Check Condition True
    public Function checktrue()
    {
        $this->check = true;
        $this->resetfileds();
        $this->mount();
    }
    // Check Condition False
    public Function checkfalse()
    {
        $this->check = false;
        $this->resetfileds();
        $this->mount();
    }
    public function render()
    {
        return view('livewire.admins.payment')->layout('admins.layouts.app');
    }
}
