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
    <!-- Create Payment Form  -->
    <div class="container">
        <div class="row">
            <div class="col">
                <div class="custom-card card">
                    <div class="card-header d-flex justify-content-between">
                        <h5>Patient Payments</h5>
                        <div wire:click="checkfalse" class="btn btn-sm btn-outline-light" style="border-radius:30px">Cancel</div>
                    </div>
                    <div class="card-body">
                        <form wire:submit.prevent="{{ $editMode ? 'update()' : 'save()' }}">
                            <div class="row">
                                <div class="col-md-6">
                                    <label>Select Patient <span class="text-danger">*</span></label>
                                        <select id="patient_id" class="form-control form-control-sm selectpicker" data-live-search="true" wire:model="patient_id">
                                            <option value="">Select Patient</option>
                                            @foreach($patients as $patient)
                                                <option value="{{ $patient->id }}">
                                                    {{ $patient->patient_name }} - Phone:{{ $patient->phone }} - CNIC NO:{{ $patient->cnic }}
                                                </option>
                                            @endforeach
                                        </select>
                                    @error('patient_id') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                                <div class="col-md-6">
                                    <label>Amount($) <span class="text-danger">*</span></label>
                                    <input type="number" wire:model="amount" class="form-control form-control-sm" placeholder="Amount">
                                    @error('amount') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="row py-3">
                                <div class="col-md-6">
                                    <label>Payment Mode <span class="text-danger">*</span></label>
                                    <select wire:model="payment_mode" class="form-control form-control-sm">
                                        <option value="" selected>Payment Mode</option>
                                        @foreach($payment_modes as $payment)
                                        <option value="{{ $payment }}">{{ $payment }}</option>
                                        @endforeach
                                    </select>
                                    @error('payment_mode') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                                <div class="col-md-6">
                                    <label>Date & Time <span class="text-danger">*</span></label>
                                    <input type="datetime-local" wire:model="date" class="form-control form-control-sm" placeholder="date">
                                    @error('date') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="row">
                                <div class="col">
                                    <label>Description </label>
                                    <textarea wire:model="description" class="form-control form-control-sm" placeholder="Small Description..."></textarea>
                                    @error('description') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="form-group d-flex justify-content-end mt-3">
                                <button type="submit" class="btn btn-sm btn-info">{{ $editMode ? 'Update' : 'Save' }} payments</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @else
    <!-- Retrive Data From Database -->
     <div class="container">
        <div class="row">
            <div class="col">
                <div class="custom-card card">
                    <div class="card-header d-flex justify-content-between">
                        <h5>Patient Payments</h5>
                        <div wire:click="checktrue" class="btn btn-sm btn-outline-light" style="border-radius:30px">Add New</div>
                    </div>
                    <div class="card-body">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Sr.No</th>
                                    <th>Patient Name</th>
                                    <th>Phone</th>
                                    <th>CNIC No</th>
                                    <th>Amount</th>
                                    <th>Payment</th>
                                    <th>Date & Time</th>
                                    <th>Description</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($payments as $payment)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $payment->patient->patient_name }}</td>
                                        <td>{{ $payment->patient->phone }}</td>
                                        <td>{{ $payment->patient->cnic }}</td>
                                        <td>{{ $payment->amount }}</td>
                                        <td>{{ $payment->payment_mode }}</td>
                                        <td>{{ $payment->date }}</td>
                                        <td>{{ $payment->description }}</td>
                                        <td>
                                            <button wire:click="edit({{ $payment->id }})" class="btn btn-outline-info btn-rounded"><i class="fas fa-pen"></i></button>
                                            <div title="delete request" onclick="return confirm('Are You Sure ?')" wire:click="delete({{ $payment->id }})"
                                             class="btn btn-outline-danger btn-rounded"><i class="fas fa-trash"></i></div>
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
</div>
