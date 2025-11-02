<div>
     <link href="/css/card.css" rel="stylesheet">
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
    @if($check == true)
    <div class="container">
        <div class="row">
            <div class="col">
                <div class="custom-card card">
                    <div class="card-header py-3 d-flex justify-content-between align-items-center">
                        <h5>In-Patient Department (IPD)</h5>
                        <button wire:click="checkfalse" class="btn btn-sm btn-outline-light" style="border-radius: 15px">
                            Cancel
                        </button>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 offset-3 mb-4">
                                <input type="search" wire:model="query" placeholder="Search Patient E-Mail, CNIC And Phone ..." class="form-control form-control-sm">
                                @if(!empty($patients))
                                    <div id="patientList" class="position-absolute w-100 bg-white shadow-lg rounded mt-2 p-2" 
                                        style="z-index: 1000; display: block;">
                                        
                                        <ul class="list-group">
                                            @foreach($patients as $patient)
                                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                                    <div>
                                                        <strong>{{ $patient->patient_name }}</strong> <br>
                                                        <small class="text-muted">{{ $patient->email }} | {{ $patient->gender }} | {{ $patient->phone }} | {{ $patient->cnic }}</small>
                                                    </div>
                                                    <button class="btn btn-primary btn-sm" wire:click="selectPatient({{ $patient->id }})">Select</button>
                                                </li>
                                            @endforeach
                                        </ul>
                                        
                                    </div>
                                
                                    <script>
                                        document.addEventListener('click', function(event) {
                                            let patientList = document.getElementById('patientList');
                                            
                                            // If the click is outside the patient list, hide it
                                            if (patientList && !patientList.contains(event.target)) {
                                                patientList.style.display = 'none';
                                            }
                                        });
                                    </script>
                                @endif
                            </div>
                        </div>
                        <form wire:submit.prevent="{{ $editMode ? 'update' : 'save' }}">
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <input type="text" id="patient_name" wire:model="patient_name" class="form-control form-control-sm" placeholder="Patient Name">
                                    @error('patient_name') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                    
                                <div class="col-md-6">
                                    <input type="email" id="email" wire:model="email" class="form-control form-control-sm"  placeholder="E-Mail">
                                    @error('email') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                    
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <input type="number" id="phone" wire:model="phone" class="form-control form-control-sm" placeholder="Phone No">
                                    @error('phone') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                    
                                <div class="col-md-6">
                                    <input type="number" id="cnic" wire:model="cnic" class="form-control form-control-sm" placeholder="CNIC No">
                                    @error('cnic') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                    
                            <div class="row mb-3">
                                <div class="col-md-3">
                                    <input type="number" id="age" wire:model="age" class="form-control form-control-sm" placeholder="Age">
                                    @error('age') <span class="text-danger">{{ $message }}</span> @enderror
                                </div> 
                                <div class="col-md-3">
                                    <select wire:model="gender" class="form-control form-control-sm">
                                        <option value="" selected>Gender</option>
                                        @foreach($genders as $gender)
                                            <option value="{{ $gender }}">{{ $gender }}</option>
                                        @endforeach
                                    </select>
                                    @error('gender') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                    
                                <div class="col-md-6"> 
                                    <input type="text" id="address" wire:model="address" class="form-control form-control-sm" placeholder="Address">
                                    @error('address') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <select wire:model="doctor_id" class="form-control form-control-sm">
                                        <option value="" selected>Select Doctor</option>
                                        @foreach($doctors as $doctor)
                                        <option value="{{ $doctor->id }}">Dr. {{ $doctor->first_name ."  ". $doctor->last_name ." : ". $doctor->department}}</option>
                                        @endforeach
                                    </select>
                                    @error('doctor_id') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>

                                <div class="col-md-6">
                                    <input type="text" id="disease" wire:model="disease" class="form-control form-control-sm" placeholder="Disease">
                                    @error('disease') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                    
                                <!-- <div class="col-md-3">
                                    <input type="datetime-local" id="admit_date" wire:model="admit_date" class="form-control form-control-sm">
                                    @error('admit_date') <span class="text-danger">{{ $message }}</span> @enderror
                                </div> -->
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <select wire:model="block_id" class="form-control form-control-sm">
                                        <option selected value="">Choose Block & Department</option>
                                        @foreach($blocks as $block)
                                            <option value="{{ $block->id }}">
                                                {{ $block->blockname . " - " . $block->department }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('block_id') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            
                                <div class="col-md-3">
                                    <select wire:model="room_no" class="form-control form-control-sm" >
                                        <option value="">Select Room</option>
                                        @foreach($rooms as $room)
                                            <option value="{{ $room }}">Room No. {{ $room }}</option>
                                        @endforeach
                                    </select>
                                    @error('room_no') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            
                                <div class="col-md-3">
                                    <select wire:model="bed_no" class="form-control form-control-sm">
                                        <option value="">Select Bed</option>
                                        @foreach($beds as $bed)
                                            <option value="{{ $bed }}">Bed No. {{ $bed }}</option>
                                        @endforeach
                                    </select>
                                    @error('bed_no') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div> 

                            <div class="row mb-3">
                                <div class="col">
                                    <textarea id="description" wire:model="description" class="form-control form-control-sm"  placeholder="Write About Patient"></textarea>
                                    @error('description') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="d-flex justify-content-end">
                                <button type="submit" class="btn btn-primary btn-sm">{{ $editMode ? 'Update' : 'Save' }} Patient</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @else
        <div class="container">
            <div class="row">
                <div class="col">
                    <div class="custom-card card">
                        <div class="card-header py-3 d-flex justify-content-between align-items-center">
                            <h5>In-Patient Department (IPD)</h5>
                        <span><input type="search" wire:model="query" class="form-control form-control-sm" placeholder="Search Patients..."></span>
                            <button wire:click="checktrue" class="btn btn-sm btn-outline-light" style="border-radius: 15px">
                                Add Patient
                            </button>
                        </div>
                        <div class="card-body">
                            <table class="table table-sm table-hover">
                                <thead>
                                    <tr>
                                        <th>Sr.No</th>
                                        <th>Patient Name</th>
                                        <th>Gender</th>
                                        <th>E-Mail</th>
                                        <th>Phone</th>
                                        <th>CNIC No</th>
                                        <th>Status</th>
                                        <th>Expense</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($patients as $patient)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $patient->patient_name }}</td>
                                        <td>{{ $patient->gender }}</td>
                                        <td>{{ $patient->email }}</td>
                                        <td>{{ $patient->phone }}</td>
                                        <td>{{ $patient->cnic }}</td>
                                        <td>
                                            @if(in_array($patient->discharge_status, ['normal','death','referral']))
                                                <button class="badge badge-danger" disabled>Discharged</button>
                                            @else
                                                <button class="btn btn-success btn-sm" wire:click="selectdischargePatient({{ $patient->id }})">Discharge</button>
                                            @endif
                                        </td>
                                        <td>
                                            <button class="btn btn-info btn-sm" wire:click="openexpenseModal">Expense</button>
                                        </td>
                                        <td>
                                            <button class="btn btn-outline-primary btn-rounded" wire:click="showPatient({{ $patient->id }})" data-bs-toggle="modal" data-bs-target="#patientModal">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button class="btn btn-outline-info btn-rounded" wire:click="edit({{ $patient->id }})" data-bs-toggle="modal" data-bs-target="#patientModal">
                                                <i class="fas fa-pen"></i>
                                            </button>
                                            <button class="btn btn-outline-danger btn-rounded" wire:click="delete({{ $patient->id }})" onclick="alert('Are you Sure?')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif
        @if($modalvisibal)
            <div class="modal fade show d-block w-100" tabindex="-1" role="dialog" style="background: rgba(0, 0, 0, 0.5);">
                <div class="modal-dialog  modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="Modal-title">In-Patient Department (IPD)</h5>
                            <button type="button" class="close" wire:click="closevisibalmodal">&times;</button>
                        </div>
                        <div class="modal-body" style="max-height: 400px; overflow-y: auto;font-size:14px">
                             <table class="table table-sm">
                                <div>
                                    <h4>{{ $singlepatient->patient_name }}</h4>
                                </div>
                                <tr>
                                    <th> Token : </th>
                                    <td>{{ $singlepatient->token }}</td>
                                </tr>
                                <tr>
                                    <th> E-Mail : </th>
                                    <td>{{ $singlepatient->email }}</td>
                                </tr>
                                <tr>
                                    <th> Age : </th>
                                    <td>{{ $singlepatient->age }}</td>
                                </tr>
                                <tr>
                                    <th> Gender : </th>
                                    <td>{{ $singlepatient->gender }}</td>
                                </tr>
                                <tr>
                                    <th> Phone : </th>
                                    <td>{{ $singlepatient->phone }}</td>
                                </tr>
                                <tr>
                                    <th> CNIC No : </th>
                                    <td>{{ $singlepatient->cnic }}</td>
                                </tr>
                                <tr>
                                    <th> Doctor : </th>
                                    <td>Dr. {{ $singlepatient->doctor->first_name . " " . $singlepatient->doctor->last_name}}</td>
                                </tr>
                                <tr>
                                    <th> Diseas : </th>
                                    <td>{{ $singlepatient->disease }}</td>
                                </tr>
                                <tr>
                                    <th> Admit Date : </th>
                                    <td>{{ $singlepatient->admit_date }}</td>
                                </tr>
                                <tr>
                                    <th> Block : </th>
                                    <td>{{ $singlepatient->block->blockname }}</td>
                                </tr>
                                <tr>
                                    <th> Room No : </th>
                                    <td>{{ $singlepatient->room_no }}</td>
                                </tr>
                                <tr>
                                    <th> Bed No : </th>
                                    <td>{{ $singlepatient->bed_no }}</td>
                                </tr>
                                @if($dischargeStatus == 'normal')
                                <!-- Normal Patient -->
                                 <tr>
                                    <th> Discharge Date : </th>
                                    <td>{{ $singlepatient->discharge_date }}</td>
                                </tr>
                                <tr>
                                    <th> Discharge Status : </th>
                                    <td>{{ $singlepatient->discharge_status }}</td>
                                </tr>
                                <tr>
                                    <th> Home Treatment : </th>
                                    <td>{{ $singlepatient->home_treatment }}</td>
                                </tr>
                                <tr>
                                    <th> Other Notes : </th>
                                    <td>{{ $singlepatient->other_notes }}</td>
                                </tr>
                                @endif
                                @if($dischargeStatus == 'death')
                                <!-- Death Patient -->
                                 <tr>
                                    <th> Discharge Date : </th>
                                    <td>{{ $singlepatient->discharge_date }}</td>
                                </tr>
                                <tr>
                                    <th> Discharge Status : </th>
                                    <td>{{ $singlepatient->discharge_status }}</td>
                                </tr>
                                <tr>
                                    <th>Deathe Date : </th>
                                    <td>{{ $singlepatient->death_date }}</td>
                                </tr>
                                <tr>
                                    <th>Guardian Name : </th>
                                    <td>{{ $singlepatient->guardian_name }}</td>
                                </tr>
                                <tr>
                                    <th>Death Report : </th>
                                    <td><img src="{{ asset('storage/' . $singlepatient->death_report) }}" class="rounded" onclick="window.open(this.src, '_blank')" alt="" style="width: 40px;height:40px;"></td>
                                </tr>
                                <tr>
                                    <th>Death Picture : </th>
                                    <td><img src="{{ asset('storage/' . $singlepatient->death_picture) }}" class="rounded" onclick="window.open(this.src, '_blank')" alt="" style="width: 40px;height:40px;"></td>
                                </tr>
                                @endif
                                @if($dischargeStatus == 'referral')
                                <!-- Referral Patient -->
                                 <tr>
                                    <th> Discharge Date : </th>
                                    <td>{{ $singlepatient->discharge_date }}</td>
                                </tr>
                                <tr>
                                    <th> Discharge Status : </th>
                                    <td>{{ $singlepatient->discharge_status }}</td>
                                </tr>
                                <tr>
                                    <th>Referral Date : </th>
                                    <td>{{ $singlepatient->referral_date }}</td>
                                </tr>
                                <tr>
                                    <th>Referral Hospital : </th>
                                    <td>{{ $singlepatient->referral_hospital }}</td>
                                </tr>
                                <tr>
                                    <th>Referral Reason : </th>
                                    <td>{{ $singlepatient->referral_reason }}</td>
                                </tr> 
                                @endif
                                <tr>
                                    <th> Address : </th>
                                    <td>{{ $singlepatient->address }}</td>
                                </tr>
                             </table>
                             <p><strong>Description</strong> : {{ $singlepatient->description }}</p>
                        </div>
                        <div class="modal-footer">
                            <div class="btn btn-secondary btn-sm" wire:click="closevisibalmodal">Cancel</div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
        @if($showModal)
        <div class="modal fade show d-block" tabindex="-1" role="dialog" style="background: rgba(0, 0, 0, 0.5);">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Patient Discharge</h5>
                        <button type="button" class="close" wire:click="closemodal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <p class="text-secondary">Please note that before discharging, check patient bill.</p>
                        
                        <div class="form-group">
                            <label>Current Date</label>
                            <input type="datetime-local" class="form-control form-control-sm" wire:model="currentDate">
                        </div>

                        <div class="form-group">
                            <label>Discharge Status</label>
                            <select class="form-control form-control-sm" wire:model="dischargeStatus">
                                <option value="">Select</option>
                                <option value="normal">Normal Discharge</option>
                                <option value="death">Death</option>
                                <option value="referral">Referral</option>
                            </select>
                            @error('dischargeStatus') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>

                        <!-- Normal Discharge -->
                        @if($dischargeStatus == 'normal')
                            <div class="form-group">
                                <label>Home Treatment</label>
                                <input type="text" class="form-control form-control-sm" wire:model="homeTreatment">
                                @error('homeTreatment') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                            <div class="form-group">
                                <label>Other Notes</label>
                                <textarea class="form-control form-control-sm" wire:model="otherNotes"></textarea>
                                @error('otherNotes') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                        @endif

                        <!-- Death Discharge -->
                        @if($dischargeStatus == 'death')
                            <div class="form-group">
                                <label>Death Date</label>
                                <input type="datetime-local" class="form-control form-control-sm" wire:model="deathDate">
                                @error('deathDate') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                            <div class="form-group">
                                <label>Guardian Name</label>
                                <input type="text" class="form-control form-control-sm" wire:model="guardianName">
                                @error('guardianName') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                            <div class="form-group">
                                <label>Report</label>
                                <input type="file" class="form-control form-control-sm" wire:model="deathReport">
                                @error('deathReport') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                            <div class="form-group">
                                <label>Picture</label>
                                <input type="file" class="form-control form-control-sm" wire:model="deathPicture">
                                @error('deathPicture') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                        @endif

                        <!-- Referral -->
                        @if($dischargeStatus == 'referral')
                            <div class="form-group">
                                <label>Referral Date</label>
                                <input type="datetime-local" class="form-control form-control-sm" wire:model="referralDate">
                                @error('referralDate') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                            <div class="form-group">
                                <label>Referral Hospital Name</label>
                                <input type="text" class="form-control form-control-sm" wire:model="referralHospital">
                                @error('referralHospital') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                            <div class="form-group">
                                <label>Reason for Referral</label>
                                <textarea class="form-control form-control-sm" wire:model="referralReason"></textarea>
                                @error('referralReason') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                        @endif 
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-success btn-sm" wire:click="dischargePatient">Confirm Discharge</button>
                        <button class="btn btn-secondary btn-sm" wire:click="closemodal">Cancel</button>
                    </div>
                </div>
            </div>
        </div>
    @endif
    <div>
    <!-- Modal Background -->
    @if($isOpen)
        <div class="modal fade show d-block" tabindex="-1" role="dialog" style="background: rgba(0, 0, 0, 0.5);">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <div class="modal-title">Patient Expense</div>
                        <button type="button" class="close" wire:click="closeexpenseModal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <p>Lorem ipsum dolor, sit amet consectetur adipisicing elit. Maiores, iste suscipit fugit corrupti dignissimos, debitis, aliquid possimus autem alias voluptatibus voluptas! Aut libero blanditiis atque est ipsum excepturi voluptatum mollitia fugiat voluptatem autem tempora dolor reiciendis aliquid doloremque ad et, nobis accusamus perspiciatis repudiandae non deserunt delectus nihil minus! Enim atque quasi nisi, impedit expedita dolorem doloribus fugit eum eveniet minus fugiat velit ullam molestiae quae, ipsa quidem quis, magnam cum aliquid neque harum ad? Natus accusamus aspernatur ex iste dolorum saepe eligendi molestiae? Nesciunt ex reprehenderit repellat id nulla magnam amet molestiae ea dignissimos. Consequuntur numquam dolor assumenda quos!</p>
                    </div>
                    <div class="modal-footer">
                        <div wire:click="closeexpenseModal()" class="btn btn-sm btn-secondary">Close</div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

</div>
</div>
