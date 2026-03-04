<div class="container" style="padding-left: 0px;">
    <form wire:submit.prevent="submitForm">
        <div class="mb-3">
            <label for="fname" class="form-label">First Name</label>
            <input type="text" wire:model.defer="fname" id="fname"
                class="form-control @error('fname') form-control-error @enderror" placeholder="First Name">
            @error('fname') <span class="text-danger">{{ $message }}</span> @enderror
        </div>
        <div class="mb-3">
            <label for="lname" class="form-label">Last Name</label>
            <input type="text" wire:model.defer="lname" id="lname"
                class="form-control @error('lname') form-control-error @enderror" placeholder="Last Name">
            @error('lname') <span class="text-danger">{{ $message }}</span> @enderror
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" wire:model.defer="email" id="email"
                class="form-control @error('email') form-control-error @enderror" placeholder="Email">
            @error('email') <span class="text-danger">{{ $message }}</span> @enderror
        </div>
        <div class="mb-3">
            <label for="number" class="form-label">Phone Number</label>
            <input type="text" wire:model.defer="number" id="number"
                class="form-control @error('number') form-control-error @enderror" placeholder="Phone Number">
            @error('number') <span class="text-danger">{{ $message }}</span> @enderror
        </div>
        <div class="mb-3">
            <label for="subject" class="form-label">Subject</label>
            <input type="text" wire:model.defer="subject" id="subject"
                class="form-control @error('subject') form-control-error @enderror" placeholder="Subject">
            @error('subject') <span class="text-danger">{{ $message }}</span> @enderror
        </div>
        <div class="mb-4">
            <label for="message" class="form-label">Message</label>
            <textarea wire:model.defer="message" id="message"
                class="form-control @error('message') form-control-error @enderror"
                placeholder="Your Message"></textarea>
            @error('message') <span class="text-danger">{{ $message }}</span> @enderror
        </div>
        <div class="mb-3">
            <div class="d-flex align-items-start mb-2">
                <input type="radio" wire:model.defer="sms_consent" name="sms_consent" id="sms_yes" value="yes"
                    class="form-check-input me-2 text-black radio-consent">
                <p class="mb-0 text-wrap">
                    By checking this box, I agree to receive SMS messages from Nashville Airports Limo using the phone
                    number provided above. The SMS frequency may vary. Data rates may apply. Text HELP to {{
                    config('site.contact_number') }} for assistance. Reply STOP to opt out of receiving SMS messages.
                </p>
            </div>
        </div>
        <div style="display: none;">
            <input wire:model.defer="honey_pot" type="text" id="honey_pot" autocomplete="off">
        </div>
        <div class="col-md-12" style="text-align: left !important; display: flex; margin-bottom: 30px;">
            <button type="submit" class="btn btn-bin btn-yellow px-5 rounded-pill" wire:loading.attr="disabled">
                <span wire:loading.remove>Submit</span>
                <span wire:loading>
                    <i class="fas fa-spinner fa-spin"></i> Submitting
                </span>
            </button>
        </div>

        @if ($successMessage)
        <div class="alert alert-success mt-3">{{ $successMessage }}</div>
        @endif

        @if ($errorMessage)
        <div class="alert alert-danger mt-3">{{ $errorMessage }}</div>
        @endif

        @if ($botDetection)
        <div class="alert alert-danger mt-3">{{ $botDetection }}</div>
        @endif
    </form>
</div>