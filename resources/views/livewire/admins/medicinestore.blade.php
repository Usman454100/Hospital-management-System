<div>
        <link href="/css/card.css" rel="stylesheet">
        @if(session()->has('message'))
            <div class="alert alert-sm alert-success position-fixed" 
                style="bottom: 20px; right: 20px; border-radius: 30px; z-index: 1050;">
                {{ session('message') }}
            </div>
        @endif
        @if($check === true)
    <div class="container">
        <div class="row">
            <div class="col">
                <div class="custom-card card">
                    <div class="card-header py-2">
                        <h5>Medicine Store</h5>
                    </div>
                    <div class="card-body">
                        <form wire:submit.prevent="{{ $editMode ? 'update()' : 'save()' }}">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                    <input type="text" wire:model="medicine_name" class="form-control form-control-sm" placeholder="Medicine Name">
                                    @error('medicine_name') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                    <input type="text" wire:model="medicine_code" class="form-control form-control-sm" placeholder="Medicine Code">
                                    @error('medicine_code') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                    <select wire:model="category" class="form-control form-control-sm" placeholder="Medicine Category">
                                        <option value="" selected >Medicine Category</option>
                                        <option value="Pain relief">Pain relief</option>
                                        <option value="Antibiotics">Antibiotics</option>
                                        <option value="Cold/Fever">Cold & Fever</option>
                                        <option value="Gastric">Gastric</option>
                                        <option value="Diabetes">Diabetes</option>
                                    </select>
                                    @error('category') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                    <input type="text" wire:model="brand" class="form-control form-control-sm" placeholder="Brand Name">
                                    @error('brand') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                    <input type="number" wire:model="price" class="form-control form-control-sm" placeholder="Medicine price">
                                    @error('price') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                    <input type="number" wire:model="purchase_price" class="form-control form-control-sm" placeholder="Purchase Price">
                                    @error('purchase_price') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                    <input type="number" wire:model="stock_quantity" class="form-control form-control-sm" placeholder="Stock Quantity">
                                    @error('stock_quantity') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                            <input type="date" wire:model="expiration_date" class="form-control form-control-sm" placeholder="expiration_date ">
                                            @error('expiration_date') <span class="text-danger">{{ $message }}</span> @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                            <select wire:model="dosage" class="form-control form-control-sm" >
                                               <option value="" selected >Dosage </option>
                                               <option value="Tablet "> Tablet</option>
                                               <option value="Syrup">Syrup</option>
                                               <option value="Injection">Injection</option>
                                            </select>
                                            @error('dosage') <span class="text-danger">{{ $message }}</span> @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                    <input type="text" wire:model="supplier_name" class="form-control form-control-sm" placeholder="Supplier Name">
                                    @error('supplier_name') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <textarea wire:model="description" class="form-control form-control-sm" placeholder="Start Typing ..."></textarea>
                                @error('description') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                            <div class="form-group">
                                <div wire:click="false()" class="btn btn-sm btn-outline-secondary float-right" style="border-radius : 30px">Cancel</div>
                                <button type="submit" class="btn btn-sm btn-info float-right" style="border-radius : 30px" >{{ $editMode ? 'Update' : 'Save' }}</button>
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
                <div class="card-header d-flex align-items-center justify-content-between py-2">
                    <h5 class="mb-0">Medicine Store</h5>
                    <input type="text" wire:model="search" class="form-control form-control-sm w-25 mx-2" placeholder="Start Searching ..."   style="border-radius: 30px;">
                    <div onclick="@this.call('true'); @this.call('resetform'); @this.call('editMode')" class="btn btn-sm btn-outline-light" style="border-radius: 30px;">
                        Add New
                    </div>
                </div>

                    <div class="card-body">
                        <table class="table table-sm table-hover">
                            <thead>
                                <tr>
                                    <th>Sr.No</th>
                                    <th>Medicine Name</th>
                                    <th>Medicine Code</th>
                                    <th>Price</th>
                                    <th>Stock</th>
                                    <th>Expiry Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($medicines as $row)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $row->medicine_name }}</td>
                                    <td>{{ $row->medicine_code }}</td>
                                    <td>{{ $row->price }}</td>
                                    <!-- <td>{{ $row->stock_quantity }}</td> -->
                                     <td>
                                        <span style="
                                            color: {{ $row->stock_quantity == 0 ? 'red' : ($row->stock_quantity < 10 ? '#FFE51E' : 'green') }};
                                            font-weight: bold;">
                                            {{ $row->stock_quantity }}
                                        </span>
                                    </td>
                                    <td>{{ $row->expiration_date }}</td>
                                    <td>
                                        <button wire:click="showmedicine({{ $row->id }})" class="btn btn-outline-warning btn-rounded"><i class="fa-regular fa-eye"></i></button>
                                        <button onclick="@this.call('true');@this.call('edit',({{ $row->id }}))" class="btn btn-outline-info btn-rounded"><i class="fas fa-pen"></i></button>
                                        <div title="delete request" onclick="return confirm('Are You Sure ?')"
                                        wire:click="delete({{ $row->id }})" class="btn btn-outline-danger btn-rounded"><i class="fas fa-trash"></i></div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        @if($medicines->isEmpty() )
                            <p colspan="6" class="text-danger text-center">No Medicines Found.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
    <div class="container">
        <div class="row justify-content-center">
            <div class="col">
                <!-- Modal for Viewing Employee Details -->
                @if ($modalVisible)
                    <div class="modal fade show d-block " tabindex="-1" role="dialog" aria-hidden="true" style="background: rgba(0, 0, 0, 0.5);">
                        <div class="modal-dialog modal-lg" role="document">
                            <div class="modal-content bg-light" style="border-radius : 30px;height:450px;width : 500px;margin-left : 200px; margin-top : 100px">
                                <div class="modal-header">
                                    <h5 class="modal-title">Employee Details</h5>
                                    <button type="button" class="close" wire:click="closeModal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body" style="font-size:13px">
                                   <table class="table table-sm table-hover">
                                    <tr>
                                        <th>Medicine Name</th>
                                        <td>{{ $medicine->medicine_name }}</td>
                                    </tr>
                                    <tr>
                                        <th>Medicine Code</th>
                                        <td>{{ $medicine->medicine_code }}</td>
                                    </tr>
                                    <tr>
                                        <th>Medicine Category</th>
                                        <td>{{ $medicine->category }}</td>
                                    </tr>
                                    <tr>
                                        <th>Medicine Brand</th>
                                        <td>{{ $medicine->brand }}</td>
                                    </tr>
                                    <tr>
                                        <th>Medicine Price</th>
                                        <td>{{ $medicine->price }}</td>
                                    </tr>
                                    <tr>
                                        <th>Purchase Price </th>
                                        <td>{{ $medicine->purchase_price }}</td>
                                    </tr>
                                    <tr>
                                        <th>Stock Quantity</th>
                                        <td>{{ $medicine->stock_quantity }}</td>
                                    </tr>
                                    <tr>
                                        <th>Expiration Date</th>
                                        <td>{{ $medicine->expiration_date }}</td>
                                    </tr>
                                    <tr>
                                        <th>Supplier Name </th>
                                        <td>{{ $medicine->supplier_name }}</td>
                                    </tr>
                                    <tr>
                                        <th>Medicine Dosage</th>
                                        <td>{{ $medicine->dosage }}</td>
                                    </tr>
                                   </table>
                                   <p class="m-0" style="font-size:13px"><strong>Description : </strong> {{ $medicine->description }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>