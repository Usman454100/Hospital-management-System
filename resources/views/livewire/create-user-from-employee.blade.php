<div>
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
                <link href="/css/card.css" rel="stylesheet">
                <div class="custom-card card">
                    <div class="card-header py-2">
                        <h5 class="mt-2">Create New User</h5>
                    </div>
                    <div class="card-body">
                        <form wire:submit.prevent="createUser()">
                            <div class="form-group">
                                <label>Select Employee <span class="text-danger">*</span></label>
                                <select wire:model="selectedEmployee" class="form-control form-control-sm">
                                    <option value="">Select Employee</option>
                                    @foreach($employees as $employee)
                                        <option value="{{ $employee->id }}">
                                            {{ $employee->first_name }} {{ $employee->last_name }} ({{ $employee->position }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('selectedEmployee') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                            <div class="form-group">
                                <label>Assign Role <span class="text-danger">*</span></label>
                                <select wire:model="selectedRole" class="form-control form-control-sm">
                                    <option value="">Select Role</option>
                                    @foreach($roles as $role)
                                        <option value="{{ $role->id }}">{{ ucfirst($role->name) }}</option>
                                    @endforeach
                                </select>
                                @error('selectedRole') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                            <div class="form-group">
                                <label>Set Password  <span class="text-danger">*</span></label>
                                <input type="password" wire:model="password" class="form-control form-control-sm" placeholder="Enter Password">
                                @error('password') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                            <div class="form-group">
                            <label for="password_confirmation">Confirm Password</label>
                            <input type="password" id="password_confirmation" wire:model="password_confirmation" class="form-control form-control-sm" placeholder="Confirm Password">
                            @error('password_confirmation') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                            <div class="form-group">
                                <button type="submit" class="btn btn-sm btn-info">Create User</button>
                            </div>
                        </form>
                    </div>
                </div>    
            </div>
        </div>
    </div>
</div>