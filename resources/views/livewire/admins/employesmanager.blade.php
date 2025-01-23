<div>
    {{-- @if ($check == false) --}}
    <div class="container">
        <div class="row justify-content-center">
            <div class="col">
                <h3 class="text-info">{{ env('APP_NAME') }} HRM</h3>
                <div class="card">
                    <div class="card-header bg-dark text-white text-center">
                        <h5>{{ $editMode ? 'Update' : 'Create' }} HRM</h5>
                    </div>
                    <div class="card-body">
                            <form wire:submit.prevent="{{ $editMode ? 'updateinfo()' : 'saveinfo()' }}"> 
                                <div class="row">
                                    <div class="col-md-4 form-group">
                                        <select wire:model="role" class="form-control form-control-sm">
                                            <option value="" selected>User Role</option>
                                            @foreach ($roles as $row)
                                                <option value="{{ $row->name }}">{{ $row->name }}</option>
                                            @endforeach
                                        </select>
                                        @error('role') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                    <div class="col-md-4 form-group">
                                        <select wire:model="department" class="form-control form-control-sm">
                                            <option value="" selected>Department</option>
                                            <option value="Cardiology">Cardiology</option>
                                            <option value="Oncology">Oncology</option>
                                            <option value="Orthopedics">Orthopedics</option>
                                            <option value="Pediatrics">Pediatrics</option>
                                            <option value="Neurology">Neurology</option>
                                            <option value="Psychiatry">Psychiatry</option>
                                            <option value="Radiologist">Radiologist</option>
                                            <option value="Dermatology">Dermatology</option>
                                        </select>
                                        @error('department') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                    <div class="col-md-4 form-group">
                                        <input type="text" wire:model="specialist" class="form-control form-control-sm" placeholder="Specialist">
                                         @error('specialist') <span class="text-danger">{{ $message }}</span> @enderror
                                     </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4 form-group">
                                       <input type="text" wire:model="first_name" class="form-control form-control-sm" placeholder="First Name">
                                        @error('first_name') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                    <div class="col-md-4 form-group">
                                        <input type="text" wire:model="last_name" class="form-control form-control-sm" placeholder="Last Name">
                                        @error('last_name') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                    <div class="col-md-4 form-group">
                                        <input type="text" wire:model="father_name" class="form-control form-control-sm" placeholder="Father Name">
                                        @error('father_name') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4 form-group">
                                        <select wire:model="gender" class="form-control form-control-sm">
                                            <option value="" selected>Gender</option>
                                            <option value="Male">Male</option>
                                            <option value="Female">Female</option>
                                            <option value="Other">Other</option>
                                        </select>
                                        @error('gender') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                    <div class="col-md-4 form-group">
                                        <select wire:model="marital_status" class="form-control form-control-sm">
                                            <option value="" selected>Martial Status</option>
                                            <option value="Single">Single</option>
                                            <option value="Married">Married</option>
                                            <option value="Divorced">Divorced</option>
                                        </select>
                                        @error('marital_status') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                    <div class="col-md-4 form-group">
                                        <select wire:model="blood_group" class="form-control form-control-sm">
                                            <option value="" selected>Blood Group</option>
                                            <option value="A+" class="text-red">A+</option>
                                            <option value="A-" class="text-red">A-</option>
                                            <option value="B+" class="text-red">B+</option>
                                            <option value="B-" class="text-red">B-</option>
                                            <option value="AB-" class="text-red">AB-</option>
                                            <option value="AB+" class="text-red">AB+</option>
                                        </select>
                                        @error('blood_group') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4 form-group">
                                        <label class="text-secondary">Birth Date</label>
                                       <input type="date" wire:model="date_of_birth" class="form-control form-control-sm" placeholder="Birth Date">
                                        @error('date_of_birth') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                    <div class="col-md-4 form-group">
                                        <label class="text-secondary">Joining Date</label>
                                        <input type="date" wire:model="date_of_joining" class="form-control form-control-sm" placeholder="Joining Date">
                                        @error('date_of_joining') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                    <div class="col-md-4 form-group">
                                        <label class="text-secondary">Phone No</label>
                                        <input type="number" wire:model="phone" class="form-control form-control-sm" placeholder="Phone No">
                                        @error('phone') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4 form-group">
                                       <input type="number" wire:model="emergency_contact" class="form-control form-control-sm" placeholder="Emergency Contact">
                                        @error('emergency_contact') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                    <div class="col-md-4 form-group">
                                        <input type="email" wire:model="email" class="form-control form-control-sm" placeholder="E-Mail">
                                        @error('email') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                    <div class="col-md-4 form-group">
                                        <input type="file" wire:model="{{ 'photo' }}" class="form-control form-control-sm">
                                        @error('photo') <span class="text-danger">{{ $message }}</span> @enderror
                                    {{-- New Photo Preview  --}}
                                    @if ($photo)
                                        <img src="{{ $photo->temporaryUrl() }}" 
                                         class="w-32 h-32 object-cover" width="150px" height="150px">    
                                    @endif
                                </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4 form-group">
                                       <input type="text" wire:model="current_address" class="form-control form-control-sm" placeholder="Current Address">
                                        @error('current_address') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                    <div class="col-md-4 form-group">
                                        <input type="text" wire:model="qualification" class="form-control form-control-sm" placeholder="Qualification">
                                        @error('qualification') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                    <div class="col-md-4 form-group">
                                        <input type="text" wire:model="work_experience" class="form-control form-control-sm" placeholder="Work Experience">
                                        @error('work_experience') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4 form-group">
                                       <input type="text" wire:model="specialization" class="form-control form-control-sm" placeholder="Specialization">
                                        @error('specialization') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                    <div class="col-md-4 form-group">
                                        <input type="text" wire:model="cnic_no" class="form-control form-control-sm" placeholder="CNIC No">
                                        @error('cnic_no') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                    <div class="col-md-4 form-group">
                                        <input type="text" wire:model="note" class="form-control form-control-sm" placeholder="Note">
                                        @error('note') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <h5>Payroll</h5>
                                <div class="row">
                                    <div class="col-md-4 form-group">
                                       <input type="number" wire:model="basic_salary" class="form-control form-control-sm" placeholder="Salary">
                                        @error('basic_salary') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                    <div class="col-md-4 form-group">
                                        <select wire:model="contract_type" class="form-control form-control-sm">
                                            <option value="" selected>Contract Type</option>
                                            <option value="Permanent">Permanent</option>
                                            <option value="Probation">Probation</option>
                                        </select>
                                        @error('contract_type') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                    <div class="col-md-4 form-group">
                                        <input type="number" wire:model="work_shift_hours" class="form-control form-control-sm" placeholder="Shift Hours">
                                        @error('work_shift_hours') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <h5>Leaves Count</h5>
                                <div class="row">
                                    <div class="col-md-4 form-group">
                                       <input type="number" wire:model="casual_leave" class="form-control form-control-sm" placeholder="Casual Leave">
                                        @error('casual_leave') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                    <div class="col-md-4 form-group">
                                        <input type="number" wire:model="annual_leave" class="form-control form-control-sm" placeholder="Annual Leave">
                                        @error('annual_leave') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                    <div class="col-md-4 form-group">
                                        <input type="number" wire:model="sick_leave" class="form-control form-control-sm" placeholder="Sick Leave">
                                        @error('sick_leave') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                    <div class="col-md-4 form-group">
                                        <input type="number" wire:model="maternity_leave" class="form-control form-control-sm" placeholder="Maternity Leave">
                                        @error('maternity_leave') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                    <div class="col-md-4 form-group">
                                        <input type="number" wire:model="paternity_leave" class="form-control form-control-sm" placeholder="Paternity Leave">
                                        @error('paternity_leave') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <h5>Bank Account Details</h5>
                                <div class="row">
                                    <div class="col-md-4 form-group">
                                       <input type="text" wire:model="account_title" class="form-control form-control-sm" placeholder="Account Title">
                                        @error('account_title') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                    <div class="col-md-4 form-group">
                                        <input type="text" wire:model="bank_account" class="form-control form-control-sm" placeholder="Bank Account No">
                                        @error('bank_account') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                    <div class="col-md-4 form-group">
                                        <input type="text" wire:model="bank_name" class="form-control form-control-sm" placeholder="Bank Name">
                                        @error('bank_name') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                    <div class="col-md-4 form-group">
                                        <input type="text" wire:model="branch_code" class="form-control form-control-sm" placeholder="Branch Code">
                                        @error('branch_code') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                    <div class="col-md-4 form-group">
                                        <input type="text" wire:model="bank_branch" class="form-control form-control-sm" placeholder="Bank Branch Name">
                                        @error('bank_branch') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <h5>Upload Documents</h5> 
                                <div class="row">
                                    <div class="col-md-4 form-group">
                                        <label class="text-secondary">Resume file</label>
                                       <input type="file" wire:model="resume_file" class="form-control form-control-sm" placeholder="Resume file">
                                        @error('resume_file') <span class="text-danger">{{ $message }}</span> @enderror
                                    {{-- New Photo Preview  --}}
                                    @if ($resume_file)
                                    <img src="{{ $resume_file->temporaryUrl() }}" 
                                     class="w-32 h-32 object-cover" width="150px" height="150px">    
                                    @endif
                                    </div>
                                    <div class="col-md-4 form-group">
                                        <label class="text-secondary">Resignation Letter  file</label>
                                        <input type="file" wire:model="resignation_letter" class="form-control form-control-sm" placeholder="Resignation Letter  file">
                                        @error('resignation_letter') <span class="text-danger">{{ $message }}</span> @enderror
                                    {{-- New Resignation Letter  file Preview  --}}
                                    @if ($resignation_letter)
                                    <img src="{{ $resignation_letter->temporaryUrl() }}" 
                                     class="w-32 h-32 object-cover" width="150px" height="150px">    
                                    @endif
                                    </div>
                                    <div class="col-md-4 form-group">
                                        <label class="text-secondary">Joining Letter file</label>
                                        <input type="file" wire:model="joining_letter" class="form-control form-control-sm" placeholder="Joining Letter">
                                        @error('joining_letter') <span class="text-danger">{{ $message }}</span> @enderror
                                    {{-- New Joining Letter file Preview  --}}
                                    @if ($joining_letter)
                                    <img src="{{ $joining_letter->temporaryUrl() }}" 
                                     class="w-32 h-32 object-cover" width="150px" height="150px">    
                                    @endif
                                    </div>
                                </div>
                                <div class="form-group">
                                    <button type="submit" class="btn btn-primary btn-sm">{{ $editMode ? 'Update' : 'Save' }}</button>
                                    <div wire:click="true()" class="btn btn-secondary btn-sm">Cancel</div>
                                </div>
                            </form>
                    </div>
                </div>
            </div>
    {{-- @else --}}
    <div class="container" >
                <div class="row">
                    <div class="col"> 
                        <h3 class="text-info">{{ env('APP_NAME') }} HRM</h3>
                        <div class="card">
                            <div class="card-header bg-dark text-white text-center">
                                {{-- Show Roles In tab --}}
                        <div class="text-start my-2">
                            <button type="button" wire:click="set_filter('all')"
                            class="btn {{ $selectedFilter === 'all' ? 'btn-outline-primary' : 'btn-outline-light' }} btn-sm mr-2">All</button>
                        @foreach ($positions as $filter)
                            <button type="button" wire:click="set_filter('{{ $filter }}')"
                            class="btn {{ $selectedFilter === $filter ? 'btn-outline-primary' : 'btn-outline-light' }} btn-sm mr-2">{{ ($filter) }}</button>
                        @endforeach
                        {{-- <div wire:click="false()" class="btn btn-primary btn-sm">Add New</div> --}}
                        </div>
                            </div>
                            <div class="card-body" style="overflow: scroll;display: grid;">
                            @if (session()->has('message'))
                               <div class="alert alert-success">
                               {{ session('message') }}
                               <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                               <span aria-hidden="true">&times;</span>
                               </button>
                              </div>
                            @endif
                                <table class="table responsive table-xs">
                                    <tr>
                                        <th>ID</th>
                                        <th>Role</th>
                                        <th>Photo</th>
                                        <th>Department</th>
                                        <th>First Name</th>
                                        <th>Last Name</th>
                                        <th>E-Mail</th>
                                        <th>Father Name</th>
                                        <th>Gender</th>
                                        <th>Marital Status</th>
                                        <th>Blood Group</th>
                                        <th>DOB</th>
                                        <th>DOJ</th>
                                        <th>Phone</th>
                                        <th>Emergency Contact</th>
                                        <th>Specialist</th>
                                        <th>Current Address</th>
                                        <th>Qualification</th>
                                        <th>Work Experience</th>
                                        <th>Specialization</th>
                                        <th>Note</th>
                                        <th>CNIC</th>
                                        <th>Salary</th>
                                        <th>Contract</th>
                                        <th>Shift</th>
                                        <th>Casual Leave</th>
                                        <th>Annual Leave</th>
                                        <th>Sick Leave</th>
                                        <th>Maternity Leave</th>
                                        <th>Paternity Leave</th>
                                        <th>Account Title</th>
                                        <th>Bank Account No</th>
                                        <th>Bank Name</th>
                                        <th>Branch Code</th>
                                        <th>Bank Branch Name</th>
                                        <th>Resume file</th>
                                        <th>Resignation Letter  file</th>
                                        <th>Joining Letter file</th>
                                        <th>Action</th>
                                    </tr>
                                    @forelse ($employe as $row)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $row->role }}</td>
                                            <td>
                                                @if($row->photo)
                                                    <img src="{{ asset('storage/' . $row->photo) }}" onclick="window.open(this.src, '_blank')" alt="" class="rounded" style="width: 50px;height:50px">
                                                @else
                                                    <span>No Photo</span>
                                                @endif
                                            </td>
                                            <td>{{ $row->department }}</td>
                                            <td>{{ $row->first_name }}</td>
                                            <td>{{ $row->last_name }}</td>
                                            <td>{{ $row->email }}</td>
                                            <td>{{ $row->father_name }}</td>
                                            <td>{{ $row->gender }}</td>
                                            <td>{{ $row->marital_status }}</td>
                                            <td>{{ $row->blood_group }}</td>
                                            <td>{{ $row->date_of_birth }}</td>
                                            <td>{{ $row->date_of_joining }}</td>
                                            <td>{{ $row->phone }}</td>
                                            <td>{{ $row->emergency_contact }}</td>
                                            <td>{{ $row->specialist }}</td>
                                            <td>{{ $row->current_address }}</td>
                                            <td>{{ $row->qualification }}</td>
                                            <td>{{ $row->work_experience }}</td>
                                            <td>{{ $row->specialization }}</td>
                                            <td>{{ $row->note }}</td>
                                            <td>{{ $row->cnic_no }}</td>
                                            <td>{{ $row->basic_salary }}</td>
                                            <td>{{ $row->contract_type }}</td>
                                            <td>{{ $row->work_shift_hours }}</td>
                                            <td>{{ $row->casual_leave }}</td>
                                            <td>{{ $row->annual_leave }}</td>
                                            <td>{{ $row->sick_leave }}</td>
                                            <td>{{ $row->maternity_leave }}</td>
                                            <td>{{ $row->paternity_leave }}</td>
                                            <td>{{ $row->account_title }}</td>
                                            <td>{{ $row->bank_account }}</td>
                                            <td>{{ $row->bank_name }}</td>
                                            <td>{{ $row->branch_code }}</td>
                                            <td>{{ $row->bank_branch }}</td>
                                            <td>
                                                @if($row->resume_file)
                                                    <img src="{{ asset('storage/' . $row->resume_file) }}" onclick="window.open(this.src, '_blank')" alt="" class="rounded" style="width: 50px;height:50px">
                                                @else
                                                    <span>No Photo</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($row->resignation_letter)
                                                    <img src="{{ asset('storage/' . $row->resignation_letter) }}" onclick="window.open(this.src, '_blank')" alt="" class="rounded" style="width: 50px;height:50px">
                                                @else
                                                    <span>No Photo</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($row->joining_letter)
                                                    <img src="{{ asset('storage/' . $row->joining_letter) }}" onclick="window.open(this.src, '_blank')" alt="" class="rounded" style="width: 50px;height:50px">
                                                @else
                                                    <span>No Photo</span>
                                                @endif
                                            </td>
                                            <td><div title="delete request" onclick="return confirm('Are You Sure ?')"
                                                wire:click="delete({{ $row->id }})" class="btn btn-outline-danger btn-rounded"><i class="fas fa-trash"></i></div>
                                                <button wire:click="edit({{ $row->id }}) {{ $this->check = false }}"class="btn btn-outline-info btn-rounded"><i class="fas fa-pen"></i></button>
                                            </td>
                                        </tr>
                                    @empty
                                    <tr>
                                        <td colspane="7" class="text-warning">{{ __('Null') }}</td>
                                        <td colspane="7" class="text-warning">{{ __('Null') }}</td>
                                        <td colspane="7" class="text-warning">{{ __('Null') }}</td>
                                        <td colspane="7" class="text-warning">{{ __('Null') }}</td>
                                        <td colspane="7" class="text-warning">{{ __('Null') }}</td>
                                        <td colspane="7" class="text-warning">{{ __('Null') }}</td>
                                        <td colspane="7" class="text-warning">{{ __('Null') }}</td>
                                        <td colspane="7" class="text-warning">{{ __('Null') }}</td>
                                        <td colspane="7" class="text-warning">{{ __('Null') }}</td>
                                        <td colspane="7" class="text-warning">{{ __('Null') }}</td>
                                        <td colspane="7" class="text-warning">{{ __('Null') }}</td>
                                        <td colspane="7" class="text-warning">{{ __('Null') }}</td>
                                        <td colspane="7" class="text-warning">{{ __('Null') }}</td>
                                        <td colspane="7" class="text-warning">{{ __('Null') }}</td>
                                        <td colspane="7" class="text-warning">{{ __('Null') }}</td>
                                        <td colspane="7" class="text-warning">{{ __('Null') }}</td>
                                        <td colspane="7" class="text-warning">{{ __('Null') }}</td>
                                        <td colspane="7" class="text-warning">{{ __('Null') }}</td>
                                        <td colspane="7" class="text-warning">{{ __('Null') }}</td>
                                        <td colspane="7" class="text-warning">{{ __('Null') }}</td>
                                        <td colspane="7" class="text-warning">{{ __('Null') }}</td>
                                        <td colspane="7" class="text-warning">{{ __('Null') }}</td>
                                        <td colspane="7" class="text-warning">{{ __('Null') }}</td>
                                        <td colspane="7" class="text-warning">{{ __('Null') }}</td>
                                        <td colspane="7" class="text-warning">{{ __('Null') }}</td>
                                        <td colspane="7" class="text-warning">{{ __('Null') }}</td>
                                        <td colspane="7" class="text-warning">{{ __('Null') }}</td>
                                        <td colspane="7" class="text-warning">{{ __('Null') }}</td>
                                        <td colspane="7" class="text-warning">{{ __('Null') }}</td>
                                        <td colspane="7" class="text-warning">{{ __('Null') }}</td>
                                        <td colspane="7" class="text-warning">{{ __('Null') }}</td>
                                        <td colspane="7" class="text-warning">{{ __('Null') }}</td>
                                        <td colspane="7" class="text-warning">{{ __('Null') }}</td>
                                        <td colspane="7" class="text-warning">{{ __('Null') }}</td>
                                        <td colspane="7" class="text-warning">{{ __('Null') }}</td>
                                        <td colspane="7" class="text-warning">{{ __('Null') }}</td>
                                        <td colspane="7" class="text-warning">{{ __('Null') }}</td>
                                        <td colspane="7" class="text-warning">{{ __('Null') }}</td>
                                        <td colspane="7" class="text-warning">{{ __('Null') }}</td>
                                    </tr>
                                    @endforelse
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>       
    {{-- @endif --}}
</div>
