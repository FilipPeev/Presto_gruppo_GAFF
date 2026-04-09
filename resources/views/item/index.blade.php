<x-layout title="{{ __('ui.all_ads_title') }}">
    <div class="container">
        <h1 class="text-center text-white my-5 bg-category-custom">{{ __('ui.all_ads_title') }}</h1>

        <div class="row mt-5">

            <div class="d-block d-md-none"> <button class="btn btn-success w-100 mb-4" type="button"
                    data-bs-toggle="offcanvas" data-bs-target="#offcanvasTop"
                    aria-controls="offcanvasTop">{{ __('ui.categories') }}</button>

                <div class="offcanvas offcanvas-top" tabindex="-1" id="offcanvasTop"
                    aria-labelledby="offcanvasTopLabel">
                    <div class="offcanvas-header">
                        <h5 class="offcanvas-title" id="offcanvasTopLabel">{{ __('ui.category_search_heading') }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"
                            aria-label="Close"></button>
                    </div>
                    <div class="offcanvas-body">
                        @foreach ($categories as $category)
                            <a href="{{ route('item.category', compact('category')) }}"
                                class="btn btn-success mb-2">{{ __('ui.' . $category->name) }}</a>
                        @endforeach

                    </div>
                </div>
            </div>

            {{-- per schermo grande --}}

            <div class="col-12 col-md-9 bg-category-custom1 d-none d-md-block">
                <div class="row">
                    @forelse ($items as $item)
                        <div class="col-md-4 mb-4">
                            <x-cardItem :item="$item" />
                        </div>
                    @empty
                        <div class="col-12">
                            <p class="text-center">{{ __('ui.no_ads_found') }}</p>
                        </div>
                    @endforelse
                </div>
            </div>

            {{-- per telefono --}}

            <div class="col-12 col-md-9 d-md-none d-block">
                <div class="row">
                    @forelse ($items as $item)
                        <div class="col-md-4 mb-4">
                            <x-cardItem :item="$item" />
                        </div>
                    @empty
                        <div class="col-12">
                            <p class="text-center">{{ __('ui.no_ads_found') }}</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <div class="col-12 col-md-3 d-none d-md-block bg-button-category ms-3">
                <div class="btn-group-vertical w-100 ">
                    <a href="{{ route('item.index') }}"
                        class="btn btn-category-custom mb-2 d-flex justify-content-center align-items-center {{ Route::is('item.index') ? 'active-custom' : '' }}">
                        {{ __('ui.all_categories_button') }}
                    </a>

                    @foreach ($categories as $category)
                        <a href="{{ route('item.category', compact('category')) }}"
                            class="btn btn-category-custom mb-2">{{ __('ui.' . $category->name) }}</a>
                    @endforeach
                </div>
            </div>






        </div>

        <div class="d-flex justify-content-center mt-4 ">
            {{ $items->links('pagination::bootstrap-5') }}
        </div>

    </div>




</x-layout>
