<header class="main-header header-style-one">
    <div class="">
        {{-- Main box --}}
        <div class="main-box">
            <div class="logo-box">
                <div class="logo">
                    <a href="{{ url('') }}">
                        <img src="{{ setting_get(set_front('app.foto_light_landscape_mode')) }}" alt="Logo" title="Logo">
                    </a>
                </div>
            </div>

            {{-- Nav Box --}}
            <div class="nav-outer">
                <nav class="nav main-menu">
                    <ul class="navigation">
                        @if ($home->setting->visible)
                            <li class="current nav-menu-item">
                                <a href="#home" class="scroll-to-target" data-name="home" data-name="home"
                                    data-target="#home">Home</a>
                            </li>
                        @endif

                        @if ($about->setting->visible)
                            <li class="nav-menu-item">
                                <a href="#aobut-us" class="scroll-to-target" data-offset="-70" data-name="aobut-us"
                                    data-target="#aobut-us">About Us</a>
                            </li>
                        @endif

                        @if ($service->setting->visible)
                            <li class="nav-menu-item">
                                <a href="#services" class="scroll-to-target" data-offset="-70" data-name="services"
                                    data-target="#services">Services</a>
                            </li>
                        @endif

                        @if ($client->setting->visible)
                            <li class="nav-menu-item">
                                <a href="#client" class="scroll-to-target" data-offset="-70" data-name="client"
                                    data-target="#client">Client</a>
                            </li>
                        @endif

                        @if ($article->setting->visible)
                            <li class="nav-menu-item">
                                <a href="#article" class="scroll-to-target" data-offset="-60" data-name="article"
                                    data-target="#article">Article</a>
                            </li>
                        @endif

                        @if ($contact->cta_visible || $contact->footer_visible)
                            <li class="nav-menu-item">
                                <a href="#contact-us" class="scroll-to-target" data-offset="-140" data-name="contact-us"
                                    data-target="#contact-us">Contact us</a>
                            </li>
                        @endif
                    </ul>
                </nav>
                {{-- Main Menu End --}}
            </div>
        </div>
    </div>

    {{-- Mobile Menu  --}}
    <div class="mobile-menu">
        <div class="menu-backdrop"></div>

        {{-- Here Menu Will Come Automatically Via Javascript / Same Menu as in Header --}}
        <nav class="menu-box">
            <div class="upper-box">
                <div class="nav-logo">
                    <a href="{{ url('') }}">
                        <img src="{{ setting_get(set_front('app.foto_light_landscape_mode')) }}" alt="Logo" title="Logo">
                    </a>
                </div>
                <div class="close-btn"><i class="icon fa fa-times"></i></div>
            </div>

            <ul class="navigation clearfix">
                {{-- Keep This Empty / Menu will come through Javascript --}}
            </ul>
            <ul class="contact-list-one">
                <li>
                    {{-- Contact Info Box --}}
                    <div class="contact-info-box">
                        <i class="icon fa-solid fa-phone"></i>
                        <span class="title">{{ $contact->footer_contact_title }}</span>
                        @for ($i = 1; $i <= 2; $i++)
                            @if ($contact->{"footer_contact_whatsapp_".$i."_no"})
                                <a href="https://wa.me/+62{{ $contact->{"footer_contact_whatsapp_".$i."_no"} }}" target="_blank">
                                    {{ $contact->{"footer_contact_whatsapp_".$i."_name"} }}
                                    +62{{ $contact->{"footer_contact_whatsapp_".$i."_no"} }}
                                </a><br>
                            @endif
                        @endfor
                        @for ($i = 1; $i <= 2; $i++)
                            @if ($contact->{"footer_contact_telp_".$i."_no"})
                                <a href="tel:+62{{ $contact->{"footer_contact_telp_".$i."_no"} }}" target="_blank">
                                    {{ $contact->{"footer_contact_telp_".$i."_name"} }}
                                    +62{{ $contact->{"footer_contact_telp_".$i."_no"} }}
                                </a><br>
                            @endif
                        @endfor
                    </div>
                </li>
                <li>
                    {{-- Contact Info Box --}}
                    <div class="contact-info-box">
                        <i class="icon fa-solid fa-envelope"></i>
                        <span class="title">{{ $contact->footer_contact_title }}</span>
                        @for ($i = 1; $i <= 4; $i++)
                            @if ($contact->{"footer_contact_email_$i"})
                                <a href="mailto:{{ $contact->{"footer_contact_email_$i"} }}">
                                    {{ $contact->{"footer_contact_email_$i"} }}
                                </a><br>
                            @endif
                        @endfor
                    </div>
                </li>
            </ul>


            <ul class="social-links">
                @if ($contact->footer_sosmed_facebook)
                    <li>
                        <a href="{{ $contact->footer_sosmed_facebook }}">
                            <i class="fab fa-facebook"></i></a>
                    </li>
                @endif
                @if ($contact->footer_sosmed_tiktok)
                    <li>
                        <a href="{{ $contact->footer_sosmed_tiktok }}">
                            <i class="fa-brands fa-tiktok"></i></a>
                    </li>
                @endif
                @if ($contact->footer_sosmed_instagram)
                    <li>
                        <a href="{{ $contact->footer_sosmed_instagram }}">
                            <i class="fab fa-instagram"></i></a>
                    </li>
                @endif
            </ul>
        </nav>
    </div>{{-- End Mobile Menu --}}

    {{-- Header Search --}}
    <div class="search-popup">
        <span class="search-back-drop"></span>
        <button class="close-search"><span class="fa fa-close"></span></button>

        <div class="search-inner">
            <form method="post" action="">
                <div class="form-group">
                    <input type="search" name="search-field" value="" placeholder="Search..." required="">
                    <button type="submit"><i class="icon fa fa-search"></i></button>
                </div>
            </form>
        </div>
    </div>
    {{-- End Header Search --}}

    {{-- Sticky Header  --}}
    <div class="sticky-header">
        <div class="large-container">
            <div class="inner-container">
                {{-- Logo --}}
                <div class="logo">
                    <a href="{{ url('') }}" title="">
                        <img class="lazy" data-src="{{ setting_get(set_front('app.foto_light_landscape_mode')) }}" alt="Logo" title="Logo">
                    </a>
                </div>

                {{-- Right Col --}}
                <div class="nav-outer">
                    {{-- Main Menu --}}
                    <nav class="main-menu">
                        <div class="navbar-collapse show collapse clearfix">
                            <ul class="navigation clearfix">
                                {{-- Keep This Empty / Menu will come through Javascript --}}
                            </ul>
                        </div>
                    </nav>{{-- Main Menu End --}}

                    {{-- Mobile Navigation Toggler --}}
                    <div class="mobile-nav-toggler">
                        <i class="icon fa-solid fa-bars text-white"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>{{-- End Sticky Menu --}}
</header>
{{-- End Main Header --}}