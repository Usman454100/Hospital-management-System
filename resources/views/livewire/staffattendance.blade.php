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
                    <div class="card-header card-header-sm">
                         <!-- Position Filter Buttons -->
                         <div class="row">
                            <div class="col-md-9">
                                <div class="float-left">
                                    <button wire:click="filterByPosition(null)" class="btn btn-outline-light btn-sm mr-2" style="border-radius:15px">All</button>
                                    @foreach ($positions as $position)
                                        <button wire:click="filterByPosition('{{ $position }}')" class="btn btn-outline-light btn-sm mr-2" style="border-radius:15px">
                                            {{ $position }}
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                            <div class="col-md-3">
                                <input type="date" wire:model="attendanceDate"  class="form-control form-control-sm bg-none" style="border-radius:15px">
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
