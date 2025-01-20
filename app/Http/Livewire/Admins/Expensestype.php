<?php

namespace App\Http\Livewire\Admins;

use Livewire\Component;
use App\Models\expensetype;
class Expensestype extends Component
{
    public $expense_type;
    public $expense_id;
    public $editMode = false;
    protected $rules = [
        'expense_type' => 'required'
    ];
    protected $messsage = [
        'expense_type.required' => 'The Expense Type Field cannot be empty.'
    ];
    public function resetForm()
    {
        $this->reset(['expense_type']);
    }
    public function save()
    {
        $validation = $this->validate();
        expensetype::create($validation);
        session()->flash('message', 'Data Saved Successfully');
        $this->resetForm();
    }
    public function edit($id)
    {
        $this->expense_id = $id;
        $expense = expensetype::find($id);
        $this->expense_type = $expense->expense_type;
        $this->editMode = true;
    }
    public function update()
    {
        $validation = $this->validate();
        $expense = expensetype::find($this->expense_id);
        $expense->update($validation);
        session()->flash('message', 'Data Updated Successfully');
        $this->resetForm();
        $this->editMode = false;
    }
    public function delete($id)
    {
        $expense = expensetype::find($id)->delete();
        session()->flash('message', 'Data Deleted Successfully');
    }
    public function render()
    {
        $expensetypes = expensetype::query();
        return view('livewire.admins.expensestype',[
            'expensetypes' => $expensetypes->get()
        ])->layout('admins.layouts.app');
    }
}
