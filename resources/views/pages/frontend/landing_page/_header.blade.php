<header class="main-header header-style-one">
    <div class="">
        {{-- Main box --}}
        <div class="main-box">
            <div class="logo-box">
                <div class="logo">
                    <a href="{{ url('') }}">
                        <img class="lazy" data-src="{{ setting_get(set_front('app.foto_light_landscape_mode')) }}" alt="Logo" title="Logo">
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
            <div class="outer-box">
                <div class="mobile-nav-toggler">
                    <i class="icon fa-solid fa-bars"></i>
                </div>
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
                        <img class="lazy" data-src="{{ setting_get(set_front('app.foto_light_landscape_mode')) }}" alt="Logo" title="Logo">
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
                        <span class="title">Contact Us</span>
                        <a href="https://wa.me/+6281388993637" target="_blank">Andri +62 813-8899-3637</a>
                        <a href="https://wa.me/+628112222046" target="_blank">Fangga +62 811-2222-046</a>
                    </div>
                </li>
                <li>
                    {{-- Contact Info Box --}}
                    <div class="contact-info-box">
                        <i class="icon fa-solid fa-envelope"></i>
                        <span class="title">Send Email</span>
                        <a href="mailto:jabateratselamanya@gmail.com">jabateratselamanya@gmail.com</a>
                    </div>
                </li>
            </ul>


            <ul class="social-links">
                <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                <li><a href="#"><i class="fa-brands fa-tiktok"></i></li>
                <li><a href="#"><i class="fab fa-instagram"></i></a></li>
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

{{-- Hidden bar back drop --}}
<div class="hidden-bar-back-drop"></div>

{{-- Hidden Bar --}}
<section class="hidden-bar">
    <div class="inner-box">
        <div class="upper-box">
            <div class="nav-logo"><a href="{{ url('') }}">
                    <img class="lazy" data-src="{{ setting_get(set_front('app.foto_light_landscape_mode')) }}" alt="Logo" title="Logo"></a>
            </div>
            <div class="close-btn"><i class="icon fa fa-times"></i></div>
        </div>

        <div class="text-box">
            <h4 class="title">Innovative Tech Solutions Partner</h4>
            <div class="text">Sed ut perspiciatis unde omnis natus error voluptatem santium doloremque
                laudantium, totam rem aperiam, eaque ipsa quae ab nllo inventore veritatis quasi architecto
                beatae vitae</div>
        </div>

        <ul class="contact-list-two">
            <li>
                {{-- Contact Info Box --}}
                <div class="contact-info-box">
                    <i class="icon lnr-icon-phone-handset"></i>
                    <span class="title">Call Now</span>
                    <a href="tel:+92880098670">+92 (8800) - 98670</a>
                </div>
            </li>
            <li>
                {{-- Contact Info Box --}}
                <div class="contact-info-box">
                    <span class="icon lnr-icon-envelope1"></span>
                    <span class="title">Send Email</span>
                    <a href="mailto:help@company.com">help@company.com</a>
                </div>
            </li>
            <li>
                {{-- Contact Info Box --}}
                <div class="contact-info-box">
                    <span class="icon lnr-icon-clock"></span>
                    <span class="title">Send Email</span>
                    Mon - Sat 8:00 - 6:30, Sunday - CLOSED
                </div>
            </li>
        </ul>

        <ul class="social-links">
            <li><a href="#"><i class="fab fa-twitter"></i></a></li>
            <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
            <li><a href="#"><i class="fab fa-pinterest"></i></a></li>
            <li><a href="#"><i class="fab fa-instagram"></i></a></li>
        </ul>
    </div>
</section>
{{-- End Hidden Bar --}}
