<x-layout>

    {{-- //Messaggio di errore o successo --}}
    @if (session()->has('message'))
        <div class="alert alert-success">
            {{ session('message') }}
        </div>
    @endif


    <div class="container-fluid pt-5">
        <div class="row justify-content-center">
            <div class="pb-5" style="width: 88%">
                <div class="bg-revisione-1">
                    <h1 class="display-5 text-center text-white pb-2">
                        {{ __('ui.revisor_dashboard') }}
                    </h1>
                </div>
            </div>

            <div class="row justify-content-center">
                <div class="col-3 text-center mt-4">
                    <a href="{{ route('user.item') }}">
                        <button class="btn btn-custom-revisor" type="button">
                            {{ __('ui.revised_articles_button') }}</button>
                    </a>
                </div>
            </div>


            @if ($item_to_revise)
                <div class="row justify-content-center pt-5">
                    <div class="col-md-8">
                        <div class="row bg-revisione-1 overflow-custom">
                            <h2 class="text-center py-4">{{ __('ui.article_photos') }}</h2>
                            @if ($item_to_revise->images->count() > 0)

                                {{-- @foreach ($item_to_revise->images as $key => $image) --}}
                                {{-- <div class="col-6 col-md-4 mb-4 text-center">
                                        <img src="{{ Storage::url($image->path) }}" class="img-fluid rounded shadow"
                                            alt="immagine {{ $key + 1 }} dell'articolo {{ $item_to_revise->title }}">
                                    </div>
                                    ////////////////////////// --}}




                                @foreach ($item_to_revise->images as $key => $image)
                                    <div class="col-12 col-md-4 my-5 text-center">
                                        <div class="card d-flex h-100"
                                            style="width: auto; height:auto; overflow:hidden">
                                            <img src="{{ Storage::url($image->path) }}" class="card-img-top rounded"
                                                style="height: 50%"
                                                alt="Immagine {{ $key + 1 }} dell'articolo '{{ $item_to_revise->title }}'">
                                            <div class="card-body">
                                                <h5 class="card-title">Labels</h5>
                                                @if ($image->labels)
                                                    <p class="card-text">
                                                        @foreach ($image->labels as $label)
                                                            <span class="badge bg-primary">{{ $label }}</span>
                                                        @endforeach
                                                    </p>
                                                @else
                                                    <p class="card-text fst-italic">No labels</p>
                                                @endif
                                                <h5 class="card-title mt-3">Ratings</h5>
                                                <div class="row">
                                                    <div class="col-12">
                                                        <div class="col-12">Adult:</div>
                                                        <div class="text-center mx-auto {{ $image->adult }}">
                                                        </div>

                                                        <div class="col-12">Violence:</div>
                                                        <div class="text-center mx-auto {{ $image->violence }}">
                                                        </div>

                                                    </div>
                                                    <div class="col-12">
                                                        <div class="col-12">Spoof:</div>
                                                        <div class="text-center mx-auto {{ $image->spoof }}">
                                                        </div>

                                                        <div class="col-12">Racy:</div>
                                                        <div class="text-center mx-auto {{ $image->racy }}">
                                                        </div>

                                                        <div class="col-12">Medical:</div>
                                                        <div class="text-center mx-auto {{ $image->medical }}">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @else
                                @for ($i = 0; $i < 6; $i++)
                                    <div class="col-6 col-md-4 mb-4 text-center ">
                                        <img src="/media/background.jpg" class="img-fluid rounded shadow"
                                            alt="immagine segnaposto">
                                        <h2 class="pt-4"> {{ __('ui.photo_number', ['number' => $i + 1]) }}</h2>
                                    </div>
                                @endfor
                            @endif
                        </div>
                    </div>
                    <div class="col-md-4 ps-4 d-flex flex-column justify-content-between bg-revisione-2 ">
                        <h1>{{ $item_to_revise->title }}</h1>
                        <h3 class="fs-2"> {{ __('ui.author') }}: {{ $item_to_revise->user->name }} </h3>
                        <h4>€{{ $item_to_revise->price }}</h4>
                        <h4 class="fst-italic text-muted">{{ __('ui.' . $item_to_revise->category->name) }}
                        </h4>
                        <p class="h5">{{ $item_to_revise->description }}</p>
                        <div class="d-flex pt-4 pb-4 justify-content-around">
                            <form action="{{ route('revisor.accept', ['item' => $item_to_revise]) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button class="fw-bold text-dark py-2 px-4 btn btn-success ">
                                    {{ __('ui.accept_button') }}</button>
                            </form>
                            <form action="{{ route('revisor.reject', ['item' => $item_to_revise]) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button class="btn btn-danger py-2 px-4 fw-bold ">
                                    {{ __('ui.reject_button') }}</button>
                            </form>

                        </div>
                    </div>
                </div>
            @else
                <div class="row justify-content-center align-items-center height-custom text-center">
                    <div class="col-12">
                        <h1 class="fst-italic display-4 text-light mt-5">
                            {{ __('ui.no_articles_to_review') }}
                        </h1>
                        <a href="{{ route('homepage') }}" class="mt-5 btn btn-warning">
                            {{ __('ui.back_to_homepage') }}</a>
                    </div>
                </div>
            @endif
        </div>
</x-layout>
