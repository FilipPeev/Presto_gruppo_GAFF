<div class="container-card">
    <a href="{{ route('item.show', ['id' => $item->id]) }}" class="card mb-5 w-100">
        <p class="item-title">{{ $item->title }}</p>
        <img src="{{$item->images->isNotEmpty() ? $item->images->first()->getUrl(300,300) : '/media/background.jpg'}}" alt="Immagine dell'articolo {{$item->title}}" class="img">
        <div class="textBox">
            <span class="fs-6">{{ $item->description }}</span>
            <p class="text category">{{ __('ui.' . $item->category->name) }}</p>
            <button class="btn btn-success">{{ $item->price }}</button>

            <p>{{ __('ui.created_by') }} {{ $item->user->name }}</p>

            @if ($item->is_accepted === null)
                    <button class="btn btn-warning" type="button">  {{ __('ui.item_in_review') }}</button>
            @else
                <x-btnRevert :item="$item">
                    {{ __('ui.send_to_review') }}
                </x-btnRevert>
            @endif

        </div>
    </a>

    <div class="description-below text-center">
        <a href="{{ route('item.show', ['id' => $item->id]) }}" class="text-light">
            <h4 class="">{{ $item->title }}</h2>
                <p>{{ $item->description }}</p>
        </a>
    </div>

</div>

@if ($item->is_accepted === null)
<a class="anchor-custom" href="{{route('revisor.index')}}">
    <p class="p-custom fw-bold text-center mb-5">{{ __('ui.review') }}</p>
</a>
@elseif($item->is_accepted)
    <p class="text-success fw-bold text-center mb-5">{{ __('ui.accepted') }}</p>
@else
    <p class="text-danger fw-bold text-center mb-5">{{ __('ui.rejected') }}</p>
@endif
