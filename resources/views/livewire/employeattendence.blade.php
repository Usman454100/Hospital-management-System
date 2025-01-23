<div>
    <link href="/css/card.css" rel="stylesheet">
    <div class="custom-card card">
        <div class="card-header py-2">
            <div class="row">
                <div class="col mt-2">
                    <button type="button" wire:click="set_filter('all')"
                        class="btn {{ $selectedFilter === 'all' ? 'btn-outline-light' : 'btn-outline-light' }} btn-sm" style="border-radius: 15px">All</button>
                    @foreach ($positions as $filter)
                        <button type="button" wire:click="set_filter('{{ $filter }}')"
                            class="btn {{ $selectedFilter === $filter ? 'btn-outline-light' : 'btn-outline-light' }} btn-sm" style="border-radius: 15px">{{ ucfirst($filter) }}</button>
                    @endforeach
                    <input type="date" wire:model="attendanceDate" class="form-control form-control-sm d-inline-block w-auto" style="margin-left: 200px;border-radius: 15px">
                    
                    <!-- Status Filter Buttons -->
                    <div class="mt-4">
                        <strong>Attendance : </strong>
                        @foreach (['all','present', 'absent', 'halfday', 'late', 'holiday', 'halfday_second_shift'] as $status)
                            <label class="radio-inline">
                            <input type="radio" wire:model="selectedStatusFilter" class="ml-3" value="{{ $status }}" wire:click="setStatusFilter('{{ $status }}')">
                            {{ ucfirst($status) }} </label>
                        @endforeach
                    </div>

                </div>
            </div>
            <div class="text-info" wire:loading> Loading...
                <div class="spinner-border spinner-border-sm" role="status">
                    <span class="visually-hidden"></span>
                  </div>
            </div>
            @if (session()->has('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
             @endif
        </div>
        
        <div class="card-body">
            <form wire:submit.prevent="saveAttendance">
                <table class="table responsive">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Entry Time</th>
                            <th>Exit Time</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($employees as $index => $employee)
                            <tr>
                                <td style="font-size:14px">{{ $employee['id'] }}</td>
                                <td style="width: 13%;font-size:14px">{{ $employee['first_name'] }}</td>
                                <td style="font-size:14px">{{ ucfirst($employee['position']) }}</td>
                                <td style="font-size:13px">
                                    @foreach (['present', 'absent', 'halfday', 'late', 'holiday', 'halfday_second_shift'] as $status)
                                        <label><input type="radio" name="employee_status_{{ $index }}" wire:model.defer="employees.{{ $index }}.status" 
                                        value="{{ $status }}"> {{ ucfirst($status) }} </label>
                                    @endforeach
                                </td>                                
                                <td><input type="time" wire:model.defer="employees.{{ $index }}.entry_time" class="form-control form-control-sm" style="font-size:11px;border-radius: 15px"></td>
                                <td><input type="time" wire:model.defer="employees.{{ $index }}.exit_time" class="form-control form-control-sm" style="font-size:11px;border-radius: 15px"></td>
                            </tr>
                        @empty
                        <tr>
                            <td colspane="7" class="text-warning">{{ __('Null') }}</td>
                            <td colspane="7" class="text-warning">{{ __('Null') }}</td>
                            <td colspane="7" class="text-warning">{{ __('Null') }}</td>
                            <td colspane="7" class="text-warning">{{ __('Null') }}</td>
                            <td colspane="7" class="text-warning">{{ __('Null') }}</td>
                            <td colspane="7" class="text-warning">{{ __('Null') }}</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
                <button type="submit" class="btn btn-info btn-sm mt-3" >Save Attendance</button>
                <div class="text-info" wire:loading> Loading...
                    <div class="spinner-border spinner-border-sm" role="status">
                        <span class="visually-hidden"></span>
                      </div>
                </div>
            </form>
        </div>
    </div>
</div> 