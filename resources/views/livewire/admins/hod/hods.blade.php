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
                    <div class="card-header d-flex justify-content-between py-2">
                        <h5 class="mt-2">Head Of Department</h5>
                        <div wire:click="showform()" class="btn btn-sm btn-outline-light mt-2" style="border-radius:30px">{{ $showforms ? 'Hide Form' : 'Show Form' }}</div>
                    </div>
                    <div class="card-body">
                        @if($showforms)
                        <div>
                            <form wire:submit.prevent="save()">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <select wire:model="employee_id" class="form-control form-control-sm @error('employee_id') is-invalid @enderror">
                                                <option value="" selected>Select Doctor</option>
                                                @foreach($employees as $employee)
                                                <option value="{{ $employee->id }}" 
                                                @if(in_array($employee->id, $assignedDoctors)) disabled @endif>
                                                Dr. {{ $employee->first_name .' '. $employee->last_name}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <input type="email" wire:model="email" class="form-control form-control-sm @error('email') is-invalid @enderror" placeholder="E-Mail" readonly>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <input type="text" wire:model="department" class="form-control form-control-sm @error('department') is-invalid @enderror" placeholder="Department" readonly>
                                        </div>
                                    </div>
                                    <div class="col-md-12 d-flex justify-content-end">
                                        <button type="submit" class="btn btn-sm btn-info">Create New HOD</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                        @endif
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
                                    <td>Dr. {{ $hod->employee->first_name .' '. $hod->employee->last_name}}</td>
                                    <td>{{ $hod->hod }}</td>
                                    <td>{{ $hod->employee->gender }}</td>
                                    <td>{{ $hod->employee->email }}</td>
                                    <td>{{ $hod->department->department ?? N/A}}</td>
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
