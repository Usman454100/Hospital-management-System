<div>
    <link href="/css/card.css" rel="stylesheet">
    <div class="container">
        <div class="row">
            <div class="col">
                <div class="custom-card card">
                    <div class="card-header py-2 d-flex justify-content-between">
                        <h5 class="mt-2">HMS Bed</h5>
                        <div wire:click="show_index" class="btn btn-sm btn-outline-light mt-2" style="border-radius:30px">Cancel</div>
                    </div>
                    <div class="card-body">
                       <form wire:submit.prevent="add_bed()">
                        <div class="form-group">
                            <label for="Room">Room</label>
                            <select name="Room" wire:model.lazy="room_id" class="form-control form-control-sm" required>
                                <option selected>Choose Room</option>
                                @forelse ($rooms as $room)
                                    <option value="{{ $room->id }}">room {{ $room->id }}</option>
                                @empty
                                    <option value="">Null</option>
                                @endforelse
                            </select>
                            @error('room_id')
                                <span class="text-red-500 text-danger text-xs">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="patient">Patient</label>
                            <select name="patient" wire:model.lazy="patient_id" class="form-control form-control-sm">
                                <option value="null" selected>Choose Patient</option>
                                @forelse ($patients as $patient)
                                    <option value="{{ $patient->id }}" @if(in_array($patient->id, $assignedDoctors)) disabled @endif>
                                        {{ $patient->patient_name }}</option>
                                @empty
                                    <option value="">Null</option>
                                @endforelse
                            </select>
                            @error('patient_id')
                                <span class="text-red-500 text-danger text-xs">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="a_time">Alloted Time</label>
                            <input type="datetime-local" name="alloted_time" wire:model.lazy="alloted_time"
                                class="form-control form-control-sm">
                            @error('alloted_time')
                                <span class="text-red-500 text-danger text-xs">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label >DisCharge Time</label>
                            <input type="datetime-local" wire:model="discharge_time"
                                class="form-control form-control-sm">
                            @error('discharge_time')
                                <span class="text-red-500 text-danger text-xs">{{ $message }}</span>
                            @enderror
                        </div>
 
                        <div class="form-group">
                            <input type="submit" class="btn btn-primary btn-sm" value="Save">
                        </div>
                    </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

