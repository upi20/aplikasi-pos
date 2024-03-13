<style>
    .contact-bg-left {
        width: 100%;
        height: 100%;
        position: absolute;
        object-fit: cover;
        object-position: left bottom;
    }

    .social-icon-two li a:hover{
        color: white;
        background-color: var(--theme-color1);
    }

    .social-icon-two li a::before {
        background-color: rgba(0, 0, 0, 0);
        -webkit-transition: all 0ms ease;
        transition: all 0ms ease;
    }

    img.logo-jes {
        display: block;
        max-height: 185px;
    }

    .social-icon-two li a {
        background-color: rgba(0, 0, 0, 0);
        font-size: 2em;
    }
</style>

<footer class="main-footer style-three" {!! $contact->cta_visible ? '' : '' !!}>
    <img class="contact-bg-left wow fadeInLeft lazy" data-src="{{asset('upload/frontend/footer/silhouetes wireframe-36.webp')}}" alt="Background">
    <div class="widgets-section">
        <div class="auto-container">
            <div class="row">
                <div class="footer-column col-xl-4 col-lg-5 col-md-12">
                    <img class="logo-jes lazy" src="{{ $setting->footer_title_image_link }}" alt="{{ $setting->footer_title }}">
                    <small class="footer-title">{!! $setting->footer_title !!}</small>

                    <div class="footer-widget about-widget">
                        {{-- <h1 class="title">
                            <a href="{{ url('') }}">
                            </a>
                            
                            <span class="arrow-icon">
                                <img src="{{ asset('assets/frontend/images/icons/arrow-icon.png') }}"
                                    alt="{{ $setting->footer_title }}">
                            </span>
                        </h1> --}}
                        <ul class="social-icon-two mt-4">
                            {{-- <li><a href="#"><i class="fab fa-twitter"></i></a></li> --}}
                            @if ($setting->footer_sosmed_facebook)
                                <li>
                                    <a href="{{ $setting->footer_sosmed_facebook }}">
                                        <i class="fab fa-facebook"></i></a>
                                </li>
                            @endif
                            @if ($setting->footer_sosmed_tiktok)
                                <li>
                                    <a href="{{ $setting->footer_sosmed_tiktok }}">
                                        <i class="fa-brands fa-tiktok"></i></a>
                                </li>
                            @endif
                            @if ($setting->footer_sosmed_instagram)
                                <li>
                                    <a href="{{ $setting->footer_sosmed_instagram }}">
                                        <i class="fab fa-instagram"></i></a>
                                </li>
                            @endif
                            @if ($setting->footer_sosmed_wa)
                                <li>
                                    <a href="{{ $setting->footer_sosmed_wa }}">
                                        <i class="fa-brands fa-whatsapp"></i></a>
                                </li>
                            @endif
                        </ul>
                    </div>
                </div>

                <div class="footer-column col-xl-8 col-lg-7 col-md-12">
                    <div class="row">
                        <div class="col-12">
                            <p class="text-white"> Thank you for visting our website. Let's explore the event perfection with us.
                                From concept planing to implementation, we are passionate about creating memorable events which lead to a lasting impression. 
                                With our dedication, creativity and attention to every detail, we present your vision into reality. 
                                Let us be your partner to create remarkable events. Feel free to contact us now!.
                            </p>
                        </div>
                        <div class="col-lg-6 col-md-6">
                            <div class="footer-widget">
                                <h6 class="widget-title">{{ $setting->footer_address_title }}</h6>
                                <ul class="user-links">
                                    @foreach (explode("\n", $setting->footer_address) as $addr)
                                        @if ($addr != '')
                                            <li>{!! $addr !!}</li>
                                            @endif
                                    @endforeach
                                </ul>
                            </div>
                        </div>
    
                        <div class="col-lg-6 col-md-6">
                            <div class="footer-widget">
                                <h6 class="widget-title">{{ $setting->footer_contact_title }}</h6>
                                <ul class="user-links">
                                    @for ($i = 1; $i <= 4; $i++)
                                        @if ($setting->{"footer_contact_email_$i"})
                                            <li>
                                                <a href="mailto:{{ $setting->{"footer_contact_email_$i"} }}">
                                                    {{ $setting->{"footer_contact_email_$i"} }}
                                                </a>
                                            </li>
                                        @endif
                                    @endfor
                                    
                                    @for ($i = 1; $i <= 2; $i++)
                                        @if ($setting->{"footer_contact_whatsapp_".$i."_no"})
                                            <li>
                                                <a href="https://wa.me/+62{{ $setting->{"footer_contact_whatsapp_".$i."_no"} }}">
                                                    {{ $setting->{"footer_contact_whatsapp_".$i."_name"} }}
                                                    +62{{ $setting->{"footer_contact_whatsapp_".$i."_no"} }}
                                                </a>
                                            </li>
                                        @endif
                                    @endfor
                                    @for ($i = 1; $i <= 2; $i++)
                                        @if ($setting->{"footer_contact_telp_".$i."_no"})
                                            <li>
                                                <a href="tel:+62{{ $setting->{"footer_contact_telp_".$i."_no"} }}">
                                                    {{ $setting->{"footer_contact_telp_".$i."_name"} }}
                                                    +62{{ $setting->{"footer_contact_telp_".$i."_no"} }}
                                                </a>
                                            </li>
                                        @endif
                                    @endfor
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- <div class="footer-bottom">
        <div class="auto-container">
            <div class="inner-container">
                <div class="copyright-text">
                    {!! setting_get(set_admin('app.copyright')) !!}
                </div>
            </div>
        </div>
    </div> --}}
</footer>

