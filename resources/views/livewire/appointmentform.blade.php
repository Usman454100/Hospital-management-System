<div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 ">
    <div class="appointment-form">
       <h3><span>+</span> Book Appointment</h3>
       <div class="form">
          <form wire:submit.prevent="bookAppointment()">
             <fieldset>
                <div class="grid grid-cols-2 gap-4 mb-4">
            <div class="form-group">
                <input type="text" wire:model="patient_name" class="form-control form-control-sm " placeholder="Patient Name">
                @error('patient_name') <span class="text-danger" style="font-size:12px" style="font-size:12px">{{ $message }}</span> @enderror
            </div>
            <div class="form-group">
                <input type="text" wire:model="patient_phone" class="form-control form-control-sm"  placeholder="Phone">
                @error('patient_phone') <span class="text-danger" style="font-size:12px">{{ $message }}</span> @enderror
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <input type="number" wire:model="patient_age" class="form-control form-control-sm" placeholder="Age">
                        @error('patient_age') <span class="text-danger" style="font-size:12px">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                    <select wire:model="patient_gender" class="form-control form-control-sm">
                    <option value="">Select Gender</option>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                    <option value="Other">Other</option>
                    </select>
                @error('patient_gender') <span class="text-danger" style="font-size:12px">{{ $message }}</span> @enderror
            </div>
                </div>
            </div>
            
            
            <div class="form-group">
                <input type="email" wire:model="patient_email" class="form-control form-control-sm" placeholder="E-Mail">
                @error('patient_email') <span class="text-danger" style="font-size:12px">{{ $message }}</span> @enderror
            </div>
            <div class="form-group">
                <input type="date" wire:model="appointment_date" class="form-control form-control-sm"  placeholder="">
                @error('appointment_date') <span class="text-danger" style="font-size:12px">{{ $message }}</span> @enderror
            </div>
        </div>

        <!-- Doctor Selection -->
        <div class="form-group">
            <select wire:model="doctor_id" class="form-control form-control-sm">
                <option value="">Select Doctor</option>
                @foreach($doctors as $doctor)
                    <option value="{{ $doctor->id }}">
                        Dr. {{ $doctor->doctor_id }} - {{ $doctor->specializations }}
                    </option>
                @endforeach
            </select>
            @error('doctor_id') <span class="text-danger" style="font-size:12px">{{ $message }}</span> @enderror
        </div>

        <!-- Doctor Details (Auto-filled) -->
        <div class="grid grid-cols-2 gap-4 mb-4">
            <div class="row">
                <div class="col-md-6">
                     <div class="form-group">
                        <input type="text" wire:model="shift" class="form-control form-control-sm" readonly placeholder="Shift">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <input type="text" wire:model="amount" class="form-control form-control-sm" readonly  placeholder="Amount">
                    </div>
                </div>
            </div>
             <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <input type="text" wire:model="room" class="form-control form-control-sm" readonly  placeholder="Room">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <input type="text" wire:model="specialization" class="form-control form-control-sm" readonly  placeholder="Specialization">
                    </div>
                </div>
            </div>
            <div class="">
                 <!-- Display Available Slots -->
               @if (!empty($availableSlots))
                   <h5 class="mt-3"><strong>Available Slots:</strong></h5>
                   @foreach ($availableSlots as $index => $slot)
                       <div class="d-flex justify-content-between">
                           <input 
                               type="radio" 
                               wire:model="slot" 
                               value="{{ $slot['label'] }}" 
                               id="slot_{{ $index }}" 
                               class="form-check-input"
                           >
                           <label for="slot_{{ $index }}" class="form-check-label">
                               {{ $slot['label'] }}
                           </label>
                       </div>
                   @endforeach
               @endif
            </div>
        </div>
        <!-- Description -->
        <div class="form-group">
            <textarea wire:model="description" class="form-control form-control-sm"  placeholder="Description"></textarea>
        </div>
        <div class="form-group d-flex">
            <button type="submit" class="btn btn-sm btn-info" wire:loading.attr="disabled">
            <span wire:loading.remove wire:target="bookAppointment">Book Appointment</span>
            <span wire:loading wire:target="bookAppointment">
                <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                Booking...
            </span>
        </button>
        <span>
         @if (session()->has('message'))
              <div class="text-light">
                  <span style="font-size : 12px">{{ session('message') }}</span>
              </div>
          @endif
        </span>
        </div>        
             </fieldset>
          </form>
       </div>
    </div>
 </div>
