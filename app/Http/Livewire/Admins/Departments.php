<?php

namespace App\Http\Livewire\Admins;

use Livewire\Component;
use App\Models\department;
class Departments extends Component
{ 
    public $departments, $department, $departmentid, $enableid = false;

    public function mount()
    {
        $this->departments = Department::all(); 
    }
    
    public function save()
    {
        if(Department::where('department',$this->department)->exists())
        {
        session()->flash('error', $this->department . ' Already Exist.');
        return;
        }
        $this->validate(['department' => 'required']);
        Department::create(['department' => $this->department, 'active' => true]);
        session()->flash('message', 'Department Added Successfully.');
        $this->mount();
        $this->reset(['department']);
    }
    
    public function edit($id)
    {
        $edit = Department::find($id);
        $this->departmentid = $id;
        $this->department = $edit->department;
        $this->enableid = true;
    }
    
    public function update()
    {
        $this->validate(['department' => 'required']);
        Department::find($this->departmentid)->update(['department' => $this->department]);
        session()->flash('message', 'Department Updated Successfully.');
        $this->mount();
        $this->reset(['department']);
        $this->enableid = false;
    }
    
    public function delete($id)
    {
        Department::find($id)->delete();
        $this->mount();
    }
    public function toggleStatus($id)
    {
        $department = Department::find($id);
        $department->update(['active' => !$department->active]);
        session()->flash('message','Status ' . ($department->active ? ' Activated' : ' Deactivated') . ' Successfully.');
        $this->mount();
    }
    public function render()
    {
            return view('livewire.admins.department.index')->layout('admins.layouts.app');
    }
}
