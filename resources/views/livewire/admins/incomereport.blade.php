<div>
    <div class="container">
        <div class="row">
            <div class="col">
                <div class="card">
                    <div class="card-header">
                        <div class="card-title">
                            <h5>Income Report</h5>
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
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script>
    document.getElementById('downloadExcel').addEventListener('click', function () {
        // Get the table
        const table = document.querySelector('table');
        const rows = Array.from(table.querySelectorAll('tr'));

        // Convert table rows to an array of arrays
        const data = rows.map(row => Array.from(row.cells).map(cell => cell.innerText));

        // Create a new workbook and sheet
        const wb = XLSX.utils.book_new();
        const ws = XLSX.utils.aoa_to_sheet(data);

        // Append the sheet to the workbook
        XLSX.utils.book_append_sheet(wb, ws, 'Income Report');

        // Export the workbook
        XLSX.writeFile(wb, 'IncomeReport.xlsx');
    });

    document.getElementById('downloadPDF').addEventListener('click', async function () {
        const { jsPDF } = window.jspdf;
        const pdf = new jsPDF();

        // Get the table
        const table = document.querySelector('table');
        const rows = Array.from(table.querySelectorAll('tr'));

        // Set starting coordinates for PDF
        let y = 10;

        rows.forEach((row, index) => {
            const cols = Array.from(row.cells).map(cell => cell.innerText);
            pdf.text(cols.join('  '), 10, y);
            y += 10;
        });

        // Save the PDF
        pdf.save('IncomeReport.pdf');
    });
</script>
