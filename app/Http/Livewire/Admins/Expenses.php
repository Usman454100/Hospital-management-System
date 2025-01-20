<?php

namespace App\Http\Livewire\Admins;

use Livewire\Component;
use App\Models\expense;
use App\Models\expensetype;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;
class Expenses extends Component
{
    use WithFileUploads;
    public $expense_type,$name,$invoice_number,$date,$amount,$document,$description,$expenses,$expense_id;
    public $check = false; // Condition For Show And Hide
    public $editMode = false; // Condition For Save And Update
    public function true()
    {
        // Condition True
        $this->check = true;
    }
    public function false()
    {
        // Condition False
        $this->check = false;
    }
    public function mount()
    {
        $this->date = now()->format('Y-m-d'); // By Default Today Date
        $this->expenses = expense::all(); // Show All Data
        $this->expensetype = expensetype::all(); // Show All Data
    }
    protected $rules = [
        // Validation Rules
        'expense_type' => 'required',
        'name' => 'required',
        'invoice_number' => 'required',
        'date' => 'required',
        'amount' => 'required',
        'document' => 'required',
        'description' => 'required',
    ];
    public function resetForm()
    {
        // Reset All Inputes
        $this->reset(['expense_type','name','invoice_number','date','amount','document','description']);
    }
    public function save()
    {
        // Save Data In DB
        $validation = $this->validate();
        // Save File In Folder
        $documentpathe = $this->document ? $this->document->store('expense_document','public') : null;
        $expense = expense::create($validation,array_merge(['document' => $documentpathe]));
        session()->flash('message','Data Created Successfully.'); // Success message
        $this->resetForm(); 
        $this->mount();
        $this->check = false;
    }
    public function edit($id)
    {
        // Edit Existing  Data 
        $this->expense_id = $id;
        $expense = expense::find($id);
        $this->expense_type = $expense->expense_type;
        $this->name = $expense->name;
        $this->invoice_number = $expense->invoice_number;
        $this->date = $expense->date;
        $this->amount = $expense->amount;
        $this->document = $expense->document;
        $this->description = $expense->description;
        // The Update Condition Is True
        $this->editMode = true;
    }
    public function update()
    {
        // Update Existing  Data 
        $validation = $this->validate();
        $expense = expense::find($this->expense_id);
        $pathe = $this->document ? $this->document->store('expense_document','public') : null; // Store File In Folder
        $expense->update($validation,array_merge(['document' => $pathe]));
        session()->flash('message','Data Updated Successfully.'); // Success Message
        $this->resetForm(); // Reset Inputes
        $this->check = false;
        $this->mount();
        // The Update Condition Is True
        $this->editMode = false;
    }
    public function delete($id)
    {
    // Find the record
    $expense = expense::find($id);
    
    if ($expense) {
        // Check if a document exists and delete it from storage
        if (!empty($expense->document) && Storage::disk('public')->exists($expense->document)) {
            Storage::disk('public')->delete($expense->document);
        }
        // Delete the record from the database
        $expense->delete();
        session()->flash('message', 'Data and associated file deleted successfully.'); // Success message
    } else {
        session()->flash('error', 'Data not found.'); // Error message
    }
    $this->mount();
}
    public function render()
    {
        return view('livewire.admins.expenses')->layout('admins.layouts.app');
    }
}
