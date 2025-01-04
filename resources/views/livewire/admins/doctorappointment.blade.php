<div>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col">
                <h3 class="text-info">{{ env('APP_NAME') }} Doctor Appointment</h3>
                <div class="card">
                    <div class="card-header bg-dark text-white text-center">
                        <h5>Make Appointment</h5>
                    </div> 
                    <div class="card-body">
                            <form wire:submit.prevent="{{ $editMode ? 'updateappointment' : 'makeappointment' }}">
                            <div class="row">
                            <div class="col-md-6 form-group">
                                <input type="text" wire:model="name" class="form-control @error('name') is-invalid @enderror" Placeholder="Patient Name">
                                @error('name') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                            <div class="col-md-6 form-group">
                                <input type="email" wire:model="email" class="form-control @error('email') is-invalid @enderror" Placeholder="Patient E-Mail">
                                @error('email') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <input type="number" wire:model="phone" class="form-control @error('phone') is-invalid @enderror" Placeholder="Patient Phone">
                                @error('phone') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                            <div class="col-md-6 form-group">
                                <input type="text" wire:model="address" class="form-control @error('address') is-invalid @enderror" Placeholder="Patient Address">
                                @error('address') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <input type="datetime-local" wire:model="time" class="form-control @error('time') is-invalid @enderror">
                                @error('time') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                            <div class="col-md-6 form-group">
                                <select wire:model="doctor_id" class="form-control" required>
                                    <option value="" seletced>Select Doctor</option>
                                    @forelse ($employees as $row)
                                        <option value="{{ $row->id }}">Dr. {{ $row->first_name }} {{ $row->last_name }} - {{ $row->specialist }}</option>
                                    @empty
                                        <option value="">No Doctor Found!</option>
                                    @endforelse
                                </select>
                                @error('doctor_id') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="row">
                            <div class="col form-group">
                                <textarea wire:model="message" class="form-control @error('message') is-invalid @enderror" Placeholder="Write Some Message..."></textarea>
                                @error('message') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                        </div>
                            <div class="btn-group">
                                <button type="submit" class="btn btn-primary btn-sm">{{ $editMode ? 'Update' : 'Save' }}</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="container">
                <div class="row">
                    <div class="col">
                        <div class="card">
                            <div class="card-header bg-dark text-white text-center">
                                <h5>Make Appointment</h5>
                            </div>
                            <div class="card-body">
                                @if (session()->has('success'))
                                    <span>{{ session('success') }}</span>
                                @endif
                                <table class="table responsive table-sm">
                                    <tr>
                                        <th>ID</th>
                                        <th>Name</th>
                                        <th>E-Mail</th>
                                        <th>Phone</th>
                                        <th>Address</th>
                                        <th>Doctor</th>
                                        <th>Time/Date</th>
                                        <th>Message</th>
                                        <th>Action</th>
                                    </tr>
                                    @forelse ($appointment as $employees => $app)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $app->name }}</td>
                                            <td>{{ $app->email }}</td>
                                            <td>{{ $app->address }}</td>
                                            <td>{{ $app->phone }}</td> 
                                            <td>{{ $app->name ?? 'Not Assigned' }}</td>
                                            <td>{{ $app->time }}</td>
                                            <td>{{ $app->message }}</td>
                                            <td><button title="delete request" onclick="return confirm('Are You Sure ?')"
                                            wire:click="delete({{ $app->id }})" class="btn btn-outline-danger btn-rounded"><i class="fas fa-trash"></i></button>
                                            <button wire:click="edit({{ $app->id }}) {{ $this->check = false }}"class="btn btn-outline-info btn-rounded"><i class="fas fa-pen"></i></button>
                                            </td>
                                        </tr>
                                        @empty
                                        <td class="text-warning">{{('Null') }}</td>
                                        <td class="text-warning">{{('Null') }}</td>
                                        <td class="text-warning">{{('Null') }}</td>
                                        <td class="text-warning">{{('Null') }}</td>
                                        <td class="text-warning">{{('Null') }}</td>
                                        <td class="text-warning">{{('Null') }}</td>
                                        <td class="text-warning">{{('Null') }}</td>
                                        <td class="text-warning">{{('Null') }}</td>
                                        <td class="text-warning">{{('Null') }}</td>
                                        </tr>
                                    @endforelse
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
