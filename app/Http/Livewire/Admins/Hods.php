<?php

namespace App\Http\Livewire\Admins;

use Livewire\Component;
use App\Models\Employee;
use App\Models\Hod;
use App\Models\Department;
use Livewire\WithPagination;

class Hods extends Component
{
public $departments;
    public $employees = [];
    public $selectedDepartment = null;
    public $selectedEmployee = null;

    public function mount()
    {
        $this->departments = Department::where('active', true)->get();
    }

    public function updatedSelectedDepartment($department_id)
    {
        $this->employees = Employee::where('department', $department_id)->get();
        $this->selectedEmployee = null; // Reset employee selection
    }

    public function save()
    {
        if(hod::where('employee_id',$this->selectedEmployee)->exists())
        {
        session()->flash('error',' Already Exist.');
        return;
        }
        $this->validate([
            'selectedDepartment' => 'required',
            'selectedEmployee' => 'required'
        ]);

        Hod::create([
            'department' => $this->selectedDepartment,
            'employee_id' => $this->selectedEmployee,
            'hod' => 'hod'
        ]);

        session()->flash('message', 'HOD Assigned Successfully!');
        $this->reset(['selectedDepartment', 'selectedEmployee', 'employees']);
    }
    public function toggleStatus($id)
    {
        $hod = hod::find($id);
        $hod->update(['status' => !$hod->status]);
        session()->flash('message','Status ' . ($hod->status ? ' Activated' : ' Deactivated') . ' Successfully.');
        $this->mount();
    }
    public function render()
    {
        return view('livewire.admins.hod.hods', [
            'hods' => Hod::all()
        ])->layout('admins.layouts.app');
    }
}
