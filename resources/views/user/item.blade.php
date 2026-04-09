<x-layout>
    <div class="container">
        <div class="row">
            <div class="col-12 mb-5 mt-2 bg-revisione-1">
                <h1 class="text-center"> {{ __('ui.revised_articles_by', ['name' => Auth::user()->name]) }}
                </h1>
            </div>
        </div>
        <div class="row">

            @forelse ($items as $item)
                <div class="col-12 col-md-4">
                    <x-cardRevisioned :item="$item" />
                </div>
            @empty
                <div class="col-12">
                    <h2 class="text-center"> {{ __('ui.no_revised_articles') }}</h2>
                </div>
            @endforelse
        </div>

        <div class="row ">
            <div class="col-12 d-flex justify-content-center">
                <a class="btn btn-outline-success" href="{{ route('revisor.index') }}">
                    {{ __('ui.back_to_revisor_page') }}</a>
            </div>
        </div>
    </div>



</x-layout>
