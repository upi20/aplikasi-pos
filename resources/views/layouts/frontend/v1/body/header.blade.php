<!-- Main Header-->
<header class="main-header header-style-one">
    <!-- Header Top -->
    <div class="header-top">
        <div class="inner-container">

            <div class="top-left">
                <!-- Info List -->
                <ul class="list-style-one">
                    <li>
                        <i class="fa fa-envelope"></i>
                        <a href="mailto:info@cempor.com">info@cempor.com</a>
                    </li>
                    <li><i class="fa fa-map-marker"></i> Jl. Tamansari No. 76 40132 Bandung Jawa Barat </li>
                </ul>
            </div>

            <div class="top-right">
                <ul class="useful-links">
                    <li><a href="#">Bantuan</a></li>
                    <li><a href="#">Dukungan</a></li>
                    <li><a href="#">Kontak</a></li>
                </ul>
                <ul class="social-icon-one">
                    @foreach ($getSosmed_val as $sosmed)
                        <li><a href="{{ $sosmed['url'] }}" target="_blank">
                                <span class="{{ $sosmed['icon'] }}"></span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
    <!-- Header Top -->

    <div class="header-lower">
        <!-- Main box -->
        <div class="main-box">
            <div class="logo-box">
                <div class="logo">
                    <a href="{{ url('') }}">
                        <img class="lazy"
                            data-src="{{ asset(setting_get(set_front('app.foto_light_landscape_mode'))) }}"
                            alt="Logo" title="Logo" style="max-height: 40px">
                    </a>
                </div>

                <!-- Header Search -->
                <button class="ui-btn ui-btn search-btn">
                    <span class="icon lnr lnr-icon-search"></span>
                </button>
            </div>


            <!--Nav Box-->
            <div class="nav-outer">
                <nav class="nav main-menu">
                    <ul class="navigation">
                        {!! navbar_menu_front($page_attr->navigation) !!}
                    </ul>
                </nav>
                <!-- Main Menu End-->
            </div>

            <div class="outer-box">
                <a href="{{ route('daftar') }}" class="theme-btn btn-style-one hover-light ms-2 d-none d-lg-block">
                    <span class="btn-title">Daftar</span>
                </a>

                <a href="{{ route('login') }}" class="theme-btn btn-style-one dark-bg ms-1 d-none d-lg-block">
                    <span class="btn-title">Masuk</span>
                </a>
                <!-- Mobile Nav toggler -->
                <div class="mobile-nav-toggler"><span class="icon lnr-icon-bars"></span></div>
            </div>
        </div>
    </div>

    <!-- Mobile Menu  -->
    <div class="mobile-menu">
        <div class="menu-backdrop"></div>

        <!--Here Menu Will Come Automatically Via Javascript / Same Menu as in Header-->
        <nav class="menu-box">
            <div class="upper-box">
                <div class="nav-logo">
                    <a href="{{ url('') }}">
                        <img class="lazy"
                            data-src="{{ asset(setting_get(set_front('app.foto_dark_landscape_mode'))) }}"
                            alt="Logo" title="Logo">
                    </a>
                </div>
                <div class="close-btn"><i class="icon fa fa-times"></i></div>
            </div>

            <ul class="navigation clearfix">
                <!--Keep This Empty / Menu will come through Javascript-->
            </ul>
            <ul class="contact-list-one">
                <li>
                    <!-- Contact Info Box -->
                    <div class="contact-info-box">
                        <i class="icon lnr-icon-phone-handset"></i>
                        <span class="title">Call Now</span>
                        <a href="tel:+92880098670">+92 (8800) - 98670</a>
                    </div>
                </li>
                <li>
                    <!-- Contact Info Box -->
                    <div class="contact-info-box">
                        <span class="icon lnr-icon-envelope1"></span>
                        <span class="title">Send Email</span>
                        <a href="mailto:help@company.com">help@company.com</a>
                    </div>
                </li>
                <li>
                    <!-- Contact Info Box -->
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
        </nav>
    </div><!-- End Mobile Menu -->

    <!-- Header Search -->
    <div class="search-popup">
        <span class="search-back-drop"></span>
        <button class="close-search"><span class="fa fa-times"></span></button>

        <div class="search-inner">
            <form method="get" action="{{ route('artikel') }}">
                <div class="form-group">
                    <input type="search" name="search" value="" placeholder="Search..." required="">
                    <button type="submit"><i class="fa fa-search"></i></button>
                </div>
            </form>
        </div>
    </div>
    <!-- End Header Search -->

    <!-- Sticky Header  -->
    <div class="sticky-header">
        <div class="auto-container">
            <div class="inner-container">
                <!--Logo-->
                <div class="logo">
                    <a href="{{ url('') }}" title="">
                        <img class="lazy"
                            data-src="{{ asset(setting_get(set_front('app.foto_dark_landscape_mode'))) }}"
                            alt="Logo" title="Logo">
                    </a>
                </div>

                <!--Right Col-->
                <div class="nav-outer">
                    <!-- Main Menu -->
                    <nav class="main-menu">
                        <div class="navbar-collapse show collapse clearfix">
                            <ul class="navigation clearfix">
                                <!--Keep This Empty / Menu will come through Javascript-->
                            </ul>
                        </div>
                    </nav><!-- Main Menu End-->

                    <!--Mobile Navigation Toggler-->
                    <div class="mobile-nav-toggler"><span class="icon lnr-icon-bars"></span></div>
                </div>
            </div>
        </div>
    </div><!-- End Sticky Menu -->
</header>
<!--End Main Header -->
