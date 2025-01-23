<div>
    <link href="/css/card.css" rel="stylesheet">
<div class="container">
    <div class="row justify-content-center mt-5 ">
        <div class="col-md-6">
            @if (session()->has('message'))
                <div class="alert alert-success">
                    {{ session('message') }}
                </div>
             @endif
             @if (session()->has('message'))
               <div class="container-fluid">
                <div class="row justify-content-end">
                    <div class="col-md-4">
                        <div class="alert shadow alert-sm" style="max-width: 340px;border-radius : 30px;animation : slide-in-right 0.5s forwards">
                            <span>{{ session('message') }}</span>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                            </button>
                           </div>
                    </div>
                </div>
               </div>
            @endif
            <div class="custom-card card">
                <div class="card-header py-2 text-white">
                    <h3>Change Password</h3>
                </div>
                <div class="card-body">
                    <form wire:submit.prevent="changePassword">
                        <div class="form-group">
                            <label for="current_password">Current Password</label>
                            <input type="password" id="current_password" wire:model="current_password" class="form-control form-control-sm" required>
                            @error('current_password') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                    
                        <div class="form-group">
                            <label for="new_password">New Password</label>
                            <input type="password" id="new_password" wire:model="new_password" class="form-control form-control-sm" required>
                            @error('new_password') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                    
                        <div class="form-group">
                            <label for="new_password_confirmation">Confirm New Password</label>
                            <input type="password" id="new_password_confirmation" wire:model="new_password_confirmation" class="form-control form-control-sm" required>
                            @error('new_password_confirmation') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        <button type="submit" class="btn btn-primary">Change Password</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
