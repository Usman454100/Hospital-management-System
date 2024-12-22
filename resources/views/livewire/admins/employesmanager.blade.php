<div>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col">
                <h3 class="text-info">{{ env('APP_NAME') }} Employe Basic Info</h3>
                <div class="card">
                    <div class="card-header bg-dark text-white text-center">
                        <h5>{{ $editMode ? 'Update' : 'Create' }} Employe Basic Info</h5>
                    </div>
                    <div class="card-body">
                            <form wire:submit.prevent="{{ $editMode ? 'updateinfo()' : 'saveinfo()' }}">
                                <div class="row">
                                    <div class="col-md-4 form-group">
                                        <select wire:model="role" class="form-control">
                                            <option value="" selected>User Role</option>
                                            @foreach ($roles as $row)
                                                <option value="{{ $row->name }}">{{ $row->name }}</option>
                                            @endforeach
                                        </select>
                                        @error('role') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                    <div class="col-md-4 form-group">
                                        <select wire:model="department" class="form-control">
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
                                        <input type="text" wire:model="specialist" class="form-control" placeholder="Specialist">
                                         @error('specialist') <span class="text-danger">{{ $message }}</span> @enderror
                                     </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4 form-group">
                                       <input type="text" wire:model="first_name" class="form-control" placeholder="First Name">
                                        @error('first_name') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                    <div class="col-md-4 form-group">
                                        <input type="text" wire:model="last_name" class="form-control" placeholder="Last Name">
                                        @error('last_name') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                    <div class="col-md-4 form-group">
                                        <input type="text" wire:model="father_name" class="form-control" placeholder="Father Name">
                                        @error('father_name') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4 form-group">
                                        <select wire:model="gender" class="form-control">
                                            <option value="" selected>Gender</option>
                                            <option value="Male">Male</option>
                                            <option value="Female">Female</option>
                                            <option value="Other">Other</option>
                                        </select>
                                        @error('gender') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                    <div class="col-md-4 form-group">
                                        <select wire:model="marital_status" class="form-control">
                                            <option value="" selected>Martial Status</option>
                                            <option value="Single">Single</option>
                                            <option value="Married">Married</option>
                                            <option value="Divorced">Divorced</option>
                                        </select>
                                        @error('marital_status') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                    <div class="col-md-4 form-group">
                                        <select wire:model="blood_group" class="form-control">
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
                                       <input type="date" wire:model="date_of_birth" class="form-control" placeholder="Birth Date">
                                        @error('date_of_birth') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                    <div class="col-md-4 form-group">
                                        <input type="date" wire:model="date_of_joining" class="form-control" placeholder="Joining Date">
                                        @error('date_of_joining') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                    <div class="col-md-4 form-group">
                                        <input type="number" wire:model="phone" class="form-control" placeholder="Phone No">
                                        @error('phone') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4 form-group">
                                       <input type="number" wire:model="emergency_contact" class="form-control" placeholder="Emergency Contact">
                                        @error('emergency_contact') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                    <div class="col-md-4 form-group">
                                        <input type="email" wire:model="email" class="form-control" placeholder="E-Mail">
                                        @error('email') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                    <div class="col-md-4 form-group">
                                        <input type="file" wire:model="{{ $editMode ? 'photo' : 'photo' }}" class="form-control">
                                        @error('photo') <span class="text-danger">{{ $message }}</span> @enderror
                                    {{-- New And Old Photo Preview  --}}
                                    {{-- @if ($photo)
                                        <img src="{{ $photo->temporaryUrl() }}" 
                                         class="w-32 h-32 object-cover" width="150px" height="150px">    
                                    @endif --}}
                                    @if ($photo)
                                        <img src="{{ $editMode ? 'photoPath' : $photo->temporaryUrl() }}" 
                                         class="w-32 h-32 object-cover" width="150px" height="150px">    
                                    @endif
                                </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4 form-group">
                                       <input type="text" wire:model="current_address" class="form-control" placeholder="Current Address">
                                        @error('current_address') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                    <div class="col-md-4 form-group">
                                        <input type="text" wire:model="qualification" class="form-control" placeholder="Qualification">
                                        @error('qualification') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                    <div class="col-md-4 form-group">
                                        <input type="text" wire:model="work_experience" class="form-control" placeholder="Work Experience">
                                        @error('work_experience') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4 form-group">
                                       <input type="text" wire:model="specialization" class="form-control" placeholder="Specialization">
                                        @error('specialization') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                    <div class="col-md-4 form-group">
                                        <input type="text" wire:model="cnic_no" class="form-control" placeholder="CNIC No">
                                        @error('cnic_no') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                    <div class="col-md-4 form-group">
                                        <input type="text" wire:model="note" class="form-control" placeholder="Note">
                                        @error('note') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <h5>Payroll</h5>
                                <div class="row">
                                    <div class="col-md-4 form-group">
                                       <input type="number" wire:model="basic_salary" class="form-control" placeholder="Salary">
                                        @error('basic_salary') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                    <div class="col-md-4 form-group">
                                        <select wire:model="contract_type" class="form-control">
                                            <option value="" selected>Contract Type</option>
                                            <option value="Permanent">Permanent</option>
                                            <option value="Probation">Probation</option>
                                        </select>
                                        @error('contract_type') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                    <div class="col-md-4 form-group">
                                        <input type="number" wire:model="work_shift_hours" class="form-control" placeholder="Shift Hours">
                                        @error('work_shift_hours') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="form-group">
                                    <button type="submit" class="btn btn-primary btn-sm">{{ $editMode ? 'Update' : 'Save' }}</button>
                                </div>
                            </form>
                    </div>
                </div>
            </div>
            <div class="container">
                <div class="row">
                    <div class="col"> 
                        <div class="card">
                            <div class="card-header bg-dark text-white text-center">
                                <h5>Employe Basic Info</h5>
                            </div>
                            <div class="card-body">
                            @if (session()->has('message'))
                               <div class="alert alert-success">
                               {{ session('message') }}
                               <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                               <span aria-hidden="true">&times;</span>
                               </button>
                              </div>
                            @endif
                            {{-- Show Roles In tab --}}
                        <div class="text-center my-2">
                            <button type="button" wire:click="set_filter('all')"
                            class="btn {{ $selectedFilter === 'all' ? 'btn-outline-primary' : 'btn-outline-secondary' }} btn-sm mr-2">All</button>
                        @foreach ($positions as $filter)
                            <button type="button" wire:click="set_filter('{{ $filter }}')"
                            class="btn {{ $selectedFilter === $filter ? 'btn-outline-primary' : 'btn-outline-secondary' }} btn-sm mr-2">{{ ($filter) }}</button>
                        @endforeach
                        </div>
                                <table class="table responsive table-sm">
                                    <tr>
                                        <th>ID</th>
                                        <th>Role</th>
                                        <th>Photo</th>
                                        <th>Department</th>
                                        <th>First Name</th>
                                        <th>Last Name</th>
                                        <th>E-Mail</th>
                                        {{-- <th>Father Name</th>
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
                                        <th>Action</th> --}}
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
                                            {{-- <td>{{ $row->father_name }}</td>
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
                                            <td>{{ $row->work_shift_hours }}</td> --}}
                                            <td><button title="delete request" onclick="return confirm('Are You Sure ?')"
                                                wire:click="delete({{ $row->id }})" class="btn btn-outline-danger btn-rounded"><i class="fas fa-trash"></i></button>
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
                                    </tr>
                                    @endforelse
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
</div>
