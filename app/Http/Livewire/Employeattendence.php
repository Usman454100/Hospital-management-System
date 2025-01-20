<?php
namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Employee;
use App\Models\EmployeeAttendance;

class Employeattendence extends Component
{
    public $employees = [];
    // This will hold the current status filter
    public $status; 
    //Create A Employee Filter
    public $_page;
    public $_filter;
    public $selectedFilter;
    //Show Attendance Date
    public $attendanceDate;
    // New property for status filter
    public $selectedStatusFilter = 'all';

    public function mount()
    {
        $this->_page = 'index';
        $this->_filter = 'all';
        $this->attendanceDate = now()->format('Y-m-d');
        // Load employees 
        $this->loadEmployees();
        // Load attendance for the default date
        $this->loadAttendance(); 
    }

    public function updatedAttendanceDate()
    {
        $this->loadAttendance(); // Load attendance when the date changes
    }

    public function loadEmployees()
    {
        // Fetch employees based on selected position filter
        $employeesQuery = ($this->_filter === 'all') ? Employee::query() : Employee::where('position', $this->_filter);
        // Fetch employees and their attendance data
        $this->employees = $employeesQuery->get()->map(function ($employee) {
            return [
                'id' => $employee->id,
                'first_name' => $employee->first_name,
                'position' => $employee->position,
                'status' => 'present', // Default status
                'entry_time' => '09:00', // Default entry time
                'exit_time' => '17:00', // Default exit time
            ];
        })->toArray();

        // Load attendance data
        $this->loadAttendance(); 
        
        // Apply status filter if not 'all'
        if ($this->selectedStatusFilter !== 'all') {
            $this->employees = array_filter($this->employees, function ($employee) {
                return $employee['status'] === $this->selectedStatusFilter;
            });
        }
    }

    public function loadAttendance() 
    {
        foreach ($this->employees as &$employee) {
            // Fetch attendance for the selected date
            $attendance = EmployeeAttendance::where('employee_id', $employee['id'])
                ->where('attendance_date', $this->attendanceDate)
                ->first();
 
            if ($attendance) {
                // Update employee data with attendance info
                $employee['status'] = $attendance->status;
                $employee['entry_time'] = $attendance->entry_time;
                $employee['exit_time'] = $attendance->exit_time;
            } else {
                // Reset to defaults if no attendance found
                $employee['status'] = 'present';
                $employee['entry_time'] = '09:00';
                $employee['exit_time'] = '17:00';
            }
        }
    }

    public function set_filter($filter)
    {
        $this->_filter = $filter;
        $this->loadEmployees();
    }

    // New method to set status filter
    public function setStatusFilter($status)
    {
        $this->selectedStatusFilter = $status;
        $this->loadEmployees();  // Reload employees based on the new status filter
    }

    public function saveAttendance()
    {
        foreach ($this->employees as $employeeData) {
            EmployeeAttendance::updateOrCreate(
                [
                    'employee_id' => $employeeData['id'],
                    'attendance_date' => $this->attendanceDate,
                ],
                [
                    'status' => $employeeData['status'],
                    'entry_time' => $employeeData['entry_time'],
                    'exit_time' => $employeeData['exit_time'],
                ]
            );
        }

        session()->flash('success', 'Attendance saved successfully.');
    }

    public function render()
    {
        return view('livewire.employeattendence', [
            'positions' => ["nurse", "doctor", "accountant", "pharmacist", "receptionist", "cleaner", "security", "other"],
        ])->layout('admins.layouts.app');
    }
}
