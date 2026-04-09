<footer class="padding-responsive">

    <div class="container mt-5 bg-transparent my-footer">
        <div class="row ">
            <div class="col-12 col-md-4 d-flex flex-column flex-md-row mt-3 align-items-center justify-content-center p-0">
                <img src="{{ asset('media/logo-removebg-preview.png') }}" width="80px" height="80px" alt="">
                <div class="d-flex  flex-md-row ms-2">
                    <a class="link-footer me-2" href="">
                        <span class="fs-5">{{ __('ui.blog') }}</span>
                    </a>
                    <a class="link-footer ms-md-2 me-2" href="">
                        <span class="fs-5">{{ __('ui.contact') }}</span>
                    </a>
                    <a class="link-footer ms-md-2 me-2" href="">
                        <span class="fs-5">{{ __('ui.info') }}</span>
                    </a>
                    
                </div>
            </div>
            <div class=" col-12 col-md-4   ">
                <h6 class=" mt-5 p-0 text-center font-monospace paragraph-footer">{{ __('ui.site_created_by') }}</h6>
            </div>
            <div class=" col-12 col-md-4 ps-2 mt-3  align-items-center d-flex flex-column justify-content-center p-0">

                <div class="mt-4">
                    <a href="" target="_blank">
                        <i class="bi bi-facebook icon-footer-change  me-2"></i>
                    </a>
                    <a href=""> <i class="bi bi-instagram icon-footer-change  me-2"></i></a>
                    <a href=""> <i class="bi bi-twitter icon-footer-change me-2"></i></a>
                    <a href=""> <i class="bi bi-whatsapp icon-footer-change me-2 "></i></a>
                    <a href=""> <i class="bi bi-linkedin icon-footer-change me-2"></i></a>
                </div>
                <a class="link-footer ms-md-2" href="{{ route('revisor.request') }}">
                    <span class="fs-5">{{ __('ui.become_reviewer') }}</span>
                </a>
            </div>
        </div>

        <div class="mx-auto copy-custom ">
            <p class=" text-center mb-0 font-monospace mt-5 paragraph-footer"> &copy;2024 GAFF</p>
        </div>
    </div>
</footer>
