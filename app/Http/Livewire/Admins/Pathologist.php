<?php
namespace App\Http\Livewire\Admins;

use Livewire\Component;
use App\Models\DoctorAppointments;
use App\Models\Report;
use App\Models\pathologists;
class Pathologist extends Component
{
    public $query, $patient;
    public $patient_name, $email, $phone, $address, $cnic, $age, $gender, $report = [], $price, $date,$discount;
    public $reports;
    public $showModel = false;
    public $recentReport;
    public $showselect;
    public function tooglebutton()
    {
        $this->showselect = !$this->showselect;
    }
    public function closemodel()
    {
        $this->showModel = false;
    }
    public function mount()
    {
        $this->reports = Report::where('report_category', 'pathologist')->get();
        $this->date = now()->format('Y-m-d');
        $this->price = '';
    }

    public function search()
    {
        if (!empty($this->query)) {
            $this->patient = DoctorAppointments::where('cnic', $this->query)
                ->orWhere('email', $this->query)
                ->orWhere('phone', $this->query)
                ->first();
        }

        if ($this->patient) {
            $this->patient_name = $this->patient->patient_name;
            $this->email = $this->patient->email;
            $this->phone = $this->patient->phone;
            $this->cnic = $this->patient->cnic;
            $this->age = $this->patient->age;
            $this->gender = $this->patient->gender;
            $this->address = $this->patient->address;
        }
    }
    public function updatedReport($value)
    {
        // Sum the prices of all selected reports
        $this->price = Report::whereIn('report_name', $this->report)->sum('report_price');
        $this->calculateTotal();
    }
    protected $rules = [
        'patient_name' => 'required',
        'email' => 'required',
        'phone' => 'required',
        'discount' => 'required',
        'age' => 'required',
        'gender' => 'required',
        'address' => 'required',
        'report' => 'required',
        'price' => 'required',
        'date' => 'required',
        'discount' => 'required',
    ];
    public function save()
    {
        $this->validate();
        // Store report IDs instead of names
        $reportIds = Report::whereIn('report_name', $this->report)->pluck('id')->toArray();
        $report = pathologists::create([
            'patient_name' => $this->patient_name,
            'email' => $this->email,
            'phone' => $this->phone,
            'cnic' => $this->cnic,
            'age' => $this->age,
            'gender' => $this->gender,
            'address' => $this->address,
            'report' => json_encode($this->report),
            'discount' => $this->discount,
            'price' => $this->price,
            'date' => $this->date,
        ]);
        session()->flash('message','Report Created Successfully.');
        $this->resetform();
        $this->showModel = true;
        // Fetch full report details for display in the modal
        $this->recentReport = $report;
        $this->recentReport['details'] = Report::whereIn('id', $reportIds)->get();
    }
    public function resetform()
    {
        $this->reset([
            'patient_name',
            'email',
            'phone',
            'cnic',
            'age',
            'gender',
            'address',
            'report',
            'price',
            'discount',
            'date',
            'query',
        ]);
    }
    public function updatedDiscount($value)
    {
        $this->calculateTotal();
    }

    private function calculateTotal()
    {
        $totalPrice = Report::whereIn('report_name', $this->report)->sum('report_price');
        $this->price = $totalPrice - $this->discount;
    }
    public function render()
    {
        return view('livewire.admins.pathologist')->layout('admins.layouts.app');
    }
}
