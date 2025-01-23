<div>
    <link href="/css/card.css" rel="stylesheet">
    @if ($check == true) 
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col">
                {{-- <h3 class="text-info">{{ env('APP_NAME') }} HRM</h3> --}}
                <div class="custom-card card">
                    <div class="card-header text-light text-center">
                        <h5>{{ $editMode ? 'Update' : 'Create' }} Human Resource Management System</h5> 
                    </div>
                    <div class="card-body">
                            <form wire:submit.prevent="{{ $editMode ? 'updateinfo()' : 'saveinfo()' }}"> 
                                <div class="row">
                                    <div class="col-md-4 form-group">
                                        <select wire:model="position" class="form-control form-control-sm">
                                            <option value="" selected>Employe Position</option>
                                            @foreach ($positions as $row)
                                                <option value="{{ $row }}">{{ $row }}</option>
                                            @endforeach
                                        </select>
                                        @error('position') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                    <div class="col-md-4 form-group">
                                        <select wire:model="department" class="form-control form-control-sm">
                                            <option value="" selected>Department</option>
                                            <option value="ICU">ICU</option>
                                            <option value="OPD">OPD</option>
                                            <option value="IPD">IPD</option>
                                            <option value="Other">Other</option>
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
                                        <div class="row">
                                            <div class="col-md-4 mt-2"><strong class="text-secondary">Birth Date</strong></div>
                                            <div class="col-md-8"><input type="date" wire:model="date_of_birth" class="form-control form-control-sm" placeholder="Birth Date"></div>
                                            @error('date_of_birth') <span class="text-danger">{{ $message }}</span> @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-4 form-group">
                                        <div class="row">
                                            <div class="col-md-4 mt-2"><strong class="text-secondary">Join Date</strong></div>
                                            <div class="col-md-8"><input type="date" wire:model="date_of_joining" class="form-control form-control-sm" placeholder="Joining Date"></div>
                                            @error('date_of_joining') <span class="text-danger">{{ $message }}</span> @enderror
                                        </div>
 
                                    </div>
                                    <div class="col-md-4 form-group">
                                        <div class="row">
                                            <div class="col-md-4 mt-2"><strong class="text-secondary">Phone No</strong></div>
                                            <div class="col-md-8"><input type="number" wire:model="phone" class="form-control form-control-sm" placeholder="Phone No"></div>
                                            @error('phone') <span class="text-danger">{{ $message }}</span> @enderror
                                        </div>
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
                                            <option value="Contract">Contract</option>
                                            <option value="Part_time">Part Time</option>
                                            <option value="Probation">Probation</option>
                                        </select>
                                        @error('contract_type') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                    <div class="col-md-4 form-group">
                                        <input type="number" wire:model="work_shift_hours" class="form-control form-control-sm" placeholder="Working Hours">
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
                                    <div  onclick="@this.call('editModefalse'); @this.call('false'); @this.call('resetfilter')" class="btn btn-secondary btn-sm">Cancel</div>
                                </div>
                            </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @else
    @if (session()->has('message'))
       <div class="container-fluid">
        <div class="row justify-content-end">
            <div class="col-md-4">
                <div class="alert shadow alert-sm" style="max-width: 300px;border-radius : 30px;animation : slide-in-right 0.5s forwards">
                    <span>{{ session('message') }}</span>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                    </button>
                   </div>
            </div>
        </div>
       </div>
    @endif
    <div class="container-fluid" >
                <div class="row">
                    <div class="col"> 
                        <h3 class="text-info">{{ env('APP_NAME') }} HRM</h3>
                        <div class="custom-card card">
                            <div class="card-header card-header-sm text-center">
                                {{-- Show Position In tab --}}
                                <div class="">
                                    <div class="text-start" style="float: left">
                                        <button type="button" wire:click="set_filter('all')"
                                        class="btn {{ $selectedFilter === 'all' ? 'btn-light' : 'btn-outline-light' }} btn-sm mr-2" style="border-radius : 15px">All</button>
                                    @foreach ($positions as $filter)
                                        <button type="button" wire:click="set_filter('{{ $filter }}')"
                                        class="btn {{ $selectedFilter === $filter ? 'btn-light' : 'btn-outline-light' }} btn-sm mr-2" style="border-radius : 15px">{{ ($filter) }}</button>
                                    @endforeach
                                    </div>
                                    <div class="text-end" style="float: right">
                                        <div onclick="@this.call('true'); @this.call('resetfilter')" class="btn btn-outline-light btn-sm" style="border-radius : 15px">Add New</div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <table class="table responsive table-xs" >
                                    <tr>
                                        <th>ID</th>
                                        <th>Position</th>
                                        <th>Photo</th>
                                        <th>Name</th>
                                        <th>Father Name</th>
                                        <th>E-Mail</th>
                                        <th>Action</th>
                                    </tr>
                                    @forelse ($employe as $row)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $row->position }}</td>
                                            <td>
                                                @if($row->photo)
                                                    <img src="{{ asset('storage/' . $row->photo) }}" onclick="window.open(this.src, '_blank')" alt="" style="width: 40px;height:40px;border-radius:40px">
                                                @else
                                                    <span>No Photo</span>
                                                @endif
                                            </td>
                                            <td>{{ $row->first_name .' '. $row->last_name}}</td>
                                            <td>{{ $row->father_name }}</td>
                                            <td>{{ $row->email }}</td>
                                            <td>
                                                <button wire:click="showEmployee({{ $row->id }})" class="btn btn-outline-warning btn-rounded"><i class="fa-regular fa-eye"></i></button>
                                                <button onclick="@this.call('true');@this.call('edit',({{ $row->id }}))" class="btn btn-outline-info btn-rounded"><i class="fas fa-pen"></i></button>
                                                <div title="delete request" onclick="return confirm('Are You Sure ?')"
                                                wire:click="delete({{ $row->id }})" class="btn btn-outline-danger btn-rounded"><i class="fas fa-trash"></i></div>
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
                                    </tr>
                                    @endforelse
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>       
    @endif
    <!-- Modal for Viewing Employee Details -->
    @if ($modalVisible)
        <div class="modal fade show d-block" tabindex="-1" role="dialog" aria-hidden="true" style="background: rgba(0, 0, 0, 0.5);">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Employee Details</h5>
                        <button type="button" class="close" wire:click="closeModal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body" style="max-height: 400px; overflow-y: auto;font-size:13px">
                        @if ($selectedEmployee)
                        <div class="row my-2">
                            <div class="col-md-9">
                                <h5 class="mt-2">
                                    {{ $selectedEmployee->first_name .' '. $selectedEmployee->last_name }} <br> {{ $selectedEmployee->father_name }}
                                </h5>
                            </div>
                            <div class="col-md-3">
                                @if($selectedEmployee->photo)
                                    <img src="{{ asset('storage/' . $selectedEmployee->photo) }}" onclick="window.open(this.src, '_blank')" alt="" class="border-0 shadow rounded"  style="width: 80px;height:80px;">
                                @else
                                    <span>No Photo</span>
                                @endif
                            </div>
                        </div>
                        <table class="table responsive table-sm" >
                            <tbody>
                                <tr>
                                    <th>Position</th>
                                    <td>{{ $selectedEmployee->position }}</td>
                                </tr>
                                <tr>
                                    <th>Department</th>
                                    <td>{{ $selectedEmployee->department }}</td>
                                </tr>
                                <tr>
                                    <th>E-Mail</th>
                                    <td>{{ $selectedEmployee->email }}</td>
                                </tr>
                                <tr>
                                    <th>Gender</th>
                                    <td>{{ $selectedEmployee->gender }}</td>
                                </tr>
                                <tr>
                                    <th>Marital Status</th>
                                    <td>{{ $selectedEmployee->marital_status }}</td>
                                </tr>
                                <tr>
                                    <th>Blood Group</th>
                                    <td>{{ $selectedEmployee->blood_group }}</td>
                                </tr>
                                <tr>
                                    <th>DOB</th>
                                    <td>{{ $selectedEmployee->date_of_birth }}</td>
                                </tr>
                                <tr>
                                    <th>DOJ</th>
                                    <td>{{ $selectedEmployee->date_of_joining }}</td>
                                </tr>
                                <tr>
                                    <th>Phone</th>
                                    <td>{{ $selectedEmployee->phone }}</td>
                                </tr>
                                <tr>
                                    <th>Emergency Contact</th>
                                    <td>{{ $selectedEmployee->emergency_contact }}</td>
                                </tr>
                                <tr>
                                    <th>Specialist</th>
                                    <td>{{ $selectedEmployee->specialist }}</td>
                                </tr>
                                <tr>
                                    <th>Current Address</th>
                                    <td>{{ $selectedEmployee->current_address }}</td>
                                </tr>
                                <tr>
                                    <th>Work Experience</th>
                                    <td>{{ $selectedEmployee->work_experience }}</td>
                                </tr>
                                <tr>
                                    <th>Specialization</th>
                                    <td>{{ $selectedEmployee->specialization }}</td>
                                </tr>
                                <tr>
                                    <th>Note</th>
                                    <td>{{ $selectedEmployee->note }}</td>
                                </tr>
                                <tr>
                                    <th>CNIC</th>
                                    <td>{{ $selectedEmployee->cnic_no }}</td>
                                </tr>
                                <tr>
                                    <th>Salary</th>
                                    <td>{{ $selectedEmployee->basic_salary }}</td>
                                </tr>
                                <tr>
                                    <th>Contract</th>
                                    <td>{{ $selectedEmployee->contract_type }}</td>
                                </tr>
                                <tr>
                                    <th>Shift</th>
                                    <td>{{ $selectedEmployee->work_shift_hours }} Hours</td>
                                </tr>
                                <tr>
                                    <th>Casual Leave</th>
                                    <td>{{ $selectedEmployee->casual_leave }}</td>
                                </tr>
                                <tr>
                                    <th>Annual Leave</th>
                                    <td>{{ $selectedEmployee->annual_leave }}</td>
                                </tr>
                                <tr>
                                    <th>Sick Leave</th>
                                    <td>{{ $selectedEmployee->sick_leave }}</td>
                                </tr>
                                <tr>
                                    <th>Maternity Leave</th>
                                    <td>{{ $selectedEmployee->maternity_leave }}</td>
                                </tr>
                                <tr>
                                    <th>Paternity Leave</th>
                                    <td>{{ $selectedEmployee->paternity_leave }}</td>
                                </tr>
                                <tr>
                                    <th>Account Title</th>
                                    <td>{{ $selectedEmployee->account_title }}</td>
                                </tr>
                                <tr>
                                    <th>Bank Account No</th>
                                    <td>{{ $selectedEmployee->bank_account }}</td>
                                </tr>
                                <tr>
                                    <th>Bank Name</th>
                                    <td>{{ $selectedEmployee->bank_name }}</td>
                                </tr>
                                <tr>
                                    <th>Branch Code</th>
                                    <td>{{ $selectedEmployee->branch_code }}</td>
                                </tr>
                                <tr>
                                    <th>Bank Branch Name</th>
                                    <td>{{ $selectedEmployee->bank_branch }}</td>
                                </tr>
                                <tr>
                                    <th>Resume file</th>
                                    <td>
                                        @if($selectedEmployee->resume_file)
                                        <img src="{{ asset('storage/' . $selectedEmployee->resume_file) }}" onclick="window.open(this.src, '_blank')" alt="" class="rounded" style="width: 50px;height:50px">
                                        @else
                                        <span>No Photo</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Resignation Letter file</th>
                                    <td>
                                        @if($selectedEmployee->resignation_letter)
                                        <img src="{{ asset('storage/' . $selectedEmployee->resignation_letter) }}" onclick="window.open(this.src, '_blank')" alt="" class="rounded" style="width: 50px;height:50px">
                                        @else
                                        <span>No Photo</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Joining Letter file</th>
                                    <td>
                                        @if($selectedEmployee->joining_letter)
                                        <img src="{{ asset('storage/' . $selectedEmployee->joining_letter) }}" onclick="window.open(this.src, '_blank')" alt="" class="rounded" style="width: 50px;height:50px">
                                        @else
                                        <span>No Photo</span>
                                        @endif
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        @endif
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary btn-sm" wire:click="closeModal">Close</button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
