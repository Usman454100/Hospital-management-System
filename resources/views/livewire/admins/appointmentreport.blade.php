<div>
    <div class="container">
        <div class="row">
            <div class="col">
                <div class="card">
                    <div class="card-header">
                        <h5>Appointment Report</h5>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <!-- Payment Mode Dropdown -->
                            <div class="col-md-4">
                                <select wire:model="selectedSource" class="form-control form-control-sm">
                                    <option value="">Select Payment Mode</option>
                                    <option value="cash">Cash</option>
                                    <option value="card">Card</option>
                                    <option value="Online">Online</option>
                                </select>
                            </div>

                            <!-- Doctor Dropdown -->
                            <div class="col-md-4">
                                <select wire:model="selectedDoctor" class="form-control form-control-sm">
                                    <option value="">Select Doctor</option>
                                    @foreach($doctors as $doctor)
                                        <option value="{{ $doctor->id }}">{{ $doctor->doctor_id }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Shift Dropdown -->
                            <div class="col-md-4">
                                <select wire:model="selectedShift" class="form-control form-control-sm">
                                    <option value="">Select Shift</option>
                                    <option value="Morning">Morning</option>
                                    <option value="Evening">Evening</option>
                                </select>
                            </div>
                        </div>
                        <div class="row mb-4">
                            <div class="col-md-4">
                                <input type="date" class="form-control form-control-sm" wire:model="fromdate">
                            </div>
                            <div class="col-md-4">
                                <input type="date" class="form-control form-control-sm" wire:model="todate">
                            </div>
                            <div class="col-md-4 text-right">
                                <!-- Download Buttons -->
                                <button id="downloadExcel" class="btn btn-sm btn-success">Download Excel</button>
                                <button id="downloadPDF" class="btn btn-sm btn-danger">Download PDF</button>
                            </div>
                        </div>
                        <!-- Appointment Table -->
                        <table class="table table-sm" id="appointmentTable">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Patient Name</th>
                                    <th>Appointment Date</th>
                                    <th>Phone</th>
                                    <th>Gender</th>
                                    <th>Doctor</th>
                                    <th>Source</th>
                                    <th>Discount</th>
                                    <th>Fee</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($appointmentreport as $row)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $row->patient_name }}</td>
                                        <td>{{ $row->created_at->format('Y-m-d') }}</td>
                                        <td>{{ $row->phone }}</td>
                                        <td>{{ $row->gender }}</td>
                                        <td>{{ $row->doctor->doctor_id ?? 'N/A' }}</td>
                                        <td>{{ $row->payment_mode }}</td>
                                        <td>{{ $row->discount }}%</td>
                                        <td>{{ $row->fee }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td class="text-warning" colspan="9">No data available</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                        <!-- Total Fee -->
                        <div class="float-right mr-4">
                            <strong>Total Fee: {{ $totalFee }}</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Include Required Libraries -->
<!-- Include Required Libraries -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.4.0/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.25/jspdf.plugin.autotable.min.js"></script>

<script>
    // Excel Download
    document.getElementById('downloadExcel').addEventListener('click', function () {
        let table = document.getElementById('appointmentTable');
        let workbook = XLSX.utils.table_to_book(table, { sheet: "Appointments" });
        XLSX.writeFile(workbook, 'Appointment_Report.xlsx');
    });

    // PDF Download
    document.getElementById('downloadPDF').addEventListener('click', function () {
        const { jsPDF } = window.jspdf;
        let doc = new jsPDF();

        // Extract table headers and data
        const table = document.getElementById('appointmentTable');
        let rows = Array.from(table.rows).map(row =>
            Array.from(row.cells).map(cell => cell.innerText)
        );

        // Use autoTable plugin
        doc.autoTable({
            head: [rows[0]], // Table headers
            body: rows.slice(1), // Table data
            startY: 10, // Start position on page
        });

        // Save the PDF
        doc.save('Appointment_Report.pdf');
    });
</script>

