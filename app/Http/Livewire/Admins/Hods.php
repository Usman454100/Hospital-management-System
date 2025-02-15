<?php

namespace App\Http\Livewire\Admins;

use Livewire\Component;
use App\Models\Employee;
use App\Models\Hod;
use App\Models\Department;

class Hods extends Component
{
    public $employee_id, $employees, $hods, $department, $email, $showforms = null, $assignedDoctors;

    public function mount()
    {
        $this->employees = Employee::where('position', 'doctor')->get();
        $this->hods = Hod::all();
        $this->assignedDoctors = Hod::pluck('employee_id')->toArray();
    }

    public function updatedEmployeeId($value)
    {
        $doctor = Employee::find($value);
        if ($doctor) {
            $this->email = $doctor->email;
            $this->department = $doctor->department; 
        } else {
            $this->email = null;
            $this->department = null;
        }
    }

    public function showform()
    {
        $this->showforms = !$this->showforms;
    }

    protected $rules = [
        'employee_id' => 'required',
        'department' => 'required',
    ];

    protected $messages = [
        'employee_id.required' => 'The HOD Field Is Required.',
        'department.required' => 'The Department Field Is Required.',
    ];

    public function save()
    {
        $this->validate();

        Hod::create([
            'employee_id' => $this->employee_id,
            'department_id' => Department::where('department', $this->department)->first()->id ?? null,
        ]);

        session()->flash('message', 'New HOD Created Successfully.');
        $this->mount();
        $this->reset(['employee_id', 'email', 'department']);
    }

    public function delete($id)
    {
        Hod::find($id)?->delete();
        session()->flash('message', 'HOD Deleted Successfully.');
        $this->mount();
    }

    public function render()
    {
        return view('livewire.admins.hod.hods')->layout('admins.layouts.app');
    }
}
