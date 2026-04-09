<x-layout>
    @if (session()->has('message'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif


<div class="container">
    <div class="row mt-5">
        <div class="col-12">
                <h1 class="text-center text-white">{{ __('ui.request_revisor') }}</h1>
        </div>
    </div>
</div>
   

    <div class="container form-container form-style  align-items-center mt-4 ">
        <div class="row justify-content-center align-items-center">
            <div class="col-12">
                @livewire('become-revisor-form')
            </div>
        </div>
    </div>
</x-layout>
