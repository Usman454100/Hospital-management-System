<div>
<div class="container">
    <div class="row justify-content-center mt-5 ">
        <div class="col-md-6">
            @if (session()->has('message'))
                <div class="alert alert-success">
                    {{ session('message') }}
                </div>
             @endif
            <div class="card">
                <div class="card-header bg-dark text-white">
                    <h3>Change Password</h3>
                </div>
                <div class="card-body">
                    <form wire:submit.prevent="changePassword">
                        <div class="form-group">
                            <label for="current_password">Current Password</label>
                            <input type="password" id="current_password" wire:model="current_password" class="form-control" required>
                            @error('current_password') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                    
                        <div class="form-group">
                            <label for="new_password">New Password</label>
                            <input type="password" id="new_password" wire:model="new_password" class="form-control" required>
                            @error('new_password') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                    
                        <div class="form-group">
                            <label for="new_password_confirmation">Confirm New Password</label>
                            <input type="password" id="new_password_confirmation" wire:model="new_password_confirmation" class="form-control" required>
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
