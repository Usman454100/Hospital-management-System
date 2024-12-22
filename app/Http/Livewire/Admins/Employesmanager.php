<?php

namespace App\Http\Livewire\Admins;

use Livewire\Component;
use App\Models\Role;
use App\Models\employemanager;
use Livewire\WithFileUploads;
class Employesmanager extends Component
{
    use WithFileUploads;// For photo upload
    // public $photoPreview = null; // For photo preview
    public $role,$department,$specialist,$first_name, $last_name,  $father_name, 
           $gender, $marital_status, $blood_group,$date_of_birth,$date_of_joining,
           $phone, $emergency_contact, $email, $photo, $current_address, $qualification,
           $work_experience, $specialization, $note, $cnic_no, $basic_salary, $contract_type,
           $work_shift_hours, $e_id;


           //Create A TABs
           public $_page;
           public $_filter;
           public $selectedFilter;
           //Update Condition
           public $editMode = false;


           //For Create A Tab
           public function mount()
           {
               $this->_page = 'index';
               $this->_filter = 'all';
           }
           public function set_filter($filter)
           {
               $this->_filter = $filter;
           }


          // Show All Data
          public function render()
          {      
          $this->selectedFilter = $this->_filter;
          $positions = ["admin", "accountant", "receptionist", "doctor", "pharmacist", "pathologist", "radiologist", "patient"];
          if ($this->_page == "index") {
          if ($this->_filter == "all") {
            $this->employe = employemanager::all();
            } else {
            $this->employe = employemanager::where('role', $this->_filter)->get();
            }
            return view('livewire.admins.employesmanager', [
            'roles' => Role::all(),
            'positions' => $positions
            ])->layout('admins.layouts.app');

    }  
}


    //Save Data in DB
    public function saveinfo()
    {
        $validation = $this->validate([
            'role'             => 'required',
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
            'work_shift_hours' => 'required|integer|min:1|max:24',
        ]);
       //Photo Pathe
        $photoPath = $this->photo ? $this->photo->store('photos', 'public') : null;
       //Save Data
        employemanager::create(array_merge($validation, ['photo' => $photoPath]));
        session()->flash('message', 'Employee Created Successfully.');
        $this->resetfilter();
    }


   //Reset All input Fields
    public function resetfilter()
    {
        $this->reset(['role', 'department', 'specialist', 'first_name', 'last_name',
         'father_name', 'gender', 'marital_status', 'blood_group', 'date_of_birth',
               'date_of_joining', 'phone', 'emergency_contact', 'email', 'photo',
           'current_address', 'qualification', 'work_experience', 'specialization',
            'note', 'cnic_no', 'basic_salary', 'contract_type', 'work_shift_hours']);
            // $this->photoPreview = null;
    }


    //Delete Data From DB
    public function delete($id)
    {
    $employee = employemanager::find($id);
    if ($employee && $employee->photo) {
        $photoPath = public_path('storage/' . $employee->photo);
        if (file_exists($photoPath)) {
            unlink($photoPath); // Remove the file
        }}
    $employee->delete();
    session()->flash('message', 'Employee Data and photo deleted successfully.');
    }


   //Edit Data to Show Data In Input Fields
    public function edit($id)
    {
           $this->e_id = $id;
           $app = employemanager::find($id);
           $this->role              = $app->role;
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
           $this->photo             = $app->photo ;
        //    $this->photoPreview      = asset('storage/' . $app->photo); // Set preview
           $this->current_address   = $app->current_address ;
           $this->qualification     = $app->qualification ;
           $this->work_experience   = $app->work_experience ;
           $this->specialization    = $app->specialization ;
           $this->note              = $app->note ;
           $this->cnic_no           = $app->cnic_no ;
           $this->basic_salary      = $app->basic_salary ;
           $this->contract_type     = $app->contract_type ;
           $this->work_shift_hours  =$app->work_shift_hours ;
           //Save And Update Condition
           $this->editMode = true;
    }


    //Update Data in DB
    public function updateinfo()
    {
        $validation = $this->validate([
            'role'             => 'required',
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
            'photo'            => 'required|image|max:1024',
            'current_address'  => 'required|string|max:500',
            'qualification'    => 'required|string|max:255',
            'work_experience'  => 'required|string|max:255',
            'specialization'   => 'required|string|max:255',
            'note'             => 'required|string|max:1000',
            'cnic_no'          => 'required',
            'basic_salary'     => 'required|numeric|min:0',
            'contract_type'    => 'required', 
            'work_shift_hours' => 'required|integer|min:1|max:24',
        ]);
       //Photo Pathe
       $employee = employemanager::findOrFail($this->e_id);
       $photoPath = $this->photo ? $this->photo->store('photos', 'public') : $employee->photo;

       $employee->update(array_merge($validation, ['photo' => $photoPath]));
        session()->flash('message', 'Employee Updated Successfully.');
        $this->resetfilter();
        //save And Update Condition
        $this->editMode = false;
    }
}
