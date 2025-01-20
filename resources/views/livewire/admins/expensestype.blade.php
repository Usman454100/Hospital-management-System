<div>
    <div class="container">
        <div class="row">
            <div class="col">
                <div class="card">
                    <div class="card-header d-flex">
                        <h5>Expense Types</h5>
                        <span class="text-info ml-5">
                            @if (session()->has('message'))
                                {{ session('message') }}
                            @endif
                        </span>
                    </div>
                    <div class="card-body">
                            <form wire:submit.prevent="{{ $editMode ? 'update()' : 'save()' }}">
                                <div class="row mb-2">
                                    <div class="col-md-4">
                                        <input type="text" wire:model="expense_type" class="form-control form-control-sm" placeholder="Add Expense Type">
                                        @error('expense_type') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                    <div class="col-md-2 "><button type="submit" class="btn btn-sm btn-info float-left">{{ $editMode ? 'Update' : 'Save' }}</button></div>
                                </div>
                            </form>
                        <table class="table table-sm responsive">
                            <thead>
                                <tr>
                                    <th>Sr.No</th>
                                    <th>Expense Types</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($expensetypes as $row)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $row->expense_type }}</td>
                                        <td>
                                            <button wire:click="edit({{ $row->id }})" class="btn btn-outline-info btn-rounded"><i class="fas fa-pen"></i></button>
                                            <div title="delete request" onclick="return confirm('Are You Sure ?')"
                                            wire:click="delete({{ $row->id }})" class="btn btn-outline-danger btn-rounded"><i class="fas fa-trash"></i></div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td class="text-warning" colspan="3"> Data Not Found</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>