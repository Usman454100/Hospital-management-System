<div>
    @if ($check === true)
    <div class="container">
        <div class="row">
            <div class="col">
                <div class="card">
                    <div class="card-header">
                        <h5>Income Source</h5>
                    </div>
                    <div class="card-body">
                        <form wire:submit.prevent="{{ $editMode ? 'update()' : 'save()' }}">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <select class="form-control" wire:model="income_type">
                                            <option value="" selected>Income Type</option>
                                           @foreach ($incometype as $row)
                                               <option value="{{ $row->income_type }}">{{ $row->income_type }}</option>
                                           @endforeach
                                        </select>
                                        @error('income_type') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <input type="text" class="form-control" wire:model="name" placeholder="Name">
                                        @error('name') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <input type="text" class="form-control" wire:model="invoice_number" placeholder="Invoice  Number">
                                        @error('invoice_number') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <input type="date" class="form-control" wire:model="date" placeholder="Date">
                                        @error('date') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <input type="number" class="form-control" wire:model="amount" placeholder="Amount (Rs) ">
                                        @error('amount') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <input type="file" class="form-control" wire:model="document" placeholder="document ">
                                        @error('document') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                    {{-- New Photo Preview 
                                    @if ($document)
                                    <img src="{{ $document->temporaryUrl() }}" 
                                     class="w-32 h-32 object-cover" width="150px" height="150px">    
                                    @endif --}}
                                </div>
                            </div>
                            <div class="row">
                                <div class="col">
                                    <div class="form-group">
                                        <textarea class="form-control" wire:model="description" placeholder="Write Some Description... "></textarea>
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
    <div class="container">
        <div class="row">
            <div class="col">
                <div class="card">
                    <div class="row">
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
                    </div>
                    <div class="card-header">
                        <div class="row">
                            <div class="col-md-10"><h5>Income Source </h5></div>
                            <div class="col-md-2"><div class="btn btn-sm btn-info" wire:click="true()">Add New</div></div>
                        </div>
                    </div>
                    <div class="card-body">
                        <table class="table responsive table-sm">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Income Type</th>
                                    <th>Name</th>
                                    <th>Invoice Number</th>
                                    <th>Date</th>
                                    <th>Amount</th>
                                    <th>Description</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($incomes as $row)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $row->income_type }}</td>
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
