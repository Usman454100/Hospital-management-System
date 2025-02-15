<div>
    @if (session()->has('message'))
       <div class="container-fluid">
        <div class="row justify-content-end">
            <div class="col-md-4">
                <div class="alert shadow alert-sm" style="max-width: 300px;border-radius : 30px;animation : slide-in-right 0.5s forwards">
                    <span style="font-size : 13px">{{ session('message') }}</span>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                    </button>
                   </div>
            </div>
        </div>
       </div> 
    @endif
    <link href="/css/card.css" rel="stylesheet">
     <div class="container">
        <div class="row">
            <div class="col">
                <div class="custom-card card">
                    <div class="card-header py-2">
                        <h5 class="mt-2">User Report</h5>
                    </div>
                    <div class="card-body">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Sr.No</th>
                                    <th>User Name</th>
                                    <th>E-Mail</th>
                                    <th>Role</th>
                                    <th>Status</th>
                                    <th>Check</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($users as $user)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $user->name }}</td>
                                    <td>{{ $user->email }}</td>
                                    <td>{{ $user->role->name }}</td>
                                    <td>
                                        <span class="badge {{ $user->is_active ? 'badge-success' : 'badge-danger' }} mr-3">
                                                {{ $user->is_active ? 'Active' : 'Inactive' }}
                                        </span> 
                                    </td>
                                    <td>
                                        <label class="switch">
                                            <input type="checkbox" wire:click="toggleStatus({{ $user->id }})" {{ $user->is_active ? 'checked' : '' }}>
                                            <span class="slider round"></span>
                                        </label>
                                    </td>
                                    <td><div class="btn btn-sm btn-outline-danger" wire:click="delete({{ $user->id }})"><i class="fas fa-trash"></i></div></td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
     </div>
     <style>
        /* The switch - the box around the slider */
.switch {
  position: relative;
  display: inline-block;
  width: 60px;
  height: 34px;
}

/* Hide default HTML checkbox */
.switch input {
  opacity: 0;
  width: 0;
  height: 0;
}

/* The slider */
.slider {
  position: absolute;
  cursor: pointer;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background-color: #ccc;
  -webkit-transition: .4s;
  transition: .4s;
}

.slider:before {
  position: absolute;
  content: "";
  height: 26px;
  width: 26px;
  left: 4px;
  bottom: 4px;
  background-color: white;
  -webkit-transition: .4s;
  transition: .4s;
}

input:checked + .slider {
  background-color: #2196F3;
}

input:focus + .slider {
  box-shadow: 0 0 1px #2196F3;
}

input:checked + .slider:before {
  -webkit-transform: translateX(26px);
  -ms-transform: translateX(26px);
  transform: translateX(26px);
}

/* Rounded sliders */
.slider.round {
  border-radius: 34px;
}

.slider.round:before {
  border-radius: 50%;
}
     </style>
</div>
