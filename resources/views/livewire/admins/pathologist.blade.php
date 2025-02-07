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
    <div class="container">
        <div class="row">
            <div class="col">
                <div class="custom-card card">
                    <div class="card-header py-2">
                        <h5 class="mt-2">Pathologist</h5>
                    </div>
                    <div class="card-body">
                        <!-- Search -->
                        <div class="row justify-content-center mb-3">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <div class="d-flex">
                                        <input type="text" wire:model="query" class="form-control form-control-sm me-2" placeholder="Enter CNIC, Phone, or Email">
                                        <button wire:click="search" class="btn btn-primary btn-sm">Search</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <form wire:submit.prevent="save()">
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="text-secondary mb-0">Patient Name <span class="text-danger">*</span></label>
                                    <input type="text" id="patient_name" wire:model="patient_name" class="form-control form-control-sm">
                                    @error('patient_name') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                    
                                <div class="col-md-6">
                                    <label class="text-secondary">Patient E-Mail <span class="text-danger">*</span></label>
                                    <input type="email" id="email" wire:model="email" class="form-control form-control-sm">
                                    @error('email') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                    
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="text-secondary">Phone No<span class="text-danger">*</span></label>
                                    <input type="text" id="phone" wire:model="phone" class="form-control form-control-sm">
                                    @error('phone') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                    
                                <div class="col-md-6">
                                    <label class="text-secondary">CNIC No <span class="text-danger">*</span></label>
                                    <input type="number" id="cnic" wire:model="cnic" class="form-control form-control-sm">
                                    @error('cnic') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                    
                            <div class="row mb-3">
                                <div class="col-md-3">
                                    <label class="text-secondary">Patient Age <span class="text-danger">*</span></label>
                                    <input type="number" id="age" wire:model="age" class="form-control form-control-sm">
                                    @error('age') <span class="text-danger">{{ $message }}</span> @enderror
                                </div> 
                                <div class="col-md-3">
                                    <label class="text-secondary">Patient Gender <span class="text-danger">*</span></label>
                                    <select wire:model="gender" class="form-control form-control-sm">
                                        <option value="" selected>Gender</option>
                                        <option value="Male">Male</option>
                                        <option value="Female">Female</option>
                                        <option value="Other">Other</option>
                                    </select>
                                    @error('gender') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                    
                                <div class="col-md-6">
                                    <label class="text-secondary">Patient Address <span class="text-danger">*</span></label>
                                    <input type="text" id="address" wire:model="address" class="form-control form-control-sm">
                                    @error('address') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-3">
                                    <label class="text-secondary">Report Type <span class="text-danger">*</span></label>
                                    <!-- Multi-Select Dropdown -->
                                     <input type="button" wire:click="tooglebutton" class="form-control form-control-sm d-flex justify-content-start" value="Select Report">
                                        @if($showselect)
                                            <!-- Multi-Select Dropdown -->
                                            <div class="bg-light">
                                                @foreach($reports as $report)
                                                <a class="dropdown-item"><input type="checkbox" wire:model="report" value="{{ $report->report_name }}"> {{ $report->report_name }}</a>
                                                @endforeach
                                            </div>
                                          @endif
                                    @error('report') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                                <div class="col-md-3">
                                    <label class="text-secondary">Discount <span class="text-danger">*</span></label>
                                    <input type="number" wire:model="discount" class="form-control form-control-sm" placeholder="Enter discount">
                                    @error('discount') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                                <div class="col-md-3">
                                    <label class="text-secondary">Price <span class="text-danger">*</span></label>
                                    <input type="number" wire:model="price" class="form-control form-control-sm" value="{{ $price }}" readonly>
                                </div>
                                <div class="col-md-3">
                                    <label class="text-secondary">Recive Report <span class="text-danger">*</span></label>
                                    <input type="datetime-local" wire:model="date" class="form-control form-control-sm">
                                    @error('date') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            <div class="form-group mt-2">
                                <button type="submit" class="btn btn-sm btn-info float-right">Submit</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Show Modal Print Functionality -->
     @if($showModel)
        <div class="modal fade show d-block" >
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Pathologist Report</h5>
                    <button type="button" class="btn btn-sm btn-outline-secondary btn-close" wire:click="closemodel" aria-label="Close">x</button>
                </div>
                <div class="modal-body" style="font-size : 13px" id="modalBody">
                     <h5 class="text-center">Health Care Hospital</h5>
                        <div class="d-flex justify-content-center">
                            health@hospital.com | abchospital.com | +9203104010587
                        </div>
                        <hr class="m-1 p-0">
                        <div class="d-flex justify-content-between">
                            <p><strong>Name:</strong> {{ $recentReport->patient_name }}</p>
                            <p><strong>Date:</strong> {{ $recentReport->created_at }}</p>
                        </div>
                        <div class="d-flex justify-content-between">
                            <p><strong>Phone:</strong> {{ $recentReport->phone }}</p>
                            <p><strong>CNIC No :</strong> {{ $recentReport->cnic }}</p>
                        </div>
                        <div class="d-flex justify-content-between">
                            <h5>Report Details</h5>
                            <p><strong>Recive Report:</strong> {{ $recentReport->date }}</p>
                        </div>
                        <div>
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Report</th>
                                        <th>Category</th>
                                        <th>Price</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentReport['details'] as $index => $report)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $report->report_name }}</td>
                                            <td>{{ $report->report_category }}</td>
                                            <td>{{ $report->report_price }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <hr class="m-1 p-0">
                        <div class="d-flex justify-content-between mb-1">
                            <strong>Total Discount:</strong>
                            <p class="mr-5">Rs=/{{ $recentReport->discount }}</p>
                        </div> 
                        <div class="d-flex justify-content-between">
                            <strong>Total Amount:</strong>
                            <p class="mr-5">Rs=/{{ $recentReport->price }}</p>
                        </div>                    
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" wire:click="closemodel">Close</button>
                    <button type="button" class="btn btn-primary btn-sm" onclick="printModalBody()">Print</button>
                </div>
            </div>
        </div>
    </div>
     @endif
</div>

<script>
    function printModalBody() {
        // Clone the modal body content
        var printContents = document.getElementById('modalBody').innerHTML;
        
        // Create a new window for printing
        var originalContents = document.body.innerHTML;
        document.body.innerHTML = printContents;
        
        // Print the content
        window.print();
        
        // Restore the original content
        document.body.innerHTML = originalContents;
        
        // Reinitialize any necessary scripts or styles
        window.location.reload();
    }
</script>