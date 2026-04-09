<form class="" wire:submit="saveItem">

    @csrf

    <div class="d-flex justify-content-center">
        <h1>{{ __('ui.create_article') }}</h1>
    </div>


    @if (session()->has('message'))
        <div class="alert alert-success">
            {{ session('message') }}
        </div>
    @endif

    <div class="form-group">
        <label for="title" class="form-label pt-3">{{ __('ui.title_label') }}</label>
        <input type="text" class="form-control" wire:model.live="title" id="title"
            placeholder="{{ __('ui.title_placeholder') }}">
        @error('title')
            <p class="text-danger">{{ $message }}</p>
        @enderror
    </div>

    <div class="form-group">
        <label for="description" class="form-label pt-3">{{ __('ui.description_label') }}</label>
        <textarea class="form-control" wire:model.live="description" id="description" rows="3"></textarea>
        @error('description')
            <p class="text-danger">{{ $message }}</p>
        @enderror
    </div>

    <div class="form-group">
        <label for="price" class="form-label pt-3">{{ __('ui.price_label') }}</label>
        <input type="number" class="form-control" wire:model.live="price" id="price"
            placeholder="{{ __('ui.price_placeholder') }}">
        @error('price')
            <p class="text-danger">{{ $message }}</p>
        @enderror
    </div>

    <div class="form-group">
        <label for="category" class="form-label pt-3">{{ __('ui.category_label') }}</label>
        <select class="form-control" wire:model.live="category" id="category">
            <option value="">{{ __('ui.category_placeholder') }}</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}">{{ __('ui.' . $category->name) }}</option>
            @endforeach
        </select>
        @error('category')
            <p class="text-danger">{{ $message }}</p>
        @enderror
    </div>

    <div class="form-group mt-3">
        <label for="temporary_images" class="form-label">{{ __('ui.images') }}</label>
        <input type="file" wire:model.live="temporary_images" multiple class="form-control"
            @error('temporary_images') is-invalid @enderror placeholder="Img/">
        @error('temporary_images')
            <p class="text-danger">{{ $message }}</p>
        @enderror
    </div>

    @if (!empty($images))
        <div class="row">
            <div class="height-img-container">
                <p class="pt-2">{{ __('ui.photo_preview') }}</p>
                <div class="row border border-4 border-secondary rounded shadow py-4 h-100 overflow-x-auto">
                    @foreach ($images as $key => $image)
                        <div class="col d-flex flex-column my-3 align-items-center">
                            <div class="img-preview mx-auto shadow rounded"
                                style="background-image:url({{ $image->temporaryUrl() }}); width: 150px; height: 150px; background-size: cover; background-position: center;">
                            </div>
                            <button type="button" wire:click="removeImage({{ $key }})"
                                class="btn mt-1 btn-danger">{{ __('ui.remove') }}</button>
                        </div>
                    @endforeach

                </div>
            </div>
        </div>
    @endif

    <div class="mt-5 d-flex justify-content-center">
        <button type="submit" class="btn btn-form">{{ __('ui.create_button') }}</button>
    </div>
</form>
