<div>
    <link href="/css/card.css" rel="stylesheet">
    @if (session()->has('message'))
       <div class="container-fluid">
        <div class="row justify-content-end"> 
            <div class="col-md-4">
                <div class="alert shadow alert-sm" style="max-width: 350px;border-radius : 30px;animation : slide-in-right 0.5s forwards">
                    <span>{{ session('message') }}</span>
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
                    <div class="card-header py-2 d-flex justify-content-between"> 
                        <h5 class="mt-2">Add New Beds</h5>
                        <div wire:click="checkfalse" class="btn btn-sm btn-outline-light mt-2" style="border-radius:30px">Cancel</div>
                    </div>
                    <div class="card-body">
                        <form wire:submit.prevent="{{ $editmode ? 'update' : 'save' }}">
                            <div class="row">
                                <!-- Block Dropdown -->
                                <div class="col-md-4 form-group">
                                    <label>Block <span class="text-danger">*</span></label>
                                    <select wire:model="block_id" class="form-control form-control-sm">
                                        <option selected value="">Choose Block</option>
                                        @foreach($blocks as $block)
                                            <option value="{{ $block->id }}">{{ $block->blockname }}</option>
                                        @endforeach
                                    </select>
                                    @error('block_id')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <!-- Room Type Dropdown -->
                                <div class="col-md-4 form-group">
                                    <label for="type">Room Type <span class="text-danger">*</span></label>
                                    <select wire:model="type" class="form-control form-control-sm" name="type">
                                        <option value="">Select Type</option>
                                        @foreach($roomtypes as $room)
                                        <option value="{{ $room }}">{{ $room }}</option>
                                        @endforeach
                                    </select>
                                    @error('type')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <!-- Room No Dropdown (Dependent on Block) -->
                                <div class="col-md-4 form-group">
                                    <label>Room No <span class="text-danger">*</span></label>
                                    <select wire:model="room_no" class="form-control form-control-sm">
                                        <option value="">Select Room</option>
                                        @forelse($rooms as $id => $room_no)
                                            <option value="{{ $room_no }}">{{ $room_no }}</option>
                                        @empty
                                            <option value="" disabled>No Rooms Found</option>
                                        @endforelse
                                    </select>
                                    @error('room_no')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <!-- Bed No Input -->
                                <div class="col-md-4 form-group">
                                    <label>Bed No <span class="text-danger">*</span></label>
                                    <input type="number" wire:model="bed_no" class="form-control form-control-sm">
                                    @error('bed_no')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <!-- Status Dropdown -->
                                <div class="col-md-4 form-group">
                                    <label for="status">Status <span class="text-danger">*</span></label>
                                    <select wire:model="status" class="form-control form-control-sm">
                                        <option value="">Select Status</option>
                                        <option value="available">Available</option>
                                        <option value="occupied">Occupied</option>
                                        <option value="maintenance">Maintenance</option>
                                    </select>
                                    @error('status')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="form-group">
                                <button type="submit" class="btn btn-sm btn-info">{{ $editmode ? 'Update' : 'Save' }}</button>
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
                    <div class="card-header py-2 d-flex justify-content-between"> 
                        <h5 class="mt-2">HMS Beds</h5>
                        <div wire:click="checktrue" class="btn btn-sm btn-outline-light mt-2" style="border-radius:30px">Add Beds</div>
                    </div>
                    <div class="card-body">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Sr.No</th>
                                    <th>Block Name</th>
                                    <th>Room No</th>
                                    <th>Bed No</th>
                                    <th>Status</th>
                                    <th>Date & Time</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($bed as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $item->blocknamecode->blockname ?? null}}</td>
                                    <td>{{ $item->room_no }}</td>
                                    <td>{{ $item->bed_no }}</td>
                                    <td>{{ $item->status }}</td>
                                    <td>{{ $item->created_at }}</td>
                                    <td><div wire:click="edit({{ $item->id }})" class="btn btn-outline-info btn-rounded"><i class="fas fa-pen"></i></div>
                                        <button wire:click="delete({{ $item->id }})" class="btn btn-outline-danger btn-rounded"
                                        onclick="alert('Are You Sure?')"><i class="fas fa-trash"></i></button>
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
