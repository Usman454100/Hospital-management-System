<div>
    <link href="/css/card.css" rel="stylesheet">
    @if (session()->has('message'))
       <div class="container-fluid">
        <div class="row justify-content-end">
            <div class="col-md-4">
                <div class="alert shadow alert-sm" style="max-width: 330px;border-radius : 30px;animation : slide-in-right 0.5s forwards;">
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
                    <div class="card-header d-flex justify-content-between py-2">
                        <h5>Report Types</h5>
                        <button wire:click="show()" class="btn btn-sm btn-outline-light" style="border-radius:30px">{{ $showform ? 'Hide Form' : 'Show Form' }}</button>
                    </div>
                    <div class="card-body">
                        @if($showform)
                            <div class="row">
                            <div class="col-md-8 offset-2">
                                <form wire:submit.prevent="{{ $editMode ? 'update()':'save()' }}">
                                    <div class="d-flex justify-content-around">
                                        <div class="form-group">
                                        <input type="text" wire:model="report_name" class="form-control form-control-sm" placeholder="Report Name">
                                        @error('report_name') <span class="text-danger" style="font-size:12px">{{ $message }}</span> @enderror
                                    </div>
                                    <div class="form-group">
                                        <input type="text" wire:model="report_price" class="form-control form-control-sm" placeholder="Report Price">
                                        @error('report_price') <span class="text-danger" style="font-size:12px">{{ $message }}</span> @enderror
                                    </div>
                                    <div class="form-group">
                                        <select wire:model="report_category" class="form-control form-control-sm">
                                            <option value="" selected>Report Category</option>
                                            <option value="Pathologist">Pathologist</option>
                                            <option value="Radiologist">Radiologist</option>
                                        </select>
                                        @error('report_category') <span class="text-danger" style="font-size:12px">{{ $message }}</span> @enderror
                                    </div>
                                    <div class="form-group">
                                        <button type="submit" class="btn btn-sm btn-info">{{ $editMode ? 'Update':'Save' }}</button>
                                    </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                        @endif
                        <div class="row">
                            <div class="col">
                                <table class="table table-sm table-hover">
                                    <thead>
                                        <tr>
                                            <th>Sr.No</th>
                                            <th>Report Name</th>
                                            <th>Report Price</th>
                                            <th>Report Category</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($report as $row)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $row->report_name }}</td>
                                                <td>{{ $row->report_price }}</td>
                                                <td>{{ $row->report_category }}</td>
                                                <td><button wire:click="edit({{ $row->id }})"  class="btn btn-outline-info btn-rounded"><i class="fas fa-pen"></i></button>
                                                <button onclick="alert('Are You Sure To Delete This Data.')" wire:click="delete({{ $row->id }})" class="btn btn-outline-danger btn-rounded"><i class="fas fa-trash"></i></button></td>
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
     </div>
</div>
