<div>
    <link href="/css/card.css" rel="stylesheet">
    @if ($check === true)
    <div class="container">
        <div class="row">
            <div class="col">
                <div class="custom-card card">
                    <div class="card-header py-3">
                        <h5>Expense Source</h5>
                    </div>
                    <div class="card-body">
                        <form wire:submit.prevent="{{ $editMode ? 'update()' : 'save()' }}">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <select class="form-control form-control-sm" wire:model="expense_type">
                                            <option value="" selected>Expense Type</option>
                                            @foreach ($expensetype as $row)
                                                <option value="{{ $row->expense_type }}">{{ $row->expense_type }}</option>
                                            @endforeach
                                        </select>
                                        @error('expense_type') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <input type="text" class="form-control form-control-sm" wire:model="name" placeholder="Name">
                                        @error('name') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <input type="text" class="form-control form-control-sm" wire:model="invoice_number" placeholder="Invoice  Number">
                                        @error('invoice_number') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <input type="date" class="form-control form-control-sm" wire:model="date" placeholder="Date">
                                        @error('date') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <input type="number" class="form-control form-control-sm" wire:model="amount" placeholder="Amount (Rs) ">
                                        @error('amount') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <input type="file" class="form-control form-control-sm" wire:model="document" placeholder="document ">
                                        @error('document') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col">
                                    <div class="form-group">
                                        <textarea class="form-control form-control-sm" wire:model="description" placeholder="Write Some Description... "></textarea>
                                        @error('description') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col">
                                    <div class="float-right">
                                        <div class="btn btn-sm btn-info" onclick="@this.call('false'); @this.call('resetForm')">Cancel</div>
                                        <button type="submit" class="btn btn-sm btn-info">{{ $editMode ? 'Update' : 'Save' }}</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @else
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
                    <!-- <div class="row">
                        <div class="col-md-5">
                        @if (session()->has('message'))
                           <div class="alert alert-success alert-sm">
                           {{ session('message') }}
                           <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                           <span aria-hidden="true">&times;</span>
                           </button>
                          </div>
                        @endif
                        </div>
                    </div> -->
                    <div class="card-header py-3">
                        <div class="row">
                            <div class="col-md-10"><h5>Expense Source </h5></div>
                            <div class="col-md-2"><div class="btn btn-sm btn-outline-light" wire:click="true()" style="border-radius: 15px">Add New</div></div>
                        </div>
                    </div>
                    <div class="card-body">
                        <table class="table responsive table-sm">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Expense Type</th>
                                    <th>Name</th>
                                    <th>Invoice Number</th>
                                    <th>Date</th>
                                    <th>Amount</th>
                                    <th>Description</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($expenses as $row)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $row->expense_type }}</td>
                                        <td>{{ $row->name }}</td>
                                        <td>{{ $row->invoice_number }}</td>
                                        <td>{{ $row->date }}</td>
                                        <td>{{ $row->amount }}</td>
                                        <td>{{ $row->description }}</td>
                                        <td>
                                            <button wire:click="edit({{ $row->id }})" onclick="@this.call('true'); @this.call('edit',({{ $row->id }}))" class="btn btn-outline-info btn-rounded"><i class="fas fa-pen"></i></button>
                                            <div title="delete request" onclick="return confirm('Are You Sure ?')" wire:click="delete({{ $row->id }})"
                                             class="btn btn-outline-danger btn-rounded"><i class="fas fa-trash"></i></div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td class="text-warning" colspan="7">{{ ('Null') }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
