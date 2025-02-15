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
                    <div class="card-header py-2 d-flex justify-content-between">
                        <h5 class="mt-2">Medical Department</h5>
                        <div wire:click="showforms()" class="btn btn-sm btn-outline-light mt-2" style="border-radius:30px">{{ $showform ? 'Hide Form' : 'Show Form' }}</div>
                    </div>
                    <div class="card-body">
                        @if($showform)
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
                        @endif
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Sr.NO</th>
                                    <th>Department Name</th>
                                    <th>Date & Time</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($departments as $department)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $department->department }}</td>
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
</div>