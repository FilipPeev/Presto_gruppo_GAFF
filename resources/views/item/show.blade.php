<x-layout title=" Annuncio : {{ $item->title }}">
    {{-- <div class="container mt-5 mb-5">
        <div class="card-product">
            <div class="row g-0">
                <!-- Colonna per l'immagine principale e le miniature -->
                <div class="col-md-6 border-end">
                    <div class="d-flex flex-column justify-content-center">
                        <!-- Immagine principale -->
                        <div class="main_image">
                            @if ($item->images->count() > 0)
                                <img src="{{ Storage::url($item->images->first()->path) }}" id="main_product_image" width="350">
                            @else
                                <img src="/media/background.jpg" alt="Nessuna foto inserita dall'utente" id="main_product_image" width="350">
                            @endif
                        </div>
                        <!-- Miniature per cambiare immagine -->
                        @if ($item->images->count() > 1)
                            <div class="thumbnail_images">
                                <ul id="thumbnail" class="list-unstyled d-flex justify-content-start p-0">
                                    @foreach ($item->images as $image)
                                        <li><img onclick="changeImage(this)" src="{{ Storage::url($image->path) }}" width="70" class="me-2"></li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    </div>
                </div> --}}

    {{-- <!-- Colonna per dettagli prodotto -->
                <div class="col-md-6 ">
                    <div class="p-3 right-side">
                        <!-- Titolo e icona cuore -->
                        <div class="d-flex justify-content-between align-items-center">
                            <h3>{{ $item->title }}</h3>
                            <span class="heart"><i class="bi bi-balloon-heart"></i></span>
                        </div>
    
                        <!-- Descrizione del prodotto -->
                        <div class="mt-2 pr-3 content">
                            <p>{{ $item->description }}</p>
                        </div>
    
                        <!-- Prezzo -->
                        <h3>{{ $item->price }} &euro;</h3>
    
                        <!-- Voti e recensioni -->
                        <div class="ratings d-flex flex-row align-items-center">
                            <div class="d-flex flex-row">
                               <i class="bi bi-star-fill text-warning"></i>
                               <i class="bi bi-star-fill text-warning"></i>
                               <i class="bi bi-star-fill text-warning"></i>
                               <i class="bi bi-star-fill text-warning"></i>
                               <i class="bi bi-star-fill text-warning"></i>
                            </div>
                            <span>441 Recensioni</span>
                        </div>
    
                        <!-- Pulsanti -->
                        <div class="buttons d-flex flex-row mt-5 gap-3">
                            <button class="btn">Acquista ora</button>
                        </div>
                    </div>
                </div> --}}
    {{--              
            </div>
        </div>
    </div> --}}
    <div class="container mt-5">
        <div class="row d-flex justify-content-center">
            <div class="col-md-12">
                <div class="card-product1-new">
                    <div class="row g-0">
                        <div class="col-md-10">
                            <div class="content1-product1 mt-5">
                                <div class="title-product1">
                                    <h1>{{ $item->title }}</h1>
                                    <div class="content2-product1"> <span>{{ $item->description }}</span> </div>



                                </div>
                                <div class=" space-tag ">
                                    <button class="btn-home me-4"> {{ $item->category->name }} </button>
                                    <button class="btn-home "> {{ $item->price }} &euro; </button>

                                </div>







                                <div class="image-product1 ">
                                    <div class="main_image ">
                                        @if ($item->images->count() > 0)
                                            <div id="carouselExample" class="carousel slide " data-bs-ride="carousel"
                                                data-bs-interval="5000">
                                                <div class="carousel-inner">
                                                    @foreach ($item->images as $image)
                                                        <div
                                                            class="carousel-item @if ($loop->first) active @endif">
                                                            <img src="{{ Storage::url($image->path) }}"
                                                                id="main_product_image" width="350">
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        @else
                                            <img src="/media/background.jpg" alt="Nessuna foto inserita dall'utente"
                                                id="main_product_image" width="350">
                                        @endif
                                    </div>
                                </div>
                                <span class="rounded-1-product1"></span>
                                <span class="rounded-2-product1"></span>
                                <span class="warranty-product1">
                                    <div class="d-flex flex-row">
                                        <i class="my-text bi bi-star-fill text-warning"></i>
                                        <i class="my-text bi bi-star-fill text-warning"></i>
                                        <i class=" my-text bi bi-star-fill text-warning"></i>
                                        <i class=" my-text bi bi-star-fill text-warning"></i>
                                        <i class=" my-text bi bi-star-fill text-warning"></i>

                                    </div>
                                </span>
                                <div class="bubbles-product1">
                                    <span> </span>
                                    <span> </span>
                                    <span class="heart"><i
                                            class=" modify-icon text-success bi bi-balloon-heart"></i></span>
                                    <span></span>
                                    <span></span>
                                    <span class="arrow-back"> <a class="text-black" href="{{ route('item.index') }}"><i
                                                class=" modify-icon  bi bi-arrow-90deg-left"></i> </a> </span>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>



</x-layout>
