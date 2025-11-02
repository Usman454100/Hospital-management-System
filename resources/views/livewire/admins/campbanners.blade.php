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
    <div wire:poll.5s="checkExpiredBanners">
    @if($check == true)
    <div class="container">
        <div class="row">
            <div class="col">
                <div class="custom-card card">
                    <div class="card-header py-2 d-flex justify-content-between">
                        <h5 class="mt-2">Camp Banner</h5>
                        <div wire:click="checktfalse" class="btn btn-sm btn-outline-light mt-2" style="border-radius:30px">Cancel</div>
                    </div>
                    <div class="card-body">
                        <form wire:submit.prevent="{{ $editMode ? 'update' : 'save' }}">
                            <div class="row">
                                <div class="col">
                                    <div class="form-group">
                                        <input type="text" wire:model="title" class="form-control form-control-sm" placeholder="Tilte">
                                        @error('title') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            </div>
                             <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <input type="file" wire:model="image" class="form-control form-control-sm" placeholder="Image">
                                        @error('image') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <select wire:model="order" class="form-control form-control-sm">
                                            <option value="" selected>Select Design</option>
                                            <option value="1">Flip Card With Image</option>
                                            <option value="2">Slide Down Content</option>
                                        </select>
                                        @error('order') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            </div>
                             <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <input type="datetime-local" wire:model="start_time" class="form-control form-control-sm" placeholder="start_time">
                                        @error('start_time') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <input type="datetime-local" wire:model="end_time" class="form-control form-control-sm" placeholder="end_time">
                                        @error('end_time') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col">
                                    <div class="form-group">
                                        <textarea  wire:model="description" class="form-control form-control-sm" placeholder="Write Some Description ..."></textarea>
                                        @error('description') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col d-flex justify-content-end">
                                    <button type="submit" class="btn btn-sm btn-info">{{ $editMode ? 'Update' : 'Save' }} Banner</button>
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
                <div class="custom-card card">
                    <div class="card-header py-2 d-flex justify-content-between">
                        <h5 class="mt-2">Camp Banner</h5>
                        <div wire:click="checktrue" class="mt-2 btn btn-sm btn-outline-light" style="border-radius:30px">Create Banner</div>
                    </div>
                    <div class="card-body">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Sr.No</th>
                                    <th>Photo</th>
                                    <th>Title</th>
                                    <th>Status</th>
                                    <th>Check</th>
                                    <th>Start Time</th>
                                    <th>End Time</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($banners as $banner)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td><img src="{{ asset('storage/uploads/' . $banner->image) }}" width="100" alt="Banner Image"></td>
                                        <td>{{ $banner->title }}</td>
                                        <td>
                                            <div class="badge {{ $banner->is_active ? 'badge-success' : 'badge-danger' }}">
                                                {{ $banner->is_active ? 'Active' : 'Inactive' }}
                                            </div>
                                        </td>
                                        <td>
                                            <label class="switch">
                                            <input type="checkbox" wire:click="toggleStatus({{ $banner->id }})" {{ $banner->is_active ? 'checked' : '' }}>
                                            <span class="slider round"></span>
                                        </label>
                                        </td>
                                        <td>{{ $banner->start_time }}</td>
                                        <td>{{ $banner->end_time }}</td>
                                        <td>
                                            <button class="btn btn-outline-info btn-rounded" wire:click="edit({{ $banner->id }})"><i class="fas fa-pen"></i></button>
                                            <button class="btn btn-outline-danger btn-rounded" wire:click="delete({{ $banner->id }})"><i class="fas fa-trash"></i></button>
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
