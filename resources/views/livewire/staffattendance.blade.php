<div>
    <div class="container">
        <div class="row">
            <div class="col">
                <div class="card">
                    <div class="card-header">
                         <!-- Position Filter Buttons -->
                         <div class="row">
                            <div class="col-md-9">
                                <div class="mb-3">
                                    <button wire:click="filterByPosition(null)" class="btn btn-outline-info btn-sm mr-2">All</button>
                                    @foreach ($positions as $position)
                                        <button wire:click="filterByPosition('{{ $position }}')" class="btn btn-outline-info btn-sm mr-2">
                                            {{ $position }}
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                            <div class="col-md-3">
                                <input type="date" wire:model="attendanceDate"  class="form-control">
                            </div>
                         </div>
                        
                    </div>
                    <div class="card-body">
                        <label><span class="text-info">Total Present</span> : {{ $present }}</label>
                        <label class="ml-3"><span class="text-info">Total Absent</span> : {{ $absent }}</label>
                        <label class="ml-3"><span class="text-info">Total Halfday Leave</span> : {{ $halfday }}</label>
                        <label class="ml-3"><span class="text-info">Total Late</span> : {{ $late }}</label>
                        <label class="ml-3"><span class="text-info">Total Holiday</span> : {{ $holiday }}</label>
                        <label class="ml-3"><span class="text-info">Total Halfday Second Shift</span> : {{ $halfday_second_shift }}</label>
                        <table class="table responsive">
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Role</th>
                                <th>Status</th>
                                <th>Entry Time</th>
                                <th>Exit Time</th>
                            </tr>
                            @forelse ($attendance as $row)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $row->employee->first_name ?? 'N/A' }}</td>
                                    <td>{{ $row->employee->position ?? 'N/A' }}</td>
                                    <td>{{ $row->status }}</td>
                                    <td>{{ \Carbon\Carbon::parse($row->entry_time)->format('g:i A') }}</td>
                                    <td>{{ \Carbon\Carbon::parse($row->exit_time)->format('g:i A') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-warning text-center">No Data Found.</td>
                                </tr>
                            @endforelse
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
