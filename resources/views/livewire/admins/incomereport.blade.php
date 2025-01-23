<div>
    <link href="/css/card.css" rel="stylesheet">
    <div class="container">
        <div class="row">
            <div class="col">
                <div class="custom-card card">
                    <div class="card-header card-header-sm m-0 py-3"> 
                            <h5>Income Report</h5>
                    </div>
                    <div class="card-body">
                        <div class="row mb-2">
                            <div class="col-md-3">
                                <label style="font-size:12px">From Date <span class="text-danger"> * </span></label>
                                <input type="date" class="form-control form-control-sm form-control form-control-sm-sm" wire:model="fromdate">
                            </div>
                            <div class="col-md-3">
                                <label style="font-size:12px">To Date <span class="text-danger"> * </span></label>
                                <input type="date" class="form-control form-control-sm form-control form-control-sm-sm" wire:model="todate">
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
                                    <th>Income Type</th>
                                    <th>Name</th>
                                    <th>Invoive Number</th>
                                    <th>Date</th>
                                    <th>Amount</th>
                                    <th>Description</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($incomes as $row)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $row->income_type }}</td>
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

<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.4.0/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.25/jspdf.plugin.autotable.min.js"></script>

<script>
    document.getElementById('downloadExcel').addEventListener('click', function () {
        const table = document.querySelector('table');
        const data = Array.from(table.querySelectorAll('tr')).map(row =>
            Array.from(row.cells).map(cell => cell.innerText)
        );

        const wb = XLSX.utils.book_new();
        const ws = XLSX.utils.aoa_to_sheet(data);
        XLSX.utils.book_append_sheet(wb, ws, 'Income Report');
        XLSX.writeFile(wb, 'IncomeReport.xlsx');
    });

    document.getElementById('downloadPDF').addEventListener('click', function () {
        const { jsPDF } = window.jspdf;
        const pdf = new jsPDF();

        // Hospital info inline
        const hospitalInfo = "Hospital: Life Care | E-Mail: admin@hospital.com | Phone: 03104010587 | Website: abchospital.com";

        // Add hospital info at the top
        pdf.setFontSize(12);
        pdf.text(hospitalInfo, 10, 10);

        // Generate table
        pdf.autoTable({
            head: [['#', 'Income Type', 'Name', 'Invoice Number', 'Date', 'Amount', 'Description']],
            body: Array.from(document.querySelectorAll('tbody tr')).map(tr =>
                Array.from(tr.cells).map(td => td.innerText)
            ),
        });

        pdf.save('IncomeReport.pdf');
    });
</script>
