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
    @if (session()->has('error'))
       <div class="container-fluid">
        <div class="row justify-content-end">
            <div class="col-md-4">
                <div class="alert shadow alert-sm" style="max-width: 300px;border-radius : 30px;animation : slide-in-right 0.5s forwards">
                    <span class="text-danger">{{ session('error') }}</span>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true" class="text-danger">&times;</span>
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
                    <div class="card-header d-flex justify-content-between py-2">
                        <h5 class="mt-2">Head Of Department</h5>
                    </div>
                    <div class="card-body">
                        <form wire:submit.prevent="save()">
                            <div class="row">
                                <!-- Department Selection -->
                                <div class="col-md-5">
                                    <div class="form-group">
                                        <select wire:model="selectedDepartment" class="form-control">
                                            <option value="">Select Department</option>
                                            @foreach($departments as $department)
                                                <option value="{{ $department->department }}">{{ $department->department }}</option>
                                            @endforeach
                                        </select>
                                        @error('selectedDepartment')
                                            <span class="text-red-500 text-danger text-xs">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Employee Selection -->
                                <div class="col-md-5">
                                    <div class="form-group">
                                        <select wire:model="selectedEmployee" class="form-control">
                                            <option value="">Select Employee</option>
                                            @foreach($employees as $employee)
                                                <option value="{{ $employee->id }}">{{ $employee->first_name  . " " . $employee->last_name }}</option>
                                            @endforeach
                                        </select>
                                        @error('selectedEmployee')
                                            <span class="text-red-500 text-danger text-xs">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <button type="submit" class="btn btn-sm btn-info">Assigne HOD</button>
                                </div>
                            </div>
                        </form>

                        <!-- HODs List -->
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Sr.No</th>
                                    <th>Photo</th>
                                    <th>Hod Name</th>
                                    <th>Position</th>
                                    <th>Gender</th>
                                    <th>E-Mail</th>
                                    <th>Department</th>
                                    <th>Status</th>
                                    <th>Check</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($hods as $hod)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        @if($hod->employee->photo)
                                            <img src="{{ asset('storage/' . $hod->employee->photo) }}" onclick="window.open(this.src, '_blank')" alt="" style="width: 40px;height:40px;border-radius:40px">
                                        @else
                                            <span>No Photo</span>
                                        @endif
                                    </td>
                                    <td>{{ $hod->employee->first_name .' '. $hod->employee->last_name}}</td>
                                    <td>{{ $hod->hod }}</td>
                                    <td>{{ $hod->employee->gender }}</td>
                                    <td>{{ $hod->employee->email }}</td>
                                    <td>{{ $hod->employee->department ?? N/A}}</td>
                                    <td>
                                        <div class="badge {{ $hod->status ? 'badge-success' : 'badge-danger' }}">
                                            {{ $hod->status ? 'Active' : 'InActive' }}
                                        </div>
                                    </td>
                                    <td>
                                         <label class="switch">
                                            <input type="checkbox" wire:click="toggleStatus({{ $hod->id }})" {{ $hod->status ? 'checked' : '' }}>
                                            <span class="slider round"></span>
                                        </label>
                                    </td>
                                    <td>
                                        <div wire:click="delete({{ $hod->id }})" onclick="alert('Are you Sure To Delete This HOD.')" class="btn btn-sm btn-outline-danger btn-rounded"><i class="fas fa-trash"></i></div>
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
</div>
<style>
.switch {
    position: relative;
    display: inline-block;
    margin-top:10px;
    width: 40px;
    height: 20px;
}
.switch input {
    opacity: 0;
    width: 0;
    height: 0;
}
.slider {
    position: absolute;
    cursor: pointer;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-color: #ccc;
    transition: 0.4s;
    border-radius: 20px;
}
.slider:before {
    position: absolute;
    content: "";
    height: 14px;
    width: 14px;
    left: 3px;
    bottom: 3px;
    background-color: white;
    transition: 0.4s;
    border-radius: 50%;
}
input:checked + .slider {
    background-color: #2196F3;
}
input:checked + .slider:before {
    transform: translateX(20px);
}
</style>

                        