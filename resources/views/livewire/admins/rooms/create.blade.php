<div>
    <link href="/css/card.css" rel="stylesheet">
    <div class="container">
        <div class="row">
            <div class="col">
                <div class="custom-card card">
                    <div class="card-header py-2 d-flex justify-content-between"> 
                        <h5 class="mt-2">Add New Room</h5>
                        <div wire:click="show_index" class="btn btn-sm btn-outline-light mt-2" style="border-radius:30px">Cancel</div>
                    </div>
                    <div class="card-body">
                        <form wire:submit.prevent="add_room()">
                            <div class="row">
                                <div class="col-md-3 form-group">
                            <label>Block</label>
                            <select name="block_id" wire:model.lazy="block_id" class="form-control form-control-sm">
                                <option selected value="">Choose Block</option>
                                @forelse ($blocks as $block)
                                    <option value="{{ $block->id }}">{{ $block->blockname }}</option>
                                @empty
                                    <option value="">Null</option>
                                @endforelse
                            </select>

                            @error('block_id')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="col-md-3 form-group">
                            <label for="type">Room Type</label>
                            <select wire:model.lazy="type" class="form-control form-control-sm" name="type"
                                id="">
                                <option value="">Select Type</option>
                                <option value="ward">Ward</option>
                                <option value="private">Private</option>
                                <option value="semi-private">Semi-Private</option>
                                <option value="general">general</option>
                            </select>
                            @error('type')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="col-md-3 form-group">
                            <label>Room No</label>
                            <input type="text" wire:model="room_no" class="form-control form-control-sm">
                            @error('room_no')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="col-md-3 form-group">
                            <label for="status">Status</label>
                            <select wire:model.lazy="status" class="form-control form-control-sm" name="status"
                                id="">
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
                            <button type="submit" class="btn btn-sm btn-info">Add New Room</button>
                        </div>
                            </div>   
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
