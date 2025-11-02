<?php

namespace App\Http\Livewire\Admins;

use Livewire\Component;
use App\Models\Patients;                 // Ensure Patients model is imported
use App\Models\employee;                // Ensure Employee model is imported
use App\Models\Beds;                   // Ensure Beds model is imported
use App\Models\Block;                 // Ensure Block model is imported
use illuminate\Support\Facades\Auth; // Ensure Auth Class is imported
use Livewire\WithFileUploads;       // Ensure File Class is imported
use Carbon\Carbon;
class Addpatient extends Component 
{
    use WithFileUploads;
    public $genders = ['Male', 'Female', 'Other']; // Dynamic Gender Dropdown
    public $blocks = [], $rooms = [], $beds = [],$patients = [],$query = '',$selectedpatient = null; 
    public $patient_id, $patient_name, $email, $phone, $address, $cnic, $age, $gender, $doctor_id, $block_id;
    public $disease, $admit_date, $room_no, $bed_no, $description,$isUpdate = false,$modalvisibal = false;
    public $discharge_date, $discharge_status, $home_treatment, $other_notes,$singlepatient,$isOpen = false;
    public $selectedPatient, $showModal = false,$editMode = false, $check = false,$referralDate;
    public $currentDate, $dischargeStatus, $homeTreatment, $otherNotes,$referralHospital; 
    public $deathDate, $guardianName, $deathReport, $deathPicture,$referralReason;
    // Mount Function 
    public function mount()
    {
        $this->patients = Patients::all();
        $this->admit_date = now()->format('Y-m-d\TH:i');      // Show Currrent Date Time
        $this->discharge_date = now()->format('Y-m-d\TH:i'); // Show Currrent Date Time
        $this->currentDate = now()->format('Y-m-d\TH:i');   // Show Currrent Date Time
        $this->deathDate = now()->format('Y-m-d\TH:i');    // Show Currrent Date Time
        $this->referralDate = now()->format('Y-m-d\TH:i');// Show Currrent Date Time
        $this->blocks = Block::all();                    // Fetch blocks properly
        $this->doctors = employee::where('position' ,'doctor')->get(); // Show Only Doctor
    }
    // Validation Rules Function
    protected $rules = [
        'patient_name' => 'required',
        'email'        => 'required',
        'phone'        => 'required',
        'address'      => 'required',
        'cnic'         => 'required',
        'gender'       => 'required',
        'age'          => 'required',
        'block_id'     => 'required',
        'doctor_id'    => 'required',
        'room_no'      => 'required',
        'bed_no'       => 'required',
        'disease'      => 'required',
        'admit_date'   => 'required',
        'description'  => 'required',
    ];
    // Reset All Inputs Function
    public function resetForm()
    {
        $this->reset([
            'patient_id', 'patient_name', 'email', 'phone', 'address', 'cnic', 'age', 'gender',
            'doctor_id', 'block_id', 'disease', 'admit_date', 'room_no', 'bed_no', 'description',
            'discharge_date', 'discharge_status', 'home_treatment', 'other_notes',
        ]);
        $this->admit_date = now()->format('Y-m-d'); // Show Currrent Date Time
        $this->isUpdate = false;  // Show Discharge Patient Modal 
    }
    public function save()
    {
        // Create Auto Generate Unique Token 
        $lastToken = Patients::withTrashed()->max('token');
        $tokenNumber = $lastToken ? ((int) substr($lastToken, -3) + 1) : 1; // Extract last token number
        $this->token = 'ABH-' . date('Ymd') . '-' . str_pad($tokenNumber, 3, '0', STR_PAD_LEFT);
        $this->validate(); // Validation Rules
        $patient = Patients::create([
            'patient_name' => $this->patient_name,
            'email' => $this->email,
            'phone' => $this->phone,
            'address' => $this->address,
            'cnic' => $this->cnic,
            'age' => $this->age,
            'gender' => $this->gender,
            'doctor_id' => $this->doctor_id,
            'block_id' => $this->block_id,
            'disease' => $this->disease,
            'admit_date' => $this->admit_date,
            'room_no' => $this->room_no,
            'bed_no' => $this->bed_no,
            'description' => $this->description,
            'token' => $this->token,
            'created_by' => Auth::id(),
        ]);
        Beds::where('bed_no', $patient->bed_no)->update(['status' => 'occupied']);
        session()->flash('message', 'Patient admitted successfully.');
        $this->resetForm();
        $this->mount();
        $this->check = false;
    }
    // Edit Function To Fill Form
    public function edit($id)
    {
        $this->patient_id = $id; // Ensure patient_id is set
        $patient = Patients::findOrFail($id);
        $this->fill($patient->toArray());
        $this->isUpdate = true;
        $this->editMode = true;
        $this->check = true;
    }
    // Show Single Data Function
    public function showPatient($id)
    {
        $this->singlepatient = Patients::find($id);
        $this->modalvisibal = true;
        $this->dischargeStatus = $this->singlepatient->discharge_status;
    }
    public function closevisibalmodal()
    {
        $this->modalvisibal = false;
    }
    // Delete Function  To Delete Patient
    public function delete($id)
    {
        $patient = Patients::findOrFail($id);
        $patient->delete();
        session()->flash('message', 'Patient Deleted successfully.');
        $this->mount();
    }
    // Update Exist Patient Function
    public function update()
    {
        $this->validate(); // Validation Rules
        $patient = Patients::findOrFail($this->patient_id);
        $patient->update([
            'patient_name' => $this->patient_name,
            'email' => $this->email,
            'phone' => $this->phone,
            'address' => $this->address,
            'cnic' => $this->cnic,
            'age' => $this->age,
            'gender' => $this->gender,
            'doctor_id' => $this->doctor_id,
            'block_id' => $this->block_id,
            'disease' => $this->disease,
            'room_no' => $this->room_no,
            'bed_no' => $this->bed_no,
            'description' => $this->description,
            'discharge_date' => now(),
            'updated_by' => Auth::id(),
        ]);
        $this->mount();
        session()->flash('message', 'Patient updated successfully.');
        $this->resetForm();
        $this->editMode = false;
        $this->check = false;
    }

     public function updatedBlockId()
    {
        // Ensure block is selected
        if ($this->block_id) {
            // Fetch unique rooms based on selected block
            $this->rooms = Beds::where('block_id', $this->block_id)
                ->distinct()
                ->pluck('room_no')
                ->toArray();
        } else {
            $this->rooms = [];
        }

        // Reset room and beds
        $this->room_no = null;
        $this->beds = [];
    }

    public function updatedRoomNo()
    {
        // Ensure room is selected
        if ($this->room_no) {
            $this->beds = Beds::where('block_id', $this->block_id)
                ->where('room_no', $this->room_no)
                ->where('status', 'available')
                ->distinct()
                ->pluck('bed_no')
                ->toArray();
        } else {
            $this->beds = [];
        }
        // Reset bed selection
        $this->bed_no = null;
    }
    public function updatedQuery()
    {
        $this->patients = Patients::where('email', 'like','%' . $this->query . '%')
                        ->orwhere('cnic', 'like','%' . $this->query . '%')
                        ->orwhere('phone', 'like','%' . $this->query . '%')
                        ->limit(5)
                        ->get();
    }
    public function selectPatient($id)
    {
        $patient = Patients::find($id);
        $this->fill($patient->toArray());
        $this->query = '';
        $this->patients = [];
        
    }
    public function selectdischargePatient($patientId)
    {
        $this->selectedPatient = Patients::find($patientId);
        $this->showModal = true;
    }
    public function dischargePatient()
    {
        $this->validate([
            'dischargeStatus' => 'required',
            'homeTreatment' => $this->dischargeStatus == 'normal' ? 'required' : 'nullable',
            'deathDate' => $this->dischargeStatus == 'death' ? 'required|date' : 'nullable',
            'guardianName' => $this->dischargeStatus == 'death' ? 'required' : 'nullable',
            'deathReport' => $this->dischargeStatus == 'death' ? 'required|file' : 'nullable',
            'deathPicture' => $this->dischargeStatus == 'death' ? 'required|file' : 'nullable',
            'referralDate' => $this->dischargeStatus == 'referral' ? 'required|date' : 'nullable',
            'referralHospital' => $this->dischargeStatus == 'referral' ? 'required' : 'nullable',
            'referralReason' => $this->dischargeStatus == 'referral' ? 'required' : 'nullable',
        ]);

        $this->selectedPatient->update([
            'discharge_date' => $this->currentDate,
            'discharge_status' => $this->dischargeStatus,
            'home_treatment' => $this->dischargeStatus == 'normal' ? $this->homeTreatment : null,
            'other_notes' =>    $this->dischargeStatus == 'normal' ? $this->otherNotes : null,
            'death_date' => $this->dischargeStatus == 'death' ? $this->deathDate : null,
            'guardian_name' => $this->dischargeStatus == 'death' ? $this->guardianName : null,
            'death_report' => $this->dischargeStatus == 'death' && $this->deathReport ? $this->deathReport->store('patientreports','public') : $this->selectedPatient->death_report,
            'death_picture' => $this->dischargeStatus == 'death' && $this->deathPicture ? $this->deathPicture->store('deathpictures','public') : $this->selectedPatient->death_picture,
            'referral_date' => $this->dischargeStatus == 'referral' ? $this->referralDate : null,
            'referral_hospital' => $this->dischargeStatus == 'referral' ? $this->referralHospital : null,
            'referral_reason' => $this->dischargeStatus == 'referral' ? $this->referralReason : null,
            'status' => 'discharged', // Set patient status to discharged
            'updated_by' => Auth::id(),
        ]);
        Beds::where('bed_no', $this->selectedPatient->bed_no)->update(['status' => 'available']);
        $this->selectedPatient->update(['status' => 'discharged']);
        session()->flash('message','Patient Is Discharged.');
        $this->showModal = false;
        $this->resetForm();
        $this->mount();
        $this->dispatchBrowserEvent('close-modal');
    }
    public function closemodal() 
    {
        $this->showModal = false;
        $this->resetForm();
    }
    public function checkfalse()
    {
        $this->check = false;
    }
    public function checktrue()
    {
        $this->check = true;
    }
    public function openexpenseModal()
    {
        $this->isOpen = true;
    }

    public function closeexpenseModal()
    {
        $this->isOpen = false;
    }
    public function render()
    {   
    $patients = Patients::where('patient_name', 'like', '%' . $this->query . '%')
        ->orWhere('email', 'like', '%' . $this->query . '%')
        ->orWhere('cnic', 'like', '%' . $this->query . '%')
        ->orWhere('phone', 'like', '%' . $this->query . '%')
        ->get();

    return view('livewire.admins.addpatient', compact('patients'))->layout('admins.layouts.app');
    }
}