<?php

namespace App\Http\Livewire\Admins;

use Livewire\Component;
use App\Models\doctor;
use App\Models\department;
use App\Models\employee;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
class Employees extends Component
{
    use WithFileUploads;// For photo upload
    public $check = false;
    public $position,$department,$specialist,$first_name, $last_name,  $father_name, $gender, $marital_status, $blood_group, $date_of_birth, $date_of_joining,
           $phone, $emergency_contact, $email, $photo, $current_address, $qualification,$work_experience, $specialization, $note, $cnic_no, $basic_salary,
           $contract_type,$work_shift_hours, $e_id,$casual_leave,$annual_leave,$sick_leave,$maternity_leave,$paternity_leave,$account_title,$bank_account,
           $bank_name,$branch_code,$bank_branch, $resume_file,$resignation_letter,$joining_letter;
           //Create A TABs
           public $_page;
           public $_filter;
           public $selectedFilter;
           public $editMode = false; //Update Condition
           public $selectedEmployee; // Holds data for the selected employee
           public $modalVisible = false; // For controlling modal visibility
           //For Create A Tab
           public function mount()
           {
               $this->_page = 'index';
               $this->_filter = 'all';
               $this->departments = department::where('active',true)->get();
           }
           public function set_filter($filter)
           {
               $this->_filter = $filter;
           }
           public function true()
           {
               $this->check = true;
           }
           public function false()
           {
               $this->check = false;
           }
           public function editModefalse()
           {
               $this->editMode = false;
            }
           //Validation Rules
           protected function rules()
           {
               return [
            'position'         => 'required',
            'department'       => 'required',
            'specialist'       => 'required',
            'first_name'       => 'required|string|max:255',
            'last_name'        => 'required|string|max:255',
            'father_name'      => 'required|string|max:255',
            'gender'           => 'required|in:Male,Female,Other',
            'marital_status'   => 'required|in:Single,Married,Divorced,Widowed',
            'blood_group'      => 'required',
            'date_of_birth'    => 'required',
            'date_of_joining'  => 'required',
            'phone'            => 'required',
            'emergency_contact'=> 'required',
            'email'            => 'required|email',
            'photo'            => 'required|max:1024',
            'current_address'  => 'required|string|max:500',
            'qualification'    => 'required|string|max:255',
            'work_experience'  => 'required|string|max:255',
            'specialization'   => 'required|string|max:255',
            'note'             => 'required|string|max:1000',
            'cnic_no'          => 'required',
            'basic_salary'     => 'required|numeric|min:0',
            'contract_type'    => 'required',
            'work_shift_hours' => 'required|min:1|max:24',
            'casual_leave'     => 'required|integer|min:0',
            'annual_leave'     => 'required|integer|min:0',
            'sick_leave'       => 'required|integer|min:0',
            'maternity_leave'  => 'required|integer|min:0',
            'paternity_leave'  => 'required|integer|min:0',
            'account_title'    => 'required|string|max:255',
            'bank_account'     => 'required|string|max:20',
            'bank_name'        => 'required|string|max:255',
            'branch_code'      => 'required|string|max:10', 
            'bank_branch'      => 'required|string|max:255',
            'resume_file'      => 'nullable|file|max:2048',
            'resignation_letter'=> 'nullable|file|max:2048',
            'joining_letter'   => 'nullable|file|max:2048',
               ];
           }
          // Show All Data
          public function render()
          {      
          $this->selectedFilter = $this->_filter;
          $positions = ["nurse", "doctor", "accountant", "pharmacist", "receptionist", "cleaner", "security", "other"];
          if ($this->_page == "index") {
          if ($this->_filter == "all") {
            $this->employe = employee::all();
            } else {
            $this->employe = employee::where('position', $this->_filter)->get();
            }
            return view('livewire.admins.employees', [
            'positions' => $positions
            ])->layout('admins.layouts.app');

            }  
            }
    //Save Data in DB
        public function saveinfo()
    {
    $validation = $this->validate();// Validate the input
    // Handle file uploads and store paths
    $photoPath = $this->photo ? $this->photo->store('photos', 'public') : null; // Photo path
    $resumePath = $this->resume_file ? $this->resume_file->store('resumes', 'public') : null; // Resume path
    $resignationPath = $this->resignation_letter ? $this->resignation_letter->store('resignations', 'public') : null; // Resignation path
    $joiningPath = $this->joining_letter ? $this->joining_letter->store('joining_letters', 'public') : null; // Joining letter path
    // Save data to the database
    employee::create(array_merge($validation, [
        'photo' => $photoPath,
        'resume_file' => $resumePath,
        'resignation_letter' => $resignationPath,
        'joining_letter' => $joiningPath,

    ]));
    // Set a success message
    session()->flash('message', 'Employee Created Successfully.');
    // Reset filters and close the form
    $this->resetfilter();
    $this->check = false;
    }
   //Reset All input Fields
    public function resetfilter()
    {
        $this->reset(['position', 'department', 'specialist', 'first_name', 'last_name',
         'father_name', 'gender', 'marital_status', 'blood_group', 'date_of_birth',
               'date_of_joining', 'phone', 'emergency_contact', 'email', 'photo',
           'current_address', 'qualification', 'work_experience', 'specialization',
            'note', 'cnic_no', 'basic_salary', 'contract_type', 'work_shift_hours',
         'casual_leave','annual_leave','sick_leave','maternity_leave','paternity_leave',
            'account_title','bank_account','bank_name','branch_code','bank_branch',
            'resume_file','resignation_letter','joining_letter'
        ]);
    }
    //Show Single Data
    public function showEmployee($id)
    {
        // Find the selected employee by ID and set it
        $this->selectedEmployee = employee::findOrFail($id);
        $this->modalVisible = true; // Show the modal
    }

    public function closeModal()
    {
        $this->modalVisible = false; // Hide the modal
        $this->selectedEmployee = null; // Reset selected employee
    }
    //Delete Data From DB
    public function delete($id)
    {
        $employee = employee::find($id);
    
        if ($employee) {
            // Define file paths
            $photoPath = public_path('storage/' . $employee->photo);
            $resumePath = public_path('storage/' . $employee->resume_file);
            $resignationPath = public_path('storage/' . $employee->resignation_letter);
            $joiningPath = public_path('storage/' . $employee->joining_letter);
            // Delete files if they exist
            if ($employee->photo && file_exists($photoPath)) {
                unlink($photoPath);
            }
            if ($employee->resume_file && file_exists($resumePath)) {
                unlink($resumePath);
            }
            if ($employee->resignation_letter && file_exists($resignationPath)) {
                unlink($resignationPath);
            }
            if ($employee->joining_letter && file_exists($joiningPath)) {
                unlink($joiningPath);
            } 
            // Delete the employee record
            $employee->delete();
            // Flash success message
            session()->flash('message', 'Employee data and associated files deleted successfully.');
        } else {
            // Flash Error message
            session()->flash('error', 'Employee not found.');
        }
    }
   //Edit Data to Show Data In Input Fields
    public function edit($id)
    {
           $this->e_id = $id;
           $app = employee::find($id);
           $this->position          = $app->position;
           $this->department        = $app->department ;
           $this->specialist        = $app->specialist ;
           $this->first_name        = $app->first_name ;
           $this->last_name         = $app->last_name ;
           $this->father_name       = $app->father_name ;
           $this->gender            = $app->gender ;
           $this->marital_status    = $app->marital_status ;
           $this->blood_group       = $app->blood_group ;
           $this->date_of_birth     = $app->date_of_birth ;
           $this->date_of_joining   = $app->date_of_joining ;
           $this->phone             = $app->phone ;
           $this->emergency_contact = $app->emergency_contact ;
           $this->email             = $app->email ;
        //    $this->photo             = $app->photo ;
           $this->current_address   = $app->current_address ;
           $this->qualification     = $app->qualification ;
           $this->work_experience   = $app->work_experience ;
           $this->specialization    = $app->specialization ;
           $this->note              = $app->note ;
           $this->cnic_no           = $app->cnic_no ;
           $this->basic_salary      = $app->basic_salary ;
           $this->contract_type     = $app->contract_type ;
           $this->work_shift_hours  = $app->work_shift_hours ;
           $this->casual_leave      = $app->casual_leave;
           $this->annual_leave      = $app->annual_leave ;
           $this->sick_leave        = $app->sick_leave ;
           $this->maternity_leave   = $app->maternity_leave ;
           $this->paternity_leave   = $app->paternity_leave ;
           $this->account_title     = $app->account_title;
           $this->bank_account      = $app->bank_account ;
           $this->bank_name         = $app->bank_name ;
           $this->branch_code       = $app->branch_code ;
           $this->bank_branch       = $app->bank_branch;
        //    $this->resume_file       = $app->resume_file ;
        //    $this->resignation_letter= $app->resignation_letter ;
        //    $this->joining_letter    = $app->joining_letter ;
           //Save And Update Condition
           $this->editMode = true;
    }
    //Update Data in DB
    public function updateinfo()
    {
        // Validate the incoming data
        $validation = $this->validate();
        // Find the employee record
        $employee = employee::findOrFail($this->e_id);
        // Delete existing files if a new file is uploaded
        if ($this->photo && $employee->photo) {
            Storage::disk('public')->delete($employee->photo);
        }
        if ($this->resume_file && $employee->resume_file) {
            Storage::disk('public')->delete($employee->resume_file);
        }
        if ($this->resignation_letter && $employee->resignation_letter) {
            Storage::disk('public')->delete($employee->resignation_letter);
        }
        if ($this->joining_letter && $employee->joining_letter) {
            Storage::disk('public')->delete($employee->joining_letter);
        }
        // Store new files and update paths
        $photoPath = $this->photo ? $this->photo->store('photos', 'public') : $employee->photo;
        $resumePath = $this->resume_file ? $this->resume_file->store('resumes', 'public') : $employee->resume_file;
        $resignationPath = $this->resignation_letter ? $this->resignation_letter->store('resignations', 'public') : $employee->resignation_letter;
        $joiningPath = $this->joining_letter ? $this->joining_letter->store('joining_letters', 'public') : $employee->joining_letter;
        // Update the database record
        $employee->update(array_merge($validation, [
            'photo' => $photoPath,
            'resume_file' => $resumePath,
            'resignation_letter' => $resignationPath,
            'joining_letter' => $joiningPath,
        ]));
        // Provide feedback to the user
        session()->flash('message', 'Employee Updated Successfully.');
        // Reset component state
        $this->resetfilter();
        $this->editMode = false;
        $this->check = true;
    }
}