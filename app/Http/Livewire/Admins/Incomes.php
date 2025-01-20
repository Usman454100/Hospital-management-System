<?php

namespace App\Http\Livewire\Admins;

use Livewire\Component;
use App\Models\income;
use App\Models\incometype;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;
class Incomes extends Component
{
    use WithFileUploads;
    public $income_type,$name,$invoice_number,$date,$amount,$document,$description,$incomes,$income_id;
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
        $this->date = now()->format('Y-m-d'); //By Default Today Date
        $this->incomes = income::all(); //Show All Data
        $this->incometype = incometype::all(); //Show All Data
    }
    protected $rules = [
        // Validation Rules
        'income_type'    => 'required',
        'name'           => 'required',
        'invoice_number' => 'required',
        'date'           => 'required',
        'amount'         => 'required',
        'document'       => 'required',
        'description'    => 'required',
    ]; 
    public function resetForm()
    {
        // Reset All Input After Save And Update Data
        $this->reset([
            'income_type','name','invoice_number','date','amount','document','description'
        ]);
    }
    public function save()
    {
        // Save Data In DB With File
        $validation = $this->validate();
        $pathe = $this->document ? $this->document->store('income_document','public') : null; // Store File In Folder
        income::create($validation,array_merge(['document' => $pathe]));
        session()->flash('message','Data Saved Successfully.'); // Success Message
        $this->resetForm(); // Reset Inputes
        $this->incomes = Income::all();
        $this->check = false;
    }
    public function edit($id)
    {
        // Edit Existing  Data 
        $this->income_id = $id;
        $income = income::find($id);
        $this->income_type = $income->income_type;
        $this->name = $income->name;
        $this->invoice_number = $income->invoice_number;
        $this->date = $income->date;
        $this->amount = $income->amount;
        $this->document = $income->document;
        $this->description = $income->description;
        // The Update Condition Is True
        $this->editMode = true;
    }
    public function update()
    {
        // Update Existing  Data 
        $validation = $this->validate();
        $income = income::find($this->income_id);
        $pathe = $this->document ? $this->document->store('income_document','public') : null; // Store File In Folder
        $income->update($validation,array_merge(['document' => $pathe]));
        session()->flash('message','Data Updated Successfully.'); // Success Message
        $this->resetForm(); // Reset Inputes
        $this->incomes = Income::all();
        $this->check = false;
        // The Update Condition Is True
        $this->editMode = false;
    }
    public function delete($id)
    {
    // Find the record
    $income = income::find($id);
    
    if ($income) {
        // Check if a document exists and delete it from storage
        if (!empty($income->document) && Storage::disk('public')->exists($income->document)) {
            Storage::disk('public')->delete($income->document);
        }

        // Delete the record from the database
        $income->delete();
        session()->flash('message', 'Data and associated file deleted successfully.'); // Success message
    } else {
        session()->flash('error', 'Data not found.'); // Error message
    }
    $this->incomes = Income::all();
    }

    public function render()
    {
        return view('livewire.admins.incomes')->layout('admins.layouts.app'); // Return Blade Files
    }
}
