<div>
    <link href="/css/card.css" rel="stylesheet">
   @if ($check === true)
    <div class="container">
        <div class="row">
            <div class="col">
                <div class="custom-card card">
                    <div class="card-header py-3">
                        <h5>Update Patient Data</h5>
                    </div>
                    <div class="card-body">
                        <!-- Form -->
                        <form wire:submit.prevent="update()">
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
                                    <input type="text" wire:model="slot" class="form-control" placeholder="slot"> 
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
                                        <button type="submit" class="btn btn-primary btn-sm">Update</button>
                                        <div wire:click="checkfalse()" class="btn btn-secondary btn-sm">Cancel</div>
                                    </div>
                                </div>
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
                <div class="alert shadow alert-sm" style="max-width: 320px;border-radius : 30px;animation : slide-in-right 0.5s forwards">
                    <span>{{ session('message') }}</span>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                    </button>
                   </div>
            </div>
        </div>
       </div>
    @endif
    <div class="container">
        <div class="row">
            <div class="col">
                <div class="custom-card card">
                    <div class="card-header py-3">
                        <div class="card-title">
                            <h4>Patients Detaile</h4>
                        </div>
                    </div>
                    <div class="card-body">
                        <table class="table responsive table-sm">
                            <thead>
                                <tr>
                                    <th>Sr.No</th>
                                    <th>Patient Name</th>
                                    <th>Gender</th>
                                    <th>E-Mail</th>
                                    <th>Phone</th>
                                    <th>CNIC No</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <t-body>
                                @forelse ($doctorAppointments as $row)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $row->patient_name }}</td>
                                    <td>{{ $row->gender }}</td>
                                    <td>{{ $row->email }}</td>
                                    <td>{{ $row->phone }}</td>
                                    <td>{{ $row->cnic }}</td>
                                    <td>
                                        <div wire:click="view('{{ $row->id }}')" class="btn btn-outline-warning btn-sm btn-rounded"><i class="fa-regular fa-eye"></i></div>
                                        <div wire:click="edit('{{ $row->id }}')" class="btn btn-outline-info btn-sm btn-rounded"><i class="fas fa-pen"></i></div>
                                        <div wire:click="delete('{{ $row->id }}')" onclick="alert('Are You Sure To Delete This Data.')" class="btn btn-outline-danger btn-sm btn-rounded"><i class="fas fa-trash"></i></div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td class="text-warning" colspan="6">{{ ('Null') }}</td>
                                </tr>
                                @endforelse
                            </t-body>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div>     
   @endif   
    <!-- Modal -->
    @if ($isOpen)
    <div class="modal fade show d-block" style="background: rgba(0, 0, 0, 0.5);">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Patient Detaile</h5>
                    <button type="button" class="btn btn-lg btn-close btn-outline-danger btn-rounded" wire:click="closeModal">&times;</button>
                </div>
                <div class="modal-body" style="max-height: 400px; overflow-y: auto;font-size:13px">
                    <table class="table responsive table-sm">
                        <tbody>
                            <tr>
                                <th>Sr.No</th>
                                <td>{{ $viewdata->id }}</td>
                            </tr>
                            <tr>
                                <th>Patient Name</th>
                                <td>{{ $viewdata->patient_name }}</td>
                            </tr>
                            <tr>
                                <th>E-Mail</th>
                                <td>{{ $viewdata->email }}</td>
                            </tr>
                            <tr>
                                <th>Phone</th>
                                <td>{{ $viewdata->phone }}</td>
                            </tr>
                            <tr>
                                <th>Cnic No</th>
                                <td>{{ $viewdata->cnic }}</td>
                            </tr>
                            <tr>
                                <th>Address</th>
                                <td>{{ $viewdata->address }}</td>
                            </tr>
                            <tr>
                                <th>Age</th>
                                <td>{{ $viewdata->age }}</td>
                            </tr>
                            <tr>
                                <th>Doctor</th>
                                <td>{{ $viewdata->doctor_id }}</td>
                            </tr>
                            <tr>
                                <th>Shift</th>
                                <td>{{ $viewdata->shift }}</td>
                            </tr>
                            <tr>
                                <th>Slot</th>
                                <td>{{ $viewdata->slot }}</td>
                            </tr>
                            <tr>
                                <th>Fee</th>
                                <td>{{ $viewdata->fee }}</td>
                            </tr>
                            <tr>
                                <th>Payment Mode</th>
                                <td>{{ $viewdata->payment_mode }}</td>
                            </tr>
                            <tr>
                                <th>Gender</th>
                                <td>{{ $viewdata->gender }}</td>
                            </tr>
                            <tr>
                                <th>Discount</th>
                                <td>{{ $viewdata->discount }}</td>
                            </tr>
                            <tr>
                                <th>Message</th>
                                <td>{{ $viewdata->message }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" wire:click="closeModal">Close</button>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
</div>