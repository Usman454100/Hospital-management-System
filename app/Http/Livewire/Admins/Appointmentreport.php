<?php

namespace App\Http\Livewire\Admins;

use Livewire\Component;
use App\Models\doctorappointments;
use App\Models\doctoravailabilty;
use Carbon\Carbon;
class Appointmentreport extends Component
{
    public $doctors;
    public $selectedSource = [];   // Selecte Source Payment Mode
    public $selectedDoctor = [];  // Selecte Doctor 
    public $selectedShift = [];  // Selecte Shift
    public $fromdate = null;    // Selecte From Date
    public $todate = null;     // Selecte To Date
    public function mount()
    {
        $this->doctors = doctoravailabilty::all();

        $this->fromdate = Carbon::now()->format('Y-m-d');
        $this->todate = Carbon::now()->format('Y-m-d');
    }
    public function render()
    {
        $appointmentreport = doctorappointments::query();
        // Selecte Source Payment Mode
        if ($this->selectedDoctor) {
            $appointmentreport->where('doctor_id', $this->selectedDoctor);
        }
        // Selecte Doctor Name
        if ($this->selectedSource) {
            $appointmentreport->where('payment_mode', $this->selectedSource);
        }
        // Selecte Shift
        if ($this->selectedShift) {
            $appointmentreport->where('shift', $this->selectedShift);
        }
        // Selecte Shift
        if ($this->fromdate && $this->todate) {
            $appointmentreport->whereBetween('created_at', [
                Carbon::parse($this->fromdate)->startofDay(),
                Carbon::parse($this->todate)->endofDay(),
            ]);
        }
        $totalFee = $appointmentreport->sum('fee');
        return view('livewire.admins.appointmentreport',[
            'appointmentreport' => $appointmentreport->get(),
            'totalFee' => $totalFee
        ])->layout('admins.layouts.app');
    }
}
