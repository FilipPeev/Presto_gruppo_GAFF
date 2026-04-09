<x-layout>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12">
                <h1 class="bg-revisione-1 text-center mb-5">Risultati per la ricerca <span
                        class="fst-italic">{{ $query }}</span></h1>
            </div>
        </div>

        <div class="row justify-content-center align-items-center">
            @forelse($items as $item)
                <div class="col-12 col-md-4 mt-3">
                    <x-cardItem :item="$item" />
                </div>
            @empty
                <div class="col-12">
                    <h2 class="text-white text-center">Nessun risultato trovato</h2>
                </div>
            @endforelse

        </div>
    </div>

    <div class="d-flex justify-content-center">
        <div>
            {{ $items->links() }}
        </div>
    </div>

</x-layout>
