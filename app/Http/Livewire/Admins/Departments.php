<?php

namespace App\Http\Livewire\Admins;

use Livewire\Component;
use App\Models\department;
class Departments extends Component
{ 
   public $showform,$department,$departmentid;
   public $enableid = false;
   public function mount()
   {
    $this->departments = department::all();
   }
   public function showforms()
   {
    $this->showform = !$this->showform;
    $this->reset('department');
   }
   public function save()
   {
    $this->validate(['department' => 'required']);
    $department = department::create(['department' => $this->department]);
    session()->flash('message','Department Add Successfully.');
    $this->mount();
    $this->reset(['department']);
   }
   public function edit($id)
   {
    $edit = department::find($id);
    $this->departmentid = $id;
    $this->department = $edit->department;
    $this->enableid = true;
   }
   public function update()
   {
    $department = department::find($this->departmentid);
    $this->validate(['department' => 'required']);
    $department->update(['department' => $this->department]);
    session()->flash('message','Department Update Successfully.');
    $this->mount();
    $this->reset(['department']);
    $this->enableid = false;
   }
   public function delete($id)
   {
    $delete = department::find($id);
    $delete->delete();
    $this->mount();
   }
    public function render()
    {
            return view('livewire.admins.department.index')->layout('admins.layouts.app');
    }
}
