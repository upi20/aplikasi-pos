@php
$contact->cta_visible = false;
@endphp
@extends('layouts.frontend.corotive.master')

@section('stylesheet')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@200;300;400;700;900&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;300;700;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert2/11.10.6/sweetalert2.min.css" integrity="sha512-OWGg8FcHstyYFwtjfkiCoYHW2hG3PDWwdtczPAPUcETobBJOVCouKig8rqED0NMLcT9GtE4jw6IT1CSrwY87uw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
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

    {{-- Galery/Project --}}
    @include('pages.frontend.landing_page._project', [
        'clients' => $client->datas,
        'projects' => $projects->datas,
    ])

    {{-- Galery/Project --}}
    @include('pages.frontend.landing_page._galery', [
        'clients' => $client->datas,
        'galerys' => $galerys->datas,
    ])

    {{-- form --}}
    @if ($form->setting->visible)
        @include('pages.frontend.landing_page._form', [ 'setting' => $form->setting, ])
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
    @if ($contact->footer_visible)
        @include('pages.frontend.landing_page._contact-us', ['setting' => $contact])
    @endif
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
<script src="https://cdnjs.cloudflare.com/ajax/libs/typeit/8.8.3/index.umd.min.js" integrity="sha512-ovtyZn8HiFLIvGRANKKGfWKCsmSQl5Powy3aIgKhUCUMi+5vJTxf64EPq1HfJCv6P8RY0KCItGoBs62BNNp2dA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert2/11.10.6/sweetalert2.all.min.js" integrity="sha512-wxqGjAncUDpYXzOA/WDPKAAbmSCJhJ0BqHJs/4h6L2y9xiXboIfNIelPtshy0IWjWott9TRy2pQfdPY+grMRWw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script>
    function setBtnLoading(element, text, status = true) {
        const el = $(element);
        if (status) {
            el.attr("disabled", "");
            el.html(`<span class="spinner-border spinner-border-sm mr-1" role="status" aria-hidden="true"> </span> <span>${text}</span>`);
        } else {
            el.removeAttr("disabled");
            el.html(text);
        }
    }


    $(document).ready(function(){
        (new TypeIt('#hero-title', {
            speed: 75,
            waitUntilVisible: true,
            // loop: true,
            afterComplete: () => {
                $('.home-img-1').addClass('anim');
                $('.home-img-2').addClass('anim');
                $('.home-image-checklist-top img').addClass('anim');
                $('.left-3').addClass('anim');
                $('.left-2').addClass('anim');
                $('.btn-colaborate').addClass('anim');
            },
        }).go());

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

        $('#contactForm').submit(function (e) {
            e.preventDefault();
            var formData = new FormData(this);
            setBtnLoading('button[type=submit]', 'SUBMIT');
            $.ajax({
            type: "POST",
            url: "{{ route('home.contact') }}",
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            data: formData,
            cache: false,
            contentType: false,
            processData: false,
            success: (data) => {
                $('#contactForm').trigger("reset");
                Swal.fire({ position: 'center', icon: 'success', title: 'Thank You', text: 'Data saved successfully.', showConfirmButton: false });
            },
            error: function (data) {
                const res = data.responseJSON ?? {};
                Swal.fire({
                    position: 'center',
                    icon: 'error',
                    title: res.message ?? 'Something went wrong',
                    showConfirmButton: false
                })
            },
            complete: function () {
                setBtnLoading('button[type=submit]', 'SUBMIT', false);
            }
            });
        });
    });
</script>
@endsection