<div class="container-card">
    <a href="{{ route('item.show', ['id' => $item->id]) }}" class="card mb-5 w-100">
        <p class="item-title">{{ $item->title }}</p>
        <img src="{{ $item->images->isNotEmpty() ? $item->images->first()->getUrl(300,300) : '/media/background.jpg' }}"
            alt="Immagine dell'articolo {{ $item->title }}" class="img">
        <div class="textBox">

            <span class="text-truncate" style="max-width: 22.5rem">{{ $item->description }}</span>
            <p class="text category">{{ __('ui.' . $item->category->name) }}</p>

            <button class="btn btn-success">{{ $item->price }}</button>
            <p>{{ __('ui.created_by') }} {{ $item->user->name }}</p>

        </div>
    </a>
    <div class="description-below text-center">
        <a href="{{ route('item.show', ['id' => $item->id]) }}" class="text-light">
            <h4 class="">{{ $item->title }}</h2>
                <p>{{ $item->description }}</p>
        </a>
        <button class="btn btn-success">{{ $item->price }}</button>
    </div>

</div>
