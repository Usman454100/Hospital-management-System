<div>
    <div class="container">
        <div class="row">
            <div class="col">
                <div class="card">
                    <div class="card-header">
                        <div class="card-title">
                            <h5>Expense Report</h5>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row mb-2">
                            <div class="col-md-3">
                                <label style="font-size:12px">From Date <span class="text-danger"> * </span></label>
                                <input type="date" class="form-control form-control-sm" wire:model="fromdate">
                            </div>
                            <div class="col-md-3">
                                <label style="font-size:12px">To Date <span class="text-danger"> * </span></label>
                                <input type="date" class="form-control form-control-sm" wire:model="todate">
                            </div>
                            <div class="col-md-4 offset-2 mt-4">
                                <div class="float-right">
                                    <button id="downloadExcel" class="btn btn-sm btn-success">Download Excel</button>
                                    <button id="downloadPDF" class="btn btn-sm btn-danger">Download PDF</button>
                                </div>
                            </div>
                        </div>
                        <table class="table table-sm responsive">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Expense Type</th>
                                    <th>Name</th>
                                    <th>Invoive Number</th>
                                    <th>Date</th>
                                    <th>Amount</th>
                                    <th>Description</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($expense as $row)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $row->expense_type }}</td>
                                        <td>{{ $row->name }}</td>
                                        <td>{{ $row->invoice_number }}</td>
                                        <td>{{ $row->date }}</td>
                                        <td>{{ $row->amount }}</td>
                                        <td>{{ $row->description }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td class="text-warning" colspan="7">Data Not Found</td>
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

