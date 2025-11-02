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
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            </div>
        </div>
       </div>
    @endif
    @if($check == true)
    <div class="container">
        <div class="row">
            <div class="col">
                <div class="custom-card card">
                    <div class="card-header d-flex justify-content-between">
                        <h5>Charges</h5>
                        <div wire:click="checkfalse()" class="btn btn-sm btn-outline-light" style="border-radius:30px">Cancel</div>
                    </div>
                    <div class="card-body">
                        <form wire:submit.prevent="{{ $updateMode ? 'update' : 'save'}}">
                            <div class="form-group mb-2">
                                <label>Charges Type <span class="text-danger">*</span></label>
                                <input type="text" wire:model="charges_name" class="form-control form-control-sm" placeholder="Charges Type">
                                @error('charges_name') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                            <div class="form-group mb-2">
                                <label>Amount <span class="text-danger">*</span></label>
                                <input type="number" wire:model="amount" class="form-control form-control-sm" placeholder="Amount">
                                @error('amount') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                            <div class="form-group mb-2">
                                <label>Description <span class="text-danger">*</span></label>
                                <textarea wire:model="description" class="form-control form-control-sm" placeholder="Small Description ... "></textarea>
                                @error('description') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                            <div class="form-group d-flex justify-content-end">
                                <button type="submit" class="btn btn-sm btn-info">{{ $updateMode ? 'Update Charges' : 'Save Charges'}}</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @else
    <div class="container">
        <div class="row">
            <div class="col">
                <div class="custom-card card">
                    <div class="card-header d-flex justify-content-between">
                        <h5>Charges</h5>
                        <div wire:click="checktrue()" class="btn btn-sm btn-outline-light" style="border-radius:30px">Add New</div>
                    </div>
                    <div class="card-body">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Check</th>
                                    <th>Description</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($charges as $charge)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $charge->charges_name }}</td>
                                        <td>${{ number_format($charge->amount, 2) }}</td>
                                        <td>
                                            <div class="badge badge-{{ $charge->is_active ? 'success' : 'danger' }}">
                                                {{ $charge->is_active ? 'Activate' : 'InActive' }}
                                            </div>
                                        </td>
                                        <td>
                                            <label class="switch">
                                            <input type="checkbox" wire:click="toggleStatus({{ $charge->id }})" {{ $charge->is_active ? 'checked' : '' }} >
                                            <span class="slider round"></span>
                                            </label>
                                        </td>
                                        <td>{{ $charge->description }}</td>
                                        <td>
                                            <button class="btn btn-outline-info btn-rounded" wire:click="edit({{ $charge->id }})"><i class="fas fa-pen"></i></button>
                                            <button class="btn btn-outline-danger btn-rounded" wire:click="delete({{ $charge->id }})" onclick="return confirm('Are you sure?')"><i class="fas fa-trash"></i></button>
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
    @endif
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

