<style>
    .social-icon-two li a:hover{
        color: white;
        background-color: var(--theme-color1);
    }

    .social-icon-two li a::before {
        background-color: rgba(0, 0, 0, 0);
        -webkit-transition: all 0ms ease;
        transition: all 0ms ease;
    }
</style>
<div class="widgets-section">
    <div class="auto-container">
        <div class="row">
            <div class="footer-column col-lg-6 col-md-12">
                <div class="footer-widget about-widget">
                    <h1 class="title">
                        <a href="{{ url('') }}">
                            <img class="logo-jes lazy" src="{{ $setting->footer_title_image_link }}"
                                alt="{{ $setting->footer_title }}">
                        </a>
                        {!! newLineHtml($setting->footer_title) !!}
                        <span class="arrow-icon">
                            <img src="{{ asset('assets/frontend/images/icons/arrow-icon.png') }}"
                                alt="{{ $setting->footer_title }}">
                        </span>
                    </h1>
                    <ul class="social-icon-two">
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
                    </ul>
                </div>
            </div>

            <div class="footer-column col-lg-6 col-md-12">
                <div class="row">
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
                                
                                @for ($i = 1; $i <= 4; $i++)
                                    @if ($setting->{"footer_contact_whatsapp_".$i."_no"})
                                        <li>
                                            <a href="https://wa.me/+62{{ $setting->{"footer_contact_whatsapp_".$i."_no"} }}">
                                                {{ $setting->{"footer_contact_whatsapp_".$i."_name"} }}
                                                +62{{ $setting->{"footer_contact_whatsapp_".$i."_no"} }}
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
