@extends('layouts.frontend.corotive.master')

@section('content')
    <div class="page-wrapper dark-layout">

        @if (setting_get(set_front('app.preloader')))
            {{-- Preloader --}}
            @include('pages.frontend.landing_page._preloader')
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
                            {!! str_parse(setting_get(set_admin('app.copyright')), [
                                ['search' => '__version__', 'replace' => get_version()],
                            ]) !!}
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
