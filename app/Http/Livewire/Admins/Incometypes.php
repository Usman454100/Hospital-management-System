<?php

namespace App\Http\Livewire\Admins;

use Livewire\Component;
use App\Models\incometype;
class Incometypes extends Component
{ 
    public $income_type;
    public $income_id;
    public $editMode = false;
    protected $rules = [
        'income_type' => 'required'
    ];
    protected $messsage = [
        'income_type.required' => 'The Income Type Field cannot be empty.'
    ];
    public function resetForm()
    {
        $this->reset(['income_type']);
    }
    public function save()
    {
        $validation = $this->validate();
        incometype::create($validation);
        session()->flash('message', 'Data Saved Successfully');
        $this->resetForm();
    }
    public function edit($id)
    {
        $this->income_id = $id;
        $income = incometype::find($id);
        $this->income_type = $income->income_type;
        $this->editMode = true;
    }
    public function update()
    {
        $validation = $this->validate();
        $income = incometype::find($this->income_id);
        $income->update($validation);
        session()->flash('message', 'Data Updated Successfully');
        $this->resetForm();
        $this->editMode = false;
    }
    public function delete($id)
    {
        $income = incometype::find($id)->delete();
        session()->flash('message', 'Data Deleted Successfully');
    }
    public function render()
    {
        $incometypes = incometype::query();
        return view('livewire.admins.incometypes',[
            'incometypes' => $incometypes->get()
        ])->layout('admins.layouts.app');
    }
}
