<form wire:submit.prevent="submit">
    @if (session()->has('message'))
        <div class="alert alert-success">
            {{ session('message') }}
        </div>
    @endif

    <div class="mb-3">
        <label for="name" class="form-label">{{ __('ui.name_label') }}</label>
        <input type="text" id="name" wire:model.live="name" class="form-control">
        @error('name')
            <span class="error">{{ $message }}</span>
        @enderror
    </div>

    <div class="mb-3">
        <label for="email" class="form-label">{{ __('ui.email_label') }}:</label>
        <input type="email" id="email" wire:model.live="email" class="form-control">
        @error('email')
            <span class="error">{{ $message }}</span>
        @enderror
    </div>

    <div class="mb-3">
        <label for="motivation" class="form-label">{{ __('ui.motivation_label') }}</label>
        <textarea id="motivation" wire:model.live="motivation" class="form-control"></textarea>
        @error('motivation')
            <span class="error text-danger">{{ $message }}</span>
        @enderror
    </div>


    <button class="btn-form-2" type="submit">{{ __('ui.submit_button') }}</button>
</form>
