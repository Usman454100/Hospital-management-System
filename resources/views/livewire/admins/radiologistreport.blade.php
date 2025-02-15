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
                    <div class="card-header py-3">
                        <h5>Radiologist Management System</h5>
                    </div>
                    <div class="card-body">
                         <div class="row m-0">
                            <div class="col d-flex justify-content-between">
                                <div class="d-flex">
                                    <div class="form-group mr-1 d-flex justify-content-between">
                                    <strong class="mb-0"  style="width:150px">From Date <span class="text-danger">*</span></strong>
                                    <input type="date" wire:model="fromdate" class="form-control form-control-sm">
                                    </div>
                                <div class="form-group  d-flex justify-content-between">
                                    <strong class="mb-0" style="width:120px">To Date <span class="text-danger">*</span></strong>
                                    <input type="date" wire:model="todate" class="form-control form-control-sm">
                                </div>
                                <div class="flex items-end">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Sr.No</th>
                                    <th>Patient Name</th>
                                    <th>Gender</th>
                                    <th>Phone</th>
                                    <th>CNIC NO</th>
                                    <th>E-Mail</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($reports as $report)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $report->patient_name }}</td>
                                    <td>{{ $report->gender }}</td>
                                    <td>{{ $report->phone }}</td>
                                    <td>{{ $report->cnic }}</td>
                                    <td>{{ $report->email }}</td>
                                    <td>
                                        <div class="btn btn-sm btn-info" wire:click="printmodal({{ $report->id }})">print</div>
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
    <!-- Open Print Modal Functionality -->
     @if($openprintmodal)
     <div class="modal fade show d-block">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header d-flex justify-content-between">
                    <div class="modal-title">
                        <h5>Print Report</h5>
                    </div>
                    <div wire:click="closeprintmodal" class="btn btn-sm btn-outline-secondary">x</div>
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
                            <p><strong>Recive Report:</strong> {{ $recentReport->recive_date }}</p>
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
                                       @foreach ($reports as $report)
                                           @php
                                               $totalDiscount += $report['discount'];
                                               $totalprice += $report['price'];
                                               $totalAmount += $report['price'] - $report['discount'];
                                               $reportName = \App\Models\Report::find($report['report_id'])->report_name ?? 'N/A';
                                           @endphp
                                           <tr>
                                               <td>{{ $loop->iteration }}</td>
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
                <div class="card-footer">
                    <div onclick="printModal()" class="btn btn-sm btn-info float-right">Print</div>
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
