<x-layout title="Presto e-commerce">

    @if (session('message'))
        <div class="alert alert-success">
            {{ session('message') }}
        </div>
    @endif


    <header class="header-section mx-auto mt-0">


        <div class="container">
            <div class="row">
                <div class="col-md-6">

                </div>
                <div class="col-md-6  d-flex flex-column justify-content-center ">
                    <h1 class="h1-header text-center me-5 "> {!! __('ui.welcome_message') !!}</h1>
                    <div class="d-flex justify-content-center me-5">
                        <a href="{{ route('item.create') }}" class="btn-home">"{{ __('ui.insert_item') }}"</a>
                    </div>
                </div>
            </div>
    </header>
    <section class="container-boxettini">
        <div class="container ">
            <div class="row justify-content-center">
                <div class="col-md-3 col-6  text-center container-icons">
                    <div class="mt-4">
                        <i class="bi bi-shield-lock-fill fs-1"></i>
                        <h3 class="">{{ __('ui.secure_payments') }}</h3>
                    </div>
                </div>

                <div class="col-md-3 col-6   text-center container-icons ">
                    <div class="mt-4">
                        <i class="bi bi-piggy-bank-fill fs-1"></i>
                        <h3>{{ __('ui.periodic_discounts') }}</h3>
                    </div>
                </div>

                <div class="col-md-3 col-6 text-center  container-icons ">
                    <div class="mt-4">
                        <i class="bi bi-airplane-fill fs-1"></i>
                        <h3>{{ __('ui.fast_shipping') }}</h3>
                    </div>
                </div>

                <div class="col-md-3 col-6 text-center  container-icons ">
                    <div class="mt-4">
                        <i class="bi bi-award-fill fs-1"></i>
                        <h3>{{ __('ui.best_in_field') }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section>
        <div class="container">
            <div class="row">
                <div class="col-12 col-md-12">
                    <blockquote class="text-center ">
                        <p class="text-center paragraph-cite">
                            <span class="span-cite" data-duration="5.0" data-delay=".13" data-blur="6">“
                                {!! __('ui.quote_simplicity.part1') !!}</span>
                            <span class="span-cite" data-duration="5.5" data-delay=".43"
                                data-blur="3">{!! __('ui.quote_simplicity.part2') !!}</span>
                            <span class="span-cite" data-duration="4.8" data-delay=".42"
                                data-blur="5">{!! __('ui.quote_simplicity.part3') !!}</span>
                            <span class="span-cite" data-duration="4.2" data-delay=".25"
                                data-blur="9">{!! __('ui.quote_simplicity.part4') !!}</span>

                            <span class="span-cite" data-duration="4.2" data-delay=".29"
                                data-blur="3">{!! __('ui.quote_simplicity.part5') !!}</span>

                            <span class="span-cite" data-duration="4.7" data-delay=".19"
                                data-blur="9">{!! __('ui.quote_simplicity.part6') !!}</span>

                            <span class="span-cite" data-duration="4.3" data-delay=".18"
                                data-blur="4">{!! __('ui.quote_simplicity.part7') !!}</span>
                        </p>
                        <cite>Leonardo Da Vinci</cite>
                    </blockquote>

                </div>
            </div>
        </div>

    </section>




    <div class="container">
        <div class="row mt-5">
            <h2 class="mt-3 mb-4 text-center h2-first-section my-text">{{ __('ui.best_selling') }}</h2>
            @foreach ($items as $item)
                <div class="col-12 col-md-4 ">

                    <x-cardItem :item="$item" />

                </div>
            @endforeach
        </div>
    </div>

    <section>
        <h2 class="text-center h2-category my-text">{{ __('ui.categories') }}</h2>
        <div class="container mt-5">
            <div class="row">
                @foreach ($categories as $category)
                    <div class="col-md-3 col-6">
                        <div class="svgblob animate-on-scroll">
                            <h2 class="h2-blob">{{ __('ui.' . $category->name) }}</h2>
                            <svg viewBox="0 0 500 500" preserveAspectRatio="none">
                                <defs>
                                    <mask id="blobmask-3">
                                        <rect x="0" y="0" width="300" height="300" fill="white" />
                                        <path
                                            d="M42.4,-69.5C54.5,-66.4,63.6,-54.2,59.1,-41.1C54.6,-28,36.6,-14,38.4,1C40.2,16.1,61.9,32.2,67,46.3C72,60.4,60.5,72.6,46.6,69.5C32.6,66.4,16.3,48,3.4,42.1C-9.5,36.1,-19,42.7,-32.2,45.4C-45.4,48.1,-62.4,47,-67.3,38.8C-72.2,30.6,-64.9,15.3,-61,2.3C-57.1,-10.8,-56.5,-21.5,-54.9,-35.4C-53.3,-49.3,-50.7,-66.3,-41.4,-70.9C-32,-75.5,-16,-67.9,-0.4,-67.1C15.1,-66.3,30.3,-72.5,42.4,-69.5Z">
                                            <animate attributeName="d" dur="10s" repeatCount="indefinite"
                                                values="M42.4,-69.5C54.5,-66.4,63.6,-54.2,59.1,-41.1C54.6,-28,36.6,-14,38.4,1C40.2,16.1,61.9,32.2,67,46.3C72,60.4,60.5,72.6,46.6,69.5C32.6,66.4,16.3,48,3.4,42.1C-9.5,36.1,-19,42.7,-32.2,45.4C-45.4,48.1,-62.4,47,-67.3,38.8C-72.2,30.6,-64.9,15.3,-61,2.3C-57.1,-10.8,-56.5,-21.5,-54.9,-35.4C-53.3,-49.3,-50.7,-66.3,-41.4,-70.9C-32,-75.5,-16,-67.9,-0.4,-67.1C15.1,-66.3,30.3,-72.5,42.4,-69.5Z;M33.1,-67.4C35.6,-55.9,25.3,-32.3,24,-19C22.8,-5.8,30.6,-2.9,37.2,3.8C43.8,10.5,49.3,21.1,47.1,28.4C44.9,35.7,35.2,39.9,26.1,47.4C16.9,54.9,8.5,65.8,1.5,63.2C-5.5,60.6,-11,44.6,-22.2,38.3C-33.4,31.9,-50.3,35.4,-51,30.6C-51.7,25.8,-36.2,12.9,-27.7,4.9C-19.1,-3.1,-17.5,-6.1,-16.8,-10.8C-16,-15.5,-16.1,-21.8,-13.5,-33.2C-10.8,-44.6,-5.4,-61.2,5,-69.8C15.3,-78.3,30.6,-78.9,33.1,-67.4Z;M42.4,-69.5C54.5,-66.4,63.6,-54.2,59.1,-41.1C54.6,-28,36.6,-14,38.4,1C40.2,16.1,61.9,32.2,67,46.3C72,60.4,60.5,72.6,46.6,69.5C32.6,66.4,16.3,48,3.4,42.1C-9.5,36.1,-19,42.7,-32.2,45.4C-45.4,48.1,-62.4,47,-67.3,38.8C-72.2,30.6,-64.9,15.3,-61,2.3C-57.1,-10.8,-56.5,-21.5,-54.9,-35.4C-53.3,-49.3,-50.7,-66.3,-41.4,-70.9C-32,-75.5,-16,-67.9,-0.4,-67.1C15.1,-66.3,30.3,-72.5,42.4,-69.5Z" />
                                        </path>
                                    </mask>
                                </defs>
                                <rect x="0" y="0" width="600" height="600" fill="#ffdd00"
                                    mask="url(#blobmask-3)" />
                            </svg>
                            <img src="{{ $category->img }}" alt="{{ $category->name }}">




                        </div>

                    </div>
                @endforeach



            </div>


            
        </div>





    </section>


    <div class="container-laterale">
        <div class="card-laterale">
            <div class="form-laterale ">
                <div class="left-side-laterale">
                    <span class="triangle-laterale "></span>
                    <div class="flattext-laterale">
                        <h2>{{ __('ui.discount_title') }}</h2>
                    </div>
                </div>
                <div class="right-side-laterale ms-5 mt-3">
                    <div class="upper-content-laterale">
                        <div class="flat ">

                            <h3>{{ __('ui.discount_message') }}</h3>
                            <h4>{{ __('ui.free_delivery') }}</h4>
                        </div>

                    </div>
                    <div class="middle-content ">
                        <div class="coupon ">
                            <h4>{{ __('ui.coupon_code_label') }} </h4>
                            <h3 class="bg-dark text-center">{{ __('ui.coupon_code') }}</h3>
                            <p>{{ __('ui.applicable_message') }}</p>
                        </div>
                        
                        @guest
                        <a href="{{ route('login') }}">
                            <button class="btn-modal">
                                {{ __('ui.login_button') }}

                            </button>

                        </a>
                        @endguest

                    </div>


                </div>
            </div>
        </div>
    </div>
    <section>
        <div class="container container-dynamic-quadrati">

            <div class="row ">

                <div class=" col-md-3 col-6 ">
                    <div class="counter-box ">
                        <i class="bi bi-fingerprint"></i>

                        <h3>{{ __('ui.counter_satisfied_clients') }}</h3>
                        <span class="counter">2147</span>
                    </div>
                </div>
                <div class=" col-md-3 col-6 ">
                    <div class="counter-box">
                        <i class="bi bi-person-arms-up"></i>

                        <h3>{{ __('ui.counter_registered_members') }}</h3>
                        <span class="counter">3275</span>
                    </div>
                </div>
                <div class=" col-md-3 col-6 ">
                    <div class="counter-box ">
                        <i class="bi bi-bag-check-fill"></i>

                        <h3>{{ __('ui.counter_available_products') }}</h3>
                        <span class="counter">289</span>
                    </div>
                </div>
                <div class=" col-md-3 col-6 ">
                    <div class="counter-box">
                        <i class="bi bi-database-fill-up"></i>

                        <h3> {!! __('ui.counter_format', [
                            'first' => __('ui.counter_wallets'),
                            'second' => __('ui.counter_saved'),
                        ]) !!}</h3>
                        <span class="counter">1563</span>
                    </div>
                </div>
            </div>
        </div>
    </section>




</x-layout>
