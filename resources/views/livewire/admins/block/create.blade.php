<div>
    <link href="/css/card.css" rel="stylesheet">
    <div class="container">
        <div class="row">
            <div class="col">
                <div class="custom-card card">
                    <div class="card-header py-2 d-flex justify-content-between">
                        <h5 class="mt-2">Add Block</h5>
                        <a wire:click="show_index" class="btn btn-sm btn-outline-light mt-2" style="border-radius:30px" href="">Cancel</a>
                    </div>
                    <div class="card-body">
                        <form wire:submit.prevent="add_item()"> 
                            <div class="form-group">
                                <label for="blockname">Black Name</label>
                                <input type="text" name="blockname" class="form-control" placeholder="Enter Block Name"
                                    wire:model.lazy="blockname">
                                @error('blockname')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="blockcode">Black Code</label>
                                <input type="text" name="blockcode" class="form-control" placeholder="Enter Block Code"
                                    wire:model.lazy="blockcode">
                                @error('blockcode')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="Department">Department</label>
                                <select class="form-control" wire:model="department">
                                    <option value="" selected>Select Department</option>
                                    @foreach($departments as $department)
                                    <option value="{{ $department->department }}">{{ $department->department }}</option>
                                    @endforeach
                                </select>
                                @error('department')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="form-group d-flex justify-content-end">
                                <input type="submit" class="btn btn-primary btn-sm" value="{{ $button_text }}">
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
