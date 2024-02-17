@php
    $contact->cta_visible = false;
@endphp
@extends('layouts.frontend.corotive.master')

@section('stylesheet')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@200;300;400;700;900&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;300;700;900&display=swap" rel="stylesheet">
@endsection

@section('content')
    <div class="page-wrapper dark-layout">

        @if (setting_get(set_front('app.preloader')))
            {{-- Preloader --}}
            {{-- @include('pages.frontend.landing_page._preloader') --}}
        @endif

        {{-- Main Header --}}
        @include('pages.frontend.landing_page._header')

        {{-- Home Section --}}
        @if ($home->setting->visible)
            @include('pages.frontend.landing_page._home', ['setting' => $home->setting])
        @endif

        {{-- About Section --}}
        @if ($about->setting->visible)
            @include('pages.frontend.landing_page._aobut-us', ['setting' => $about->setting])
        @endif

        {{-- Services Section --}}
        @if ($service->setting->visible)
            @include('pages.frontend.landing_page._services', [
                'setting' => $service->setting,
                'services' => $service->datas,
            ])
        @endif

        {{-- Client Section --}}
        @if ($client->setting->visible)
            @include('pages.frontend.landing_page._client', [
                'setting' => $client->setting,
                'clients' => $client->datas,
            ])
        @endif

        {{-- Banner --}}
        <img src="{{asset('upload/landing_page/5. poster.webp')}}" alt="Banner" class="w-100  wow fadeInUp">

        {{-- Galery/Project --}}
        @include('pages.frontend.landing_page._project')

        {{-- Article Section --}}
        @if ($article->setting->visible)
            @include('pages.frontend.landing_page._article', [
                'setting' => $article->setting,
                'articles' => $article->datas,
            ])
        @endif

        {{-- Call To Action Section --}}
        @if ($contact->cta_visible)
            @include('pages.frontend.landing_page._cta', ['setting' => $contact])
        @endif

        {{-- Main Footer --}}
        <footer class="main-footer style-three" {!! $contact->cta_visible ? '' : 'id="contact-us"' !!}>
            <div class="bg bg-pattern-15"></div>
            @if ($contact->footer_visible)
                @include('pages.frontend.landing_page._contact-us', ['setting' => $contact])
            @endif

            {{-- Footer Bottom --}}
            <div class="footer-bottom">
                <div class="auto-container">
                    <div class="inner-container">
                        <div class="copyright-text">
                            {!! setting_get(set_admin('app.copyright')) !!}
                        </div>
                    </div>
                </div>
            </div>
        </footer>
        {{-- End Main Footer --}}
    </div>

    {{-- Scroll To Top --}}
    <a href="https://wa.me/+{{ setting_get(set_front('app.no_whatsapp')) }}" class="whatsapp" target="_blank">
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

@section('javascript')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/typeit/5.0.2/typeit.min.js" integrity="sha512-izh01C0sD66AuIVp4kRaEsvCSEC5bgs3n8Bm8Db/GhqJWei47La76LGf8Lbm8UHdIOsn+I7SxbeVLKb1k2ExMA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script>
        $(document).ready(function(){
            (new TypeIt('#hero-title', {
                speed: 75,
                waitUntilVisible: true,
                // loop: true,
                afterComplete: () => {
                    console.log('tes');
                },
            }));

            {
                const autoHeight = [
                    '.column .foot',
                ];
                for (element of autoHeight) {
                    let height = 0;
                    $(element).each((i, e) => {
                        height = height < e.offsetHeight ? e.offsetHeight : height;
                    })
                    $(element).height(height);
                }
            }
        });
    </script>
@endsection