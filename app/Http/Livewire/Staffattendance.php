<?php
namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Employee;
use App\Models\EmployeeAttendance;
use Carbon\Carbon;

class Staffattendance extends Component
{
    public $selectedPosition = null; 
    public $attendanceDate; 

    public function mount()
    {
        $this->attendanceDate = now()->format('Y-m-d'); 
    }

    public function filterByPosition($position)
    {
        $this->selectedPosition = $position; 
    }

    public function render()
    {
        $attendanceQuery = EmployeeAttendance::query();
        if ($this->selectedPosition) {
            $attendanceQuery->whereHas('employee', function($query) {
                $query->where('position', $this->selectedPosition);
            });
        }
        if ($this->attendanceDate) {
            $attendanceQuery->whereDate('attendance_date', $this->attendanceDate);
        }
        $attendance = $attendanceQuery->get();
        $presentCount = $attendance->where('status', 'present')->count();
        $absentCount = $attendance->where('status', 'absent')->count();
        $lateCount = $attendance->where('status', 'late')->count();
        $holidayCount = $attendance->where('status', 'holiday')->count();
        $halfdaySecondShiftCount = $attendance->where('status', 'halfday_second_shift')->count();
        $halfdayCount = $attendance->where('status', 'halfday')->count();

        return view('livewire.staffattendance', [
            'attendance' => $attendance,
            'present' => $presentCount,
            'absent' => $absentCount,
            'late' => $lateCount,
            'holiday' => $holidayCount,
            'halfday_second_shift' => $halfdaySecondShiftCount,
            'halfday' => $halfdayCount,
            'positions' => Employee::distinct()->pluck('position'), // Get distinct positions
        ])->layout('admins.layouts.app');
    }
}
