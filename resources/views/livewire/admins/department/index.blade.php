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
                    <div class="card-header py-2 d-flex justify-content-between">
                        <h5 class="mt-2">Medical Department</h5>
                    </div>
                    <div class="card-body">
                        <form wire:submit.prevent="{{ $enableid ? 'update' : 'save' }}">
                            <div class="row justify-content-center">
                                <div class="col-md-4 d-flex">
                                    <div class="form-group">
                                        <input type="text" wire:model="department" class="form-control form-control-sm @error('department') is-invalid @enderror" placeholder="Department Name">
                                    </div>
                                    <div class="form-group ml-2">
                                        <button type="submit" class="btn btn-sm btn-info">{{ $enableid ? 'Update' : 'Submit' }}</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Sr.NO</th>
                                    <th>Department Name</th>
                                    <th>Status</th>
                                    <th>Check</th>
                                    <th>Date & Time</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($departments as $department)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $department->department }}</td>
                                    <td>
                                        <div class="badge {{ $department->active ? 'badge-success' : 'badge-danger' }}" >
                                            {{ $department->active ? 'Active' : 'InActive' }}
                                        </div>
                                    </td>
                                    <td>
                                        <label class="switch">
                                            <input type="checkbox" wire:click="toggleStatus({{ $department->id }})" {{ $department->active ? 'checked' : '' }}>
                                            <span class="slider round"></span>
                                        </label>
                                    </td>
                                    <td>{{ $department->created_at }}</td>
                                    <td>
                                        <div wire:click="edit({{ $department->id }})" class="btn btn-outline-info btn-rounded"><i class="fas fa-pen"></i></div>
                                        <div wire:click="delete({{ $department->id }})" onclick="alert('Are You Sure To Delet this Department')" class="btn btn-outline-danger btn-rounded"><i class="fas fa-trash"></i></div>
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

</div>