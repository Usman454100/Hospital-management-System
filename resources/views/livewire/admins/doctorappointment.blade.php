<div>
    <div class="container">
        <div class="row">
            <div class="col">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5>Doctor Appointment</h5>
                        <button wire:click="toggleHeldHistory" class="btn btn-sm btn-info">
                            {{ $showHeldHistory ? 'Hide' : 'Show' }} Held History
                        </button>
                    </div>
                    <div class="card-body">
                        <!-- Search -->
                        <div class="row justify-content-center mb-3">
                            <div class="col-md-8">
                                <div class="mb-3">
                                    <div class="d-flex">
                                        <input type="text" wire:model="searchKey" class="form-control me-2" placeholder="Enter CNIC, Phone, or Email">
                                        <button wire:click="search" class="btn btn-primary">Search</button>
                                    </div>
                                    @if (session()->has('alert'))
                                        <span class="text-danger">{{ session('alert') }}</span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Form -->
                        <form wire:submit.prevent="save">
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <input type="text" id="patient_name" wire:model="patient_name" class="form-control" placeholder="Patient Name">
                                    @error('patient_name') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                    
                                <div class="col-md-6">
                                    <input type="email" id="email" wire:model="email" class="form-control"  placeholder="E-Mail">
                                    @error('email') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                    
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <input type="text" id="phone" wire:model="phone" class="form-control" placeholder="Phone No">
                                    @error('phone') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                    
                                <div class="col-md-6">
                                    <input type="number" id="cnic" wire:model="cnic" class="form-control" placeholder="CNIC No">
                                    @error('cnic') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                    
                            <div class="row mb-3">
                                <div class="col-md-3">
                                    <input type="number" id="age" wire:model="age" class="form-control" placeholder="Age">
                                    @error('age') <span class="text-danger">{{ $message }}</span> @enderror
                                </div> 
                                <div class="col-md-3">
                                    <select wire:model="gender" class="form-control">
                                        <option value="" selected>Gender</option>
                                        <option value="Male">Male</option>
                                        <option value="Female">Female</option>
                                        <option value="Other">Other</option>
                                    </select>
                                    @error('gender') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                    
                                <div class="col-md-6">
                                    <input type="text" id="address" wire:model="address" class="form-control" placeholder="Address">
                                    @error('address') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                    
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <select id="doctor_id" wire:model="doctor_id" class="form-control">
                                        <option value="">Select Doctor</option>
                                        @foreach($doctors as $doctor)
                                            <option value="{{ $doctor->id }}">{{ $doctor->doctor_id }}</option>
                                        @endforeach
                                    </select>
                                    @error('doctor_id') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                    
                                <div class="col-md-3">
                                    <input type="text" id="fee" wire:model="fee" class="form-control" readonly  placeholder="Doctor Fee">
                                    @error('fee') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                                <div class="col-md-3">
                                    <input type="text" id="shift" wire:model="shift" class="form-control" readonly placeholder="Shift">
                                    @error('shift') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                    
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <select wire:model="slot" class="form-control">
                                        <option value="">Select Slot</option>
                                        @foreach ($slots as $slot)
                                            <option value="{{ $slot }}">{{ $slot }}</option>
                                        @endforeach
                                    </select> 
                                    @error('slot') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                                <div class="col-md-6">
                                    <input type="number" wire:model="discount" class="form-control" placeholder="Discount">
                                    @error('discount') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <select id="payment_mode" wire:model="payment_mode" class="form-control">
                                        <option value="">Select Payment Mode</option>
                                        <option value="cash">Cash</option>
                                        <option value="card">Card</option>
                                        <option value="Online">Online</option>
                                    </select>
                                    @error('payment_mode') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                                <div class="col-md-6">
                                    <textarea id="message" wire:model="message" class="form-control"  placeholder="Write About Patient"></textarea>
                                    @error('message') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                                <div class="col-md-6">
                                    <div class="float-left">
                                        <button type="button" wire:click="hold" class="btn btn-info btn-sm">Hold</button>
                                        <button type="submit" class="btn btn-primary btn-sm">Save and Print</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                        <!-- Modal -->
                            @if($showModal)
                            <div class="modal fade show d-block" tabindex="-1" role="dialog" style="background-color: rgba(0, 0, 0, 0.5);">
                                <div class="modal-dialog" role="document">
                                    <div class="modal-content" id="printableModal">
                                        <div class="modal-header d-flex justify-content-between align-items-center">
                                            <div class="modal-title">
                                                <h5>Hospital</h5>
                                            </div>
                                            <div class="container" style="font-size: 12px; margin-left: 230px;">
                                                <div class="row align-items-center">
                                                    <div class="col"><i class="fas fa-phone-alt"></i>  03104010587</div>
                                                </div>
                                                <div class="row align-items-center">
                                                    <div class="col"><i class="fas fa-envelope"></i>  admin@hospital.com</div>
                                                </div>
                                                <div class="row align-items-center">
                                                    <div class="col"><i class="fas fa-globe"></i>  abchospital.com</div>
                                                </div>
                                            </div>
                                        </div>                                        
                                        <div class="modal-body" style="font-size: 12px;">
                                            <h6 class="card-title"><strong>Appointment</strong></h6>
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <p><strong>Patient Name:</strong> {{ $appointmentData['patient_name'] }}</p>
                                                    <p><strong>Age:</strong> {{ $appointmentData['age'] }} Year Old</p>
                                                    <p><strong>Email:</strong> {{ $appointmentData['email'] }}</p>
                                                    <p><strong>Phone:</strong> {{ $appointmentData['phone'] }}</p>
                                                    <p><strong>Gender:</strong> {{ $appointmentData['gender'] }}</p>
                                                    <p><strong>Doctor:</strong> {{ $appointmentData->doctor->doctor_id ?? 'N/A' }}</p>
                                                </div>
                                                <div class="col-md-6">
                                                    <p><strong>Appointment No:</strong> <strong> {{ $appointmentData['token'] }}</strong></p>
                                                    <p><strong>Date:</strong> {{ $appointmentData->created_at->format('Y-m-d') }}</p>
                                                    <p><strong>Shift:</strong> {{ $appointmentData['shift'] }}</p>
                                                    <p><strong>Slot:</strong> {{ $appointmentData['slot'] }}</p>
                                                    <p><strong>Discount:</strong> {{ $appointmentData['discount'] }}%</p>
                                                    <p><strong>Payment Mode:</strong> {{ $appointmentData['payment_mode'] }}</p>
                                                </div>
                                            </div>
                                            <h6 class="card-title"><strong>Payment Details</strong></h6>
                                            <table class="table responsive table-sm">
                                                <thead>
                                                    <tr>
                                                        <th>Transaction ID</th>
                                                        <th>Source</th>
                                                        <th>Amount ($)</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td>TRANID10086</td>
                                                        <td>{{ $appointmentData['payment_mode'] }}</td>
                                                        <td>Rs=/{{ $appointmentData['fee'] }}</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <p><strong>Net Amount:</strong> Rs=/{{ $appointmentData['fee'] }}</p>
                                                </div>
                                                <div class="col-md-6">
                                                    <p><strong>Paid Amount:</strong> Rs=/{{ $appointmentData['fee'] }}</p>
                                                </div>
                                            </div>

                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" onclick="printModalContent()" class="btn btn-success btn-sm">
                                                Print <i class="fa-solid fa-print"></i>
                                            </button>
                                            <button type="button" class="btn btn-secondary btn-sm" wire:click="$set('showModal', false)">Close</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endif
                            
                            <!-- Add Custom CSS -->
                            <style>
                                @media print {
                                    body * {
                                        visibility: hidden;
                                    }
                                    #printableModal, #printableModal * {
                                        visibility: visible;
                                    }
                                    #printableModal {
                                        position: absolute;
                                        top: 0;
                                        left: 0;
                                        width: 100%;
                                        margin: 0;
                                    }
                                    .modal-footer {
                                        display: none; /* Hide modal footer during print */
                                    }
                                    .btn-close {
                                        display: none; /* Hide close button during print */
                                    }
                                }
                                </style>
                                
                            
                            <!-- Add JavaScript -->
                            <script>
                            function printModalContent() {
                                window.print();
                            }
                            </script>


                         </div>
                          <div wire:ignore.self class="mt-3">
                              @if (session()->has('notification'))
                                  <div class="alert alert-{{ session('notification')['type'] }}">
                                      {{ session('notification')['message'] }}
                                  </div>
                              @endif 
                            <!-- Results Table -->
                            @if($appointments)
                              <div class="container">
                                <div class="row">
                                    <div class="col">
                                        <div class="card border-0 shadow shadow-sm">
                                            <div class="card-body">
                                                    <div class="mt-1">
                                                        <h5>Search Results</h5>
                                                        <table class="table responsive table-sm">
                                                            <thead>
                                                                <tr>
                                                                    <th>#</th>
                                                                    <th>Patient Name</th>
                                                                    <th>Email</th>
                                                                    <th>Phone</th>
                                                                    <th>CNIC</th>
                                                                    <th>Doctor</th>
                                                                    <th>Shift</th>
                                                                    <th>Slot</th>
                                                                    <th>Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                @forelse($appointments as $index => $appointment)
                                                                    <tr>
                                                                        <td>{{ $index + 1 }}</td>
                                                                        <td>{{ $appointment->patient_name }}</td>
                                                                        <td>{{ $appointment->email }}</td>
                                                                        <td>{{ $appointment->phone }}</td>
                                                                        <td>{{ $appointment->cnic }}</td>
                                                                        <td>{{ $appointment->doctor->doctor_id ?? 'N/A' }}</td>
                                                                        <td>{{ $appointment->shift }}</td>
                                                                        <td>{{ $appointment->slot }}</td>
                                                                        <td>
                                                                            <button type="button" wire:click="fillAppointmentDetails({{ $appointment->id }})" class="btn btn-sm btn-info">Select</button>
                                                                        </td>
                                                                    </tr>
                                                                @empty
                                                                    <tr>
                                                                        <td colspan="9" class="text-warning text-center">No records found.</td>
                                                                    </tr>
                                                                @endforelse
                                                            </tbody>
                                                        </table>
                                                    </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                              </div>
                              @endif
                            <!-- Held Appointments Section -->
                            @if($showHeldHistory)
                    <div class="container">
                        <div class="row">
                            <div class="col">
                                <div class="card borde-0 shadow shadow-sm">
                                    <div class="card-body">
                                        <div class="mt-4">
                                            <h5 class="text-info">Held Appointments</h5>
                                            <table class="table table-responsive table-sm">
                                                <thead>
                                                    <tr>
                                                        <th>Sr.No</th>
                                                        <th>Patient Name</th>
                                                        <th>Email</th>
                                                        <th>Phone</th>
                                                        <th>CNIC</th>
                                                        <th>Shift</th>
                                                        <th>Slot</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @forelse($heldAppointments as $index => $appointment)
                                                        <tr>
                                                            <td>{{ $index + 1 }}</td>
                                                            <td>{{ $appointment['patient_name'] }}</td>
                                                            <td>{{ $appointment['email'] }}</td>
                                                            <td>{{ $appointment['phone'] }}</td>
                                                            <td>{{ $appointment['cnic'] }}</td>
                                                            <td>{{ $appointment['shift'] }}</td>
                                                            <td>{{ $appointment['slot'] }}</td>
                                                            <td>
                                                                <button wire:click="selectHeldAppointment({{ $index }})" class="btn btn-sm btn-info">Select</button>
                                                            </td>
                                                        </tr>
                                                    @empty
                                                        <tr>
                                                            <td colspan="8" class="text-warning text-center">No held appointments found.</td>
                                                        </tr>
                                                    @endforelse
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
