<form action="{{ route('revisor.revision',compact('item') ) }}" method="POST">
    @csrf
    @method('PATCH')
    <button type="submit" class="btn btn-danger">{{ __('ui.return_to_review') }}</button>
</form>
