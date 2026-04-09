<x-layout>
    {{-- <div class="container">
        <div class="row">
            <div class="col-12">
                <h1 class="text-center text-white"> {{ __('ui.profile_title', ['name' => Auth::user()->name]) }}</h1>
            </div>

        </div>

        <div class="row">
            <div class="col-12 col-md-6">
                <ul>
                    <li class="text-white">{{ __('ui.name') }}: {{ Auth::user()->name }}</li>
                    <li class="text-white">{{ __('ui.email') }}: {{ Auth::user()->email }}</li>
                    <li class="text-white"> {{ __('ui.revisor_status') }}:    {{ Auth::user()->is_revisor ? __('ui.yes') : __('ui.no') }}
                    </li></li>
                    @if (!Auth::user()->is_revisor)
                      <a class="btn btn-outline-success mt-5" href="{{route('revisor.request')}}">{{ __('ui.request_revisor') }}</a>
                    @endif
                </ul>
            </div>
            <div class="col-12 col-md-6">
                <img class="img-fluid" src="https://picsum.photos/200" alt="foto-profilo">
            </div>
        </div>
    </div> --}}
    <div class="profile-body">
        <div class="background-animation"></div>

<div class="card-profile">
    <img src="/media/user-profile.jpeg" alt="Profile Image" class="profile-image">
    <h5 class="card-title-profile">{{ Auth::user()->name }}</h5>
    <h6 class="card-subtitle-profile">{{ Auth::user()->email }}</h6>
    <p class="card-text-profile"><hr>
        </p>

    <div class="social-icons">
        <a href="https://twitter.com" target="_blank"><i class="bi bi-facebook"></i></a>
        <a href="https://linkedin.com" target="_blank"><i class="bi bi-linkedin"></i></a>
        <a href="https://github.com" target="_blank"><i class="bi bi-github"></i></a>
    </div>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                {{ __('ui.revisor_status') }}:    {{ Auth::user()->is_revisor ? __('ui.yes') : __('ui.no') }}
            </div>
            <div class="col-md-6">
                @if (!Auth::user()->is_revisor)
                <button class="btn-profile">
                    <a class="text-dark fs-6"  href="{{route('revisor.request')}}">{{ __('ui.request_revisor') }}
                       
                    </a>

                </button>
                
              @endif

            </div>
        </div>
    </div>
   
</div>
        
</div>
    
</x-layout>