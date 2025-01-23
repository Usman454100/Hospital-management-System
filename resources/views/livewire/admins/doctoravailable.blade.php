<div>
    <link href="/css/card.css" rel="stylesheet">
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
    <div class="container">
        <div class="row">
            <div class="col">
                <div class="custom-card card">
                    <div class="card-header py-3">
                        <h3>Available Doctor Slot</h3>
                    </div>
                    <div class="card-body">
                        <form wire:submit.prevent="save">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Doctor <span class="text-danger">*</span></label>
                                        <select wire:model="doctorname" class="form-control form-control-sm">
                                            <option value="" selected>Select Doctor</option>
                                            @if(!empty($employedoctor) && $employedoctor->isNotEmpty())
                                            @foreach ($employedoctor as $row)
                                                <option value="{{ $row->first_name .' '. $row->last_name }}">Dr.{{ $row->first_name .' '. $row->last_name . ' - ' . $row->specialist }}</option>
                                            @endforeach
                                            @else
                                            <option value="">No doctors available</option>
                                            @endif
                                        </select>
                                        @error('doctorname') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="from-group">
                                        <label>Consultation Duration <span class="text-danger">*</span></label>
                                        <input type="number" wire:model="duration" class="form-control form-control-sm" placeholder="Minutes">
                                        @error('duration') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="from-group">
                                        <label>Shift <span class="text-danger">*</span></label>
                                        <select wire:model="shift" class="form-control form-control-sm">
                                            <option value="" selected> Select Shift</option>
                                            <option value="Morning">Morning</option>
                                            <option value="Evening">Evening</option>
                                        </select>
                                        @error('shift') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <label>Charge <span class="text-danger">*</span></label>
                                        <select wire:model="charges" class="form-control form-control-sm">
                                            <option value="" selected> Select Fee</option>
                                            <option value="Appointment Fee">Appointment Fee</option>
                                            <option value="Consultance Fee">Consultance Fee</option>
                                        </select>
                                        @error('charges') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                                <div class="col-md-3">
                                    <div class="from-group">
                                        <label>Amount <span class="text-danger">*</span></label>
                                        <input type="number" wire:model="amount" class="form-control form-control-sm" placeholder="Amount">
                                        @error('amount') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Rooms Assignement <span class="text-danger">*</span></label>
                                        <select wire:model="room" class="form-control form-control-sm">
                                            <option value="" selected>Select Rooms</option>
                                            <option value="Private">Private</option>
                                            @if(!empty($rooms) && $rooms->isNotEmpty())
                                            @foreach ($rooms as $row)
                                                <option value="{{ $row->id .' '. $row->type }}">{{ $row->id .' '. $row->type }}</option>
                                            @endforeach
                                        @else
                                            <option value="">No doctors available</option>
                                        @endif                                           
                                        </select>
                                        @error('room') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-md-9">
                                    <div class="from-group">
                                        <label>Specializations <span class="text-danger">*</span></label>
                                        <input type="text" wire:model="specialization" class="form-control form-control-sm" >
                                        @error('specialization') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            </div>
                                <div class="row">
                                    <div class="col"></div>
                                </div>
                        <div class="row">
                            <div class="col">
                                <ul class="nav nav-pills bg-white shadow-none">
                                    @foreach ($schedule as $day => $slots)
                                        <li class="nav-item">
                                            <a data-toggle="pill" class="nav-link {{ $loop->first ? 'active' : '' }}" href="#{{ $day }}">{{ $day }}</a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col">
                                <div class="tab-content">
                                    @foreach ($schedule as $day => $slots)
                                        <div id="{{ $day }}" class="tab-pane fade {{ $loop->first ? 'show active' : '' }}">
                                            @foreach ($slots as $index => $slot)
                                                <div class="row">
                                                    <div class="col-md-5">
                                                        <label>Time From <span class="text-danger">*</span></label>
                                                        <input type="time" wire:model.defer="schedule.{{ $day }}.{{ $index }}.from" class="form-control form-control-sm" required>
                                                        @error("schedule.$day.$index.from") <span class="text-danger">{{ $message }}</span> @enderror
                                                    </div>
                                                    <div class="col-md-5">
                                                        <label>Time To <span class="text-danger">*</span></label>
                                                        <input type="time" wire:model.defer="schedule.{{ $day }}.{{ $index }}.to" class="form-control form-control-sm" required>
                                                        @error("schedule.$day.$index.to") <span class="text-danger">{{ $message }}</span> @enderror
                                                    </div>
                                                    <div class="col-md-2">
                                                        <button type="button" class="btn btn-danger btn-sm mt-4" wire:click.prevent="removeTimeSlot('{{ $day }}', {{ $index }})">Remove</button>
                                                    </div>
                                                </div>
                                            @endforeach
                                            <button type="button" class="btn btn-info btn-sm mt-3" wire:click.prevent="addTimeSlot('{{ $day }}')">+ Add New</button>
                                        </div>
                                    @endforeach
                                    @error("schedule") <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>

                            <div class="row">
                                <div class="col">
                                    <div class="form-group" style="float: right">
                                        <button type="submit" class="btn btn-info btn-sm">{{ $doctorId ? 'Update' : 'Save' }}</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
