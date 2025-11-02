<div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
    <div class="appointment-form">
        <h3><span>+</span> Book Appointment</h3>
        <div class="form">
            <form wire:submit.prevent="save()">
                <fieldset>
                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div class="form-group">
                            <input type="text" wire:model.defer="patient_name" class="form-control form-control-sm" placeholder="Patient Name">
                            @error('patient_name') <span class="text-danger" style="font-size:12px">{{ $message }}</span> @enderror
                        </div>
                        <div class="form-group">
                            <input type="number" wire:model.defer="phone" class="form-control form-control-sm" placeholder="Phone">
                            @error('phone') <span class="text-danger" style="font-size:12px">{{ $message }}</span> @enderror
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <input type="number" wire:model.defer="age" class="form-control form-control-sm" placeholder="Age">
                                    @error('age') <span class="text-danger" style="font-size:12px">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <select wire:model.defer="gender" class="form-control form-control-sm">
                                        <option value="">Select Gender</option>
                                        <option value="Male">Male</option>
                                        <option value="Female">Female</option>
                                        <option value="Other">Other</option>
                                    </select>
                                    @error('gender') <span class="text-danger" style="font-size:12px">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <input type="email" wire:model.defer="email" class="form-control form-control-sm" placeholder="E-Mail">
                            @error('email') <span class="text-danger" style="font-size:12px">{{ $message }}</span> @enderror
                        </div>
                        <div class="form-group">
                            <input type="number" wire:model.defer="cnic" class="form-control form-control-sm" placeholder="CNIC No">
                            @error('cnic') <span class="text-danger" style="font-size:12px">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="form-group">
                        <select wire:model="doctor_id" class="form-control form-control-sm">
                            <option value="">Select Doctor</option>
                            @foreach($doctors as $doctor)
                                <option value="{{ $doctor->id }}">Dr. {{ $doctor->doctor_id . " - " . $doctor->specializations }}</option>
                            @endforeach
                        </select>
                        @error('doctor_id') <span class="text-danger" style="font-size:12px">{{ $message }}</span> @enderror
                    </div>

                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <input type="text" wire:model="shift" class="form-control form-control-sm" readonly placeholder="Shift">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <input type="text" wire:model="fee" class="form-control form-control-sm" readonly placeholder="Amount">
                                </div>
                            </div>
                        </div>
                    </div>

                    @if (!empty($availableSlots))
                        <h5 class="mt-3"><strong>Available Slots:</strong></h5>
                        @foreach ($availableSlots as $index => $slot)
                            <div class="d-flex justify-content-between">
                                <input type="radio" wire:model="slot" value="{{ $slot }}" id="slot_{{ $index }}" class="form-check-input">
                                <label for="slot_{{ $index }}" class="form-check-label">{{ $slot }}</label>
                            </div>
                        @endforeach
                    @endif

                    <div class="form-group">
                        <input type="text" wire:model.defer="address" class="form-control form-control-sm" placeholder="Address">
                        @error('address') <span class="text-danger" style="font-size:12px">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group">
                        <select wire:model="payment_mode" class="form-control form-control-sm">
                            <option value="">Select Payment Method</option>
                            <option value="cash">Cash at Hospital</option>
                            <option value="bank_transfer">Bank Transfer</option>
                            <option value="mobile_payment">Mobile Payment</option>
                        </select>
                        @error('payment_mode') <span class="text-danger" style="font-size:12px">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group">
                        @if($payment_mode === 'bank_transfer')
                            <input type="file" wire:model="payment_proof" class="form-control form-control-sm">
                        @endif
                        @error('payment_proof') <span class="text-danger" style="font-size:12px">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group">
                        <textarea wire:model.defer="message" class="form-control form-control-sm" placeholder="Description"></textarea>
                    </div>
                    <div class="form-group d-flex">
                        <button typw="submit" class="btn btn-sm btn-info">Save</button>
                    </div>        
                </fieldset>
            </form>
        </div>
    </div>
</div>
