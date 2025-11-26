<?php
namespace App\Http\Livewire\Admins;

use Livewire\Component;
use App\Models\DoctorAppointments;
use App\Models\Report;
use App\Models\pathologists;
use App\Models\pathologistshold;
class Pathologist extends Component
{
    public $query = '';
    public $patients = [];
    public $selectedPatient;
    public $patient_name, $email, $phone, $address, $cnic, $age, $gender;
    public $reports = [],$hekdhistory = null;
    public $recive_date, $availablereports,$printmodal = false,$recentReport;
    public function openprintmodal()
    {
        $this->printmodal = true;
    }
    public function closeprintmodal()
    {
        $this->printmodal = false;
    }

    public function mount()
    {
        // Set current date and time for the report receive date
        $this->recive_date = now()->format('Y-m-d\TH:i');
        $this->held = pathologistshold::all();
        $this->availablereports = Report::where('report_category', 'Pathologist')->get();
    }
    public function updatedQuery()
    {
        // Search patients by CNIC, email, or phone number
        if (!empty($this->query)) {
            $this->patients = DoctorAppointments::where('cnic', 'like', '%' . $this->query . '%')
                ->orWhere('email', 'like', '%' . $this->query . '%')
                ->orWhere('phone', 'like', '%' . $this->query . '%')
                ->limit(5)
                ->get();
        }
    }
    public function selectPatient($patientId)
    {
        $this->selectedPatient = DoctorAppointments::find($patientId);
        if ($this->selectedPatient) {
            $this->patient_name = $this->selectedPatient->patient_name;
            $this->email = $this->selectedPatient->email;
            $this->phone = $this->selectedPatient->phone;
            $this->cnic = $this->selectedPatient->cnic;
            $this->age = $this->selectedPatient->age;
            $this->gender = $this->selectedPatient->gender;
            $this->address = $this->selectedPatient->address;
        }

        $this->query = '';
        $this->patients = [];
    }
    public function addReport()
    {
        $this->reports[] = ['report_id' => '', 'discount' => 0, 'price' => 0];
    }

    public function removeReport($index)
    {
        unset($this->reports[$index]);
        $this->reports = array_values($this->reports);
    }

    protected $rules = [
        'patient_name'      => 'required|string',
        'phone'             => 'required|string',
        'age'               => 'required|integer',
        'gender'            => 'required|string',
        'address'           => 'required|string',
        'recive_date'       => 'required|date',
        'reports.*.report_id'   => 'required|exists:reports,id',
        'reports.*.price'    => 'required|numeric',
        'reports.*.discount' => 'nullable|numeric',
    ];

    protected $messages = [
        'patient_name.required'      => 'Patient Name is required.',
        'phone.required'             => 'Phone number is required.',
        'age.required'               => 'Age is required.',
        'gender.required'            => 'Gender is required.',
        'address.required'           => 'Address is required.',
        'recive_date.required'       => 'Receive date is required.',
        'reports.*.report_id.required'   => 'Please select a report type.',
        'reports.*.price.required'    => 'Price is required.',
    ];

    public function updateReportPrice($index)
    {
        if (isset($this->reports[$index]['report_id'])) {
            $reportId = $this->reports[$index]['report_id'];
            $selectedReport = Report::find($reportId);

            if ($selectedReport) {
                $this->reports[$index]['price'] = $selectedReport->report_price;
            }
        }
    }

    public function save()
    {
        $this->validate();

        $pathologists = pathologists::create([
            'patient_name' => $this->patient_name,
            'email'        => $this->email,
            'phone'        => $this->phone,
            'cnic'         => $this->cnic,
            'age'          => $this->age,
            'gender'       => $this->gender,
            'address'      => $this->address,
            'recive_date'  => $this->recive_date,
            'report'       => json_encode($this->reports),
        ]);

        session()->flash('message', 'Patient report saved successfully!');
        $this->resetForm();
        $this->printmodal = true;
        $this->recentReport = $pathologists;
    }

    private function resetForm()
    {
        $this->patient_name = $this->email = $this->phone = $this->address = $this->cnic = $this->age = $this->gender = $this->recive_date = '';
        $this->reports = [];
    }
    public function getTotalDiscountedPriceProperty()
    {
        $total = 0;
        foreach ($this->reports as $report) {
            $price = $report['price'] ?? 0;
            $discount = $report['discount'] ?? 0;
            $discountedPrice = max(0, $price - $discount); // Ensure price doesn't go below 0
            $total += $discountedPrice;
        }
        return $total;
    }



    public function savehold()
    {
        $this->validate();
        $pathologists = pathologistshold::create([
            'patient_name' => $this->patient_name,
            'email'        => $this->email,
            'phone'        => $this->phone,
            'cnic'         => $this->cnic,
            'age'          => $this->age,
            'gender'       => $this->gender,
            'address'      => $this->address,
            'recive_date'  => $this->recive_date,
            'report'       => json_encode($this->reports),
        ]);

        session()->flash('message', 'Patient report Hold successfully!');
        $this->resetForm();
        $this->mount();
        $this->recentReport = $pathologists;
    }
public function edit($id)
{
    $radiologist = pathologistshold::find($id);

    if ($radiologist) {
        $this->patient_name = $radiologist->patient_name;
        $this->email = $radiologist->email;
        $this->phone = $radiologist->phone;
        $this->cnic = $radiologist->cnic;
        $this->age = $radiologist->age;
        $this->gender = $radiologist->gender;
        $this->address = $radiologist->address;
        $this->recive_date = $radiologist->recive_date;
        $this->reports = json_decode($radiologist->report, true); // Decode the JSON reports
    }
    // $radiologist->delete();
    $this->mount();
}
public function delete($id)
{
    $radiologist = pathologistshold::find($id);
    $radiologist->delete();
    $this->mount();
}

    public function showheldhistory()
    {
        $this->hekdhistory = !$this->hekdhistory;
    }
    // Show Blade File
    public function render()
    {
        return view('livewire.admins.pathologist')->layout('admins.layouts.app');
    }
}
