<div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
    <div class="appointment-form">

       <h3><span>+</span> Book Appointment</h3>
       <div class="form">
          <form wire:submit.prevent="store_requested_appointment()">
             <fieldset>

                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                   <div class="row">
                      <div class="form-group">
                         <input type="text" wire:model.lazy="name" name="name" placeholder="Your Name" class="form-control form-control-sm" />
                         @error('name') <span class="text-red-500 text-danger text-xs">{{ $message }}</span> @enderror
                      </div>
                   </div>
                </div>

                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 ">
                        <div class="row">
                            <div class="form-group">
                                <input type="email" placeholder="Email Address " wire:model.lazy="email" class="form-control form-control-sm" />
                                @error('email') <span class="text-red-500 text-danger text-xs">{{ $message }}</span> @enderror
                            </div>
                        </div>
                     </div>

                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                   <div class="row">
                      <div class="form-group">
                         <input type="number" wire:model.lazy="phone" placeholder="Phone Number" max="10000000000" class="form-control form-control-sm"  />
                         @error('phone') <span class="text-red-500 text-danger text-xs">{{ $message }}</span> @enderror
                      </div>
                   </div>
                </div>

                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="row">
                       <div class="form-group">
                          <input type="text" wire:model.lazy="address" name="address" placeholder="Your Address" class="form-control form-control-sm" />
                          @error('address') <span class="text-red-500 text-danger text-xs">{{ $message }}</span> @enderror
                       </div>
                    </div>
                 </div>

                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 ">
                   <div class="row">
                       <div class="form-group">
                           <input type="datetime-local" name="stime" placeholder="Set Time Of Appointment" wire:model.lazy="stime" class="form-control form-control-sm" />
                           @error('stime') <span class="text-red-500 text-danger text-xs">{{ $message }}</span> @enderror
                       </div>
                   </div>
                </div>

                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                   <div class="row">
                      <div class="form-group">
                         <select wire:model.lazy="doctor" name="doctor"  class="form-control form-control-sm">
                          @forelse (\App\Models\doctor::all() as $doctor)
                            <option value="{{ $doctor->email }}">{{ $doctor->email }}</option>
                          @empty
                           <option>No Doctor Found!</option>
                          @endforelse
                         </select>

                         @error('doctor') <span class="text-red-500 text-danger text-xs">{{ $message }}</span> @enderror
                      </div>
                   </div>
                </div>
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                   <div class="row">
                      <div class="form-group">
                         <textarea wire:model.lazy="message" rows="4" id="textarea_message" class="form-control form-control-sm" placeholder="Your Message..."></textarea>
                         @error('message') <span class="text-red-500 text-danger text-xs">{{ $message }}</span> @enderror
                       </div>
                   </div>
                </div>
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                   <div class="row">
                      <div class="form-group">
                         <div class="center"><button type="submit">Submit</button></div>
                      </div>
                      @if (session()->has('message'))
                      <script> alert(' {{ session('message') }}') </script>

                      @endif
                   </div>
                </div>
             </fieldset>
          </form>
       </div>
    </div>
 </div>
