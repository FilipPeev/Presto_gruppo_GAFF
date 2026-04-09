<nav class="navbar navbar-expand-lg bg-custom-navbar">
    <div class="container-fluid">

        <a class="navbar-brand d-lg-none" href="#">
            <img src="{{ asset('media/logo-removebg-preview.png') }}" alt="Logo" width="50px" height="50px">
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
            aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon "></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">

            <ul class="navbar-nav me-auto mb-2 mb-lg-0 mx-auto ">
                <li class="nav-item mt-2">
                    <a class="nav-link" aria-current="page" href="{{ route('homepage') }}">{{ __('ui.home') }}</a>
                </li>
                <li class="nav-item mt-2">
                    <a class="nav-link " href="{{route('service')}}">{{ __('ui.services') }}</a>
                </li>

                @auth
                    @if (Auth::user()->is_revisor)
                        <li class="nav-item mt-2">
                            <a class="nav-link position-relative" href="{{ route('revisor.index') }}">{{ __('ui.revisor') }}
                                <span
                                    class="badge bg-danger rounded-pill position-absolute top-0 start-100 translate-middle">
                                    {{ \App\Models\Item::ToBeRevisionedCount() }}
                                </span>
                            </a>
                        </li>
                    @endif
                @endauth

                @auth
                    @if (!Auth::user()->is_revisor)
                        <li class="nav-item mt-2">
                            <a class="nav-link" href="{{ route('revisor.request') }}">{{ __('ui.become_revisor') }}</a>
                        </li>
                    @endif
                @endauth

                <li class="nav-item mt-2">
                    <a class="nav-link" href="{{route('about-us')}}">{{ __('ui.about_us') }}</a>
                </li>

                <a class="navbar-brand d-none d-lg-block mx-auto" href="{{ route('homepage') }}">
                    <img src="{{ asset('media/logo-removebg-preview.png') }}" alt="Logo" width="50px"
                        height="50px">
                </a>

                <li class="nav-item mt-2">
                    <a class="nav-link" href="{{ route('item.index') }}">{{ __('ui.all_items') }}</a>
                </li>

                @guest
                    <li class="nav-item dropdown mt-3">
                        <a class="nav-link-drop dropdown-toggle" href="#" id="authDropdown" role="button"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            {{ __('ui.authentication') }}<i class="bi bi-arrow-down-short"></i>
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="authDropdown">
                            <li><a class="dropdown-item" href="{{ route('login') }}">{{ __('ui.login') }}</a></li>
                            <li><a class="dropdown-item" href="{{ route('register') }}">{{ __('ui.register') }}</a></li>
                        </ul>
                    </li>
                @endguest

                @auth
                    <li class="nav-item mt-2">
                        <a class="nav-link" href="{{ route('item.create') }}">{{ __('ui.insert_item') }}</a>
                    </li>

                    <li class="nav-item dropdown mt-2">
                        <a class="nav-link dropdown-toggle" href="#" id="authDropdown" role="button"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            {{ __('ui.hello') }}, {{ Auth::user()->name }}
                        </a>

                        <ul class="dropdown-menu justify-content-center" aria-labelledby="authDropdown">
                            <div class="justify-content-center d-flex btn-auth">
                                <li>
                                    <a class="nav-link" href="{{ route('user.profile') }}">{{ __('ui.profile') }}</a>
                                </li>
                                <li class="nav-link-logout">
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button class="nav-link-2">{{ __('ui.logout') }}</button>
                                    </form>
                                </li>
                            </div>
                        </ul>
                    </li>
                @endauth
            </ul>
        </div>

        <form class="d-flex" action="{{ route('item.search') }}" method="GET" role="search">
            @csrf
            <div class="box">
                <input class="me-3 input" type="search" placeholder="{{ __('ui.search') }}" aria-label="Search" name="query"
                    onmouseout="if(!this.value) { this.blur(); }">
                <i class="bi bi-search-heart fs-4"></i>
            </div>
        </form>

        <li class="nav-item dropdown d-flex justify-content-center">
            <a class="nav-link dropdown-toggle" href="#" id="languageDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="bi bi-translate fs-4"></i>
            </a>
            <ul class="dropdown-menu dropdown-menu-end mt-4 margin-language" aria-labelledby="languageDropdown">
            <li class="text-white"><x-_locale lang="it" />Italiano</li>
            <li class="text-white" ><x-_locale lang="en" />English</li>
            <li  class="text-white" ><x-_locale lang="zh" />汉语</li>
            </ul>
        </li>
    </div>
</nav>
