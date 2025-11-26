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
                    <div class="card-header py-2 d-flex justify-content-between">
                        <h5 class="mt-2">Pathalogist</h5>
                        <div wire:click="showheldhistory" class="btn btn-sm btn-outline-light mt-2" style="border-radius:30px">{{ $hekdhistory ? 'Hide Held History' : 'Show Held History'}}</div>
                    </div>
                    <div class="card-body">
                       <!-- Search with Suggestions -->
                        <div class="row justify-content-center mb-3 position-relative">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <div class="d-flex">
                                        <input type="search" wire:model.debounce.300ms="query" class="form-control form-control-sm me-2" placeholder="Enter CNIC, Phone, or Email">
                                    </div>
                                </div>

                                <!-- Suggestions Dropdown -->
                                @if (!empty($patients))
                                    <ul class="list-group position-absolute w-100" style="z-index: 1000;font-size:13px">
                                        @forelse($patients as $patient)
                                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                                <span>{{ $patient->patient_name }} </span> <span> {{ $patient->gender }}</span> <span> {{ $patient->phone }}</span> <span> {{ $patient->cnic }}</span>
                                                <button wire:click="selectPatient({{ $patient->id }})" class="btn btn-sm btn-primary"><i class="fa fa-plus"></i></button>
                                            </li>
                                        @empty
                                            <li class="list-group-item text-center text-muted">
                                                Data not found
                                            </li>
                                        @endforelse
                                    </ul>
                                @endif
                            </div>
                        </div>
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
                                    <label class="text-secondary">CNIC No </label>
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
                    
                                <div class="col-md-3">
                                    <label class="text-secondary">Patient Address <span class="text-danger">*</span></label>
                                    <input type="text" id="address" wire:model="address" class="form-control form-control-sm">
                                    @error('address') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                                <div class="col-md-3">
                                    <label class="text-secondary">Recive Report <span class="text-danger">*</span></label>
                                    <input type="datetime-local" wire:model="recive_date" class="form-control form-control-sm">
                                    @error('recive_date') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            @foreach($reports as $index => $report)
                                <div class="row mt-2">
                                    <div class="col-md-3">
                                        <label>Report Type <span class="text-danger">*</span></label>
                                        <select wire:model="reports.{{ $index }}.report_id" wire:change="updateReportPrice({{ $index }})" class="form-control form-control-sm">
                                            <option value="">Select Report</option>
                                            @foreach($availablereports as $availableReport)
                                                <option 
                                                    value="{{ $availableReport->id }}" 
                                                    @if(in_array($availableReport->id, array_column($reports, 'report_id')) && $reports[$index]['report_id'] != $availableReport->id) 
                                                        disabled 
                                                    @endif
                                                >
                                                    {{ $availableReport->report_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error("reports.$index.report_id") <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                    <div class="col-md-3">
                                        <label>Discount</label>
                                        <input type="number" wire:model="reports.{{ $index }}.discount" class="form-control form-control-sm" placeholder="Enter discount">
                                    </div>
                                    <div class="col-md-3">
                                        <label>Price <span class="text-danger">*</span></label>
                                        <input type="number" wire:model="reports.{{ $index }}.price" class="form-control form-control-sm" readonly>
                                        @error("reports.$index.price") <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                    <div class="col-md-3 mt-1">
                                        <button type="button" wire:click="removeReport({{ $index }})" class="btn btn-sm btn-danger mt-4">Remove</button>
                                    </div>
                                </div>
                            @endforeach
                            <div class="form-group mt-2">
                                <h5 class="float-left">Total Price: <span class="text-success">${{ $this->totalDiscountedPrice }}</span></h5>
                                <button wire:click="save" class="btn btn-sm btn-info float-right">Submit</button>
                                <button wire:click="savehold" class="btn btn-sm btn-secondary mr-2 float-right">Hold</button>
                                <div wire:click="addReport" class="btn btn-sm btn-success mr-2 float-right">Add Report</div>
                            </div>
                    </div>
                @if($hekdhistory)
                        <div class="conatiner">
                            <div class="roe">
                                <div class="col">
                                    <table class="table table-sm">
                                        <thead>
                                            <tr>
                                                <th>Sr.No</th>
                                                <th>Patient Name</th>
                                                <th>Phone No</th>
                                                <th>Cnic No</th>
                                                <th>E-Mail</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($held as $row)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $row->patient_name }}</td>
                                                <td>{{ $row->phone }}</td>
                                                <td>{{ $row->cnic }}</td>
                                                <td>{{ $row->email }}</td>
                                                <td>
                                                    <div wire:click="edit({{ $row->id }})" class="btn btn-sm btn-info">Restore</div>
                                                    <div wire:click="delete({{ $row->id }})" class="btn btn-sm btn-info">Delete</div>
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    <!-- Open Print Modal Functionality -->
     @if($printmodal)
     <div class="modal fade show d-block">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header d-flex justify-content-between">
                    <h5>Report print</h5>
                    <div wire:click="closeprintmodal" class="btn btn-sm btn-outline-secondary">x</div>
                </div>
             <div class="modal-body" id="modalBody" style="font-size : 13px" id="modalBody">
                        <div class="report-header">
                            <h5 class="text-center text-bold">Health Care Hospital</h5>
                            <div class="d-flex justify-content-center">
                            health@hospital.com | abchospital.com | +9203104010587
                        </div>
                        </div>
                        <hr class="m-1 p-0">
                        <div class="details">
                        <div class="d-flex justify-content-between">
                            <p><strong>Name:</strong> {{ $recentReport->patient_name }}</p>
                            <p><strong>Date:</strong> {{ $recentReport->created_at }}</p>
                        </div>
                        <div class="d-flex justify-content-between my-2">
                            <p><strong>Phone:</strong> {{ $recentReport->phone }}</p>
                            <p><strong>CNIC No :</strong> {{ $recentReport->cnic }}</p>
                        </div>
                        <div class="d-flex justify-content-between">
                            <h5>Report Details</h5>
                            <p><strong>Recive Report:</strong> {{ $recentReport->recive_date }}</p>
                        </div>
                        </div>
                        <div>
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Report</th>
                                        <th>Category</th>
                                        <th>Discount</th>
                                        <th>Price</th>
                                    </tr>
                                </thead>
                                <tbody>
                                       @php
                                           $reports = json_decode($recentReport->report, true);
                                           $totalDiscount = 0;
                                           $totalAmount = 0;
                                           $totalprice = 0;
                                       @endphp
                                       @foreach ($reports as $index => $report)
                                           @php
                                               $totalDiscount += $report['discount'];
                                               $totalprice += $report['price'];
                                               $totalAmount += $report['price'] - $report['discount'];
                                               $reportName = \App\Models\Report::find($report['report_id'])->report_name ?? 'N/A';
                                           @endphp
                                           <tr>
                                               <td>{{ $index + 1 }}</td>
                                               <td>{{ $reportName }}</td>
                                               <td>Radiologist</td>
                                               <td>Rs {{ number_format($report['discount'], 2) }}</td>
                                               <td>Rs {{ number_format($report['price'], 2) }}</td>
                                           </tr>
                                       @endforeach
                                </tbody>
                            </table>
                        </div>
                        <hr class="m-1 p-0">
                        <div class="summary">
                        <div class="d-flex justify-content-between mb-1">
                            <strong>Total Amount:</strong>
                            <p class="mr-5">Rs=/{{ number_format($totalprice, 2) }}</p>
                        </div> 
                        <div class="d-flex justify-content-between">
                            <strong>Total Discount:</strong>
                            <p class="mr-5">Rs=/{{ number_format($totalDiscount, 2) }}</p>
                        </div>  
                        <div class="d-flex justify-content-between">
                            <strong>SubTotal Amount:</strong>
                            <p class="mr-5">Rs=/{{ number_format($totalAmount, 2) }}</p>
                        </div> 
                        </div>
                </div>
            <div class="modal-footer">
                <div onclick="printModal()" class="btn btn-sm btn-outline-info" style="border-radius:30px">Print</div>
            </div>
            </div>
        </div>
     </div>
     @endif
    <script>
    function printModal() {
        var printContents = document.getElementById('modalBody').innerHTML;
        var originalContents = document.body.innerHTML;

        document.body.innerHTML = printContents;

        window.print();

        document.body.innerHTML = originalContents;
        location.reload(); // Reload the page to restore Livewire components
    }
</script>
</div>
