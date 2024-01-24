@extends('layouts.frontend.corotive.master')

@section('content')
    <div class="page-wrapper dark-layout">

        {{-- Preloader --}}
        @include('pages.frontend.landing_page._preloader')

        {{-- Main Header --}}
        @include('pages.frontend.landing_page._header')

        {{-- Home Section --}}
        @if ($home->setting->visible)
            @include('pages.frontend.landing_page._home', ['setting' => $home->setting])
        @endif


        {{-- About Section --}}
        @include('pages.frontend.landing_page._aobut-us')


        {{-- Services Section --}}
        @include('pages.frontend.landing_page._services')


        {{-- Client Section --}}
        @include('pages.frontend.landing_page._client')

        {{-- Article Section --}}
        @include('pages.frontend.landing_page._article')

        {{-- Call To Action Section --}}
        @include('pages.frontend.landing_page._cta')

        {{-- Main Footer --}}
        <footer class="main-footer style-three">
            <div class="bg bg-pattern-15"></div>
            @include('pages.frontend.landing_page._contact-us')

            {{-- Footer Bottom --}}
            <div class="footer-bottom">
                <div class="auto-container">
                    <div class="inner-container">
                        <div class="copyright-text">© Copyright 2024 by <a href="#">Silhouette-X</a></div>
                    </div>
                </div>
            </div>
        </footer>
        {{-- End Main Footer --}}
    </div>

    {{-- Scroll To Top --}}
    <a href="https://wa.me/+6281388993637" class="whatsapp" target="_blank">
        <i class="fa-brands fa-whatsapp"></i>
    </a>
    <div class="scroll-to-top scroll-to-target" data-target="html"><span class="fa fa-angle-up"></span></div>
    <div class="modal fade" id="modalClient" tabindex="-1" aria-labelledby="modalClientLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content bg-dark">
                <div class="modal-header">
                    <h5 class="modal-title text-white" id="modalClientLabel"></h5>
                    <button type="button" class="text-white btn btn-sm" data-bs-dismiss="modal"
                        aria-label="Close">X</button>
                </div>
                <div class="modal-body" id="modalClientBody">
                </div>
            </div>
        </div>
    </div>
@endsection
