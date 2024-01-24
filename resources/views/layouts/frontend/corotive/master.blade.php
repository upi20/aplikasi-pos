<?php
$page_attr = (object) [
    'title' => isset($page_attr['title']) ? $page_attr['title'] : '',
    'description' => isset($page_attr['description']) ? $page_attr['description'] : setting_get(set_admin('meta.description')),
    'keywords' => isset($page_attr['keywords']) ? $page_attr['keywords'] : setting_get(set_admin('meta.keyword')),
    'author' => isset($page_attr['author']) ? $page_attr['author'] : setting_get(set_admin('meta.author')),
    'image' => isset($page_attr['image']) ? $page_attr['image'] : asset(setting_get(set_admin('meta.image'))),
    'navigation' => isset($page_attr['navigation']) ? $page_attr['navigation'] : false,
    'loader' => isset($page_attr['loader']) ? $page_attr['loader'] : setting_get(set_admin('app.preloader')),
    'breadcrumbs' => isset($page_attr['breadcrumbs']) ? (is_array($page_attr['breadcrumbs']) ? $page_attr['breadcrumbs'] : false) : false,
    'url' => isset($page_attr['url']) ? $page_attr['url'] : url(''),
    'type' => isset($page_attr['type']) ? $page_attr['type'] : 'website',
];
$page_attr_title = ($page_attr->title == '' ? '' : $page_attr->title . ' | ') . setting_get(set_front('app.title'), env('APP_NAME'));
$search_master_key = isset($_GET['search']) ? $_GET['search'] : '';
$notifikasi = feTopNotification();
$compact = isset($compact) ? $compact : [];
$compact = array_merge($compact, compact('page_attr_title', 'search_master_key', 'notifikasi', 'page_attr'));
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Favicon -->
    <link rel="icon" href="{{ asset('favicon/favicon.ico') }}">
    <link rel="apple-touch-icon" sizes="57x57" href="{{ asset('favicon/apple-icon-57x57.png') }}">
    <link rel="apple-touch-icon" sizes="60x60" href="{{ asset('favicon/apple-icon-60x60.png') }}">
    <link rel="apple-touch-icon" sizes="72x72" href="{{ asset('favicon/apple-icon-72x72.png') }}">
    <link rel="apple-touch-icon" sizes="76x76" href="{{ asset('favicon/apple-icon-76x76.png') }}">
    <link rel="apple-touch-icon" sizes="114x114" href="{{ asset('favicon/apple-icon-114x114.png') }}">
    <link rel="apple-touch-icon" sizes="120x120" href="{{ asset('favicon/apple-icon-120x120.png') }}">
    <link rel="apple-touch-icon" sizes="144x144" href="{{ asset('favicon/apple-icon-144x144.png') }}">
    <link rel="apple-touch-icon" sizes="152x152" href="{{ asset('favicon/apple-icon-152x152.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('favicon/apple-icon-180x180.png') }}">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('favicon/android-icon-192x192.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="96x96" href="{{ asset('favicon/favicon-96x96.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon/favicon-16x16.png') }}">
    <link rel="manifest" href="{{ asset('favicon/manifest.json') }}">
    <meta name="msapplication-TileColor" content="#fff">
    <meta name="theme-color" content="#1a1a1a">
    <meta name="msapplication-TileImage" content="{{ asset('favicon/icon-144x144.png') }}">

    <!-- META DATA -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}" />

    <!-- Responsive -->
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
    <!--[if lt IE 9]><script src="https://cdnjs.cloudflare.com/ajax/libs/html5shiv/3.7.3/html5shiv.js"></script><![endif]-->
    <!--[if lt IE 9]><script src="js/respond.js"></script><![endif]-->

    <!-- SEO -->
    <!-- Primary Meta Tags -->
    <title>{{ $page_attr_title }}</title>
    <meta name="description" content="{{ $page_attr->description }}">
    <meta name="author" content="{{ $page_attr->author }}">
    <meta name="keywords" content="{{ $page_attr->keywords }}">

    <!-- Open Graph / Facebook -->
    <meta property="og:url" content="{{ url('') }}">
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $page_attr_title }}">
    <meta property="og:description" content="{{ $page_attr->description }}">
    <meta property="og:image" content="{{ $page_attr->image }}">

    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="{{ url('') }}">
    <meta name="twitter:title" content="{{ $page_attr_title }}">
    <meta name="twitter:description" content="{{ $page_attr->description }}">
    <meta name="twitter:image" content="{{ $page_attr->image }}">

    <!-- Google / Search Engine Tags -->
    <meta itemprop="name" content="{{ $page_attr_title }}">
    <meta itemprop="description" content="{{ $page_attr->description }}">
    <meta itemprop="image" content="{{ $page_attr->image }}">

    <!-- Stylesheets -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.0.2/css/bootstrap.min.css"
        integrity="sha512-usVBAd66/NpVNfBge19gws2j6JZinnca12rAe2l+d+QkLU9fiG02O1X8Q6hepIpr/EYKZvKx/I9WsnujJuOmBA=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/2.0/animate.min.css"
        integrity="sha512-SrqlXkIssa5iyDD06GCvGUpk1d2ebGhGnqI7DwaOwkIKj/k1yy91PdG96w0GoY6rw98MM8HutZbxyfF/aHlrbw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.2.0/assets/owl.carousel.min.css"
        integrity="sha512-wOFbhKjhJWoAjlnxMK+uNACGNi2xrcTarIBCLpktzzajCOfxCR4AnJcT9mBEiVTFWmthRvQHY23v4OhyY981Lg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    {{-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/Swiper/9.1.0/swiper-bundle.min.css" integrity="sha512-n/86mxSdfFpsFtq9QYVhRlke9BQ/ZqIaRBe/dboH4l8JwBVitjpCS2HnDfbZnISV5Zq1lKONL/aQDqDQmtY/cA==" crossorigin="anonymous" referrerpolicy="no-referrer" /> --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.2.5/jquery.fancybox.min.css"
        integrity="sha512-jrDXSF9AvYxucIemk/2r7ntYBCMYWlNwl9D+DeL+3CxpbWC+JEwU3FTGFFLKm62s1ybn9hO5BImk6z0vTV3jdA=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    {{-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.css" integrity="sha512-aOG0c6nPNzGk+5zjwyJaoRUgCdOrfSDhmMID2u4+OIslr0GjpLKo7Xm0Ao3xmpM4T8AmIouRkqwj1nrdVsLKEQ==" crossorigin="anonymous" referrerpolicy="no-referrer" /> --}}
    {{-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" integrity="sha512-nMNlpuaDPrqlEls3IX/Q56H36qvBASwb3ipuo3MxeWbsQB1881ox0cRv7UPTgBlriqoynt35KjEwgGUeUXIPnw==" crossorigin="anonymous" referrerpolicy="no-referrer" /> --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&amp;display=swap" rel="stylesheet">
    {{-- fontawesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
        integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">
    <link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">

    @vite(['resources/css/frontend/style.css'])
</head>

<body>
    <div class="page-wrapper dark-layout">

        <!-- Cursor Animation -->
        <!-- <div class="circle"></div>
            <div class="circle-follow"></div> -->

        <!-- Preloader -->
        <div class="preloader flex-column justify-content-center align-items-center">
            <img src="{{ asset('logo.png') }}" alt="Preloader logo">
            <h6>Loading...</h6>
        </div>

        <!-- Main Header-->
        <header class="main-header header-style-one">
            <div class="">
                <!-- Main box -->
                <div class="main-box">
                    <div class="logo-box">
                        <div class="logo">
                            <a href="{{ url('') }}">
                                <img class="lazy" data-src="{{ asset('logo-putih.png') }}" alt="Tronis"
                                    title="Tronis">
                            </a>
                        </div>
                    </div>

                    <!--Nav Box-->
                    <div class="nav-outer">
                        <nav class="nav main-menu">
                            <ul class="navigation">
                                <li class="current nav-menu-item">
                                    <a href="#home" class="scroll-to-target" data-name="home" data-name="home"
                                        data-target="#home">Home</a>
                                </li>
                                <li class="nav-menu-item">
                                    <a href="#aobut-us" class="scroll-to-target" data-offset="-70"
                                        data-name="aobut-us" data-target="#aobut-us">About Us</a>
                                </li>
                                <li class="nav-menu-item">
                                    <a href="#services" class="scroll-to-target" data-offset="-70"
                                        data-name="services" data-target="#services">Services</a>
                                </li>
                                <li class="nav-menu-item">
                                    <a href="#client" class="scroll-to-target" data-offset="-70" data-name="client"
                                        data-target="#client">Client</a>
                                </li>
                                <li class="nav-menu-item">
                                    <a href="#article" class="scroll-to-target" data-offset="-60"
                                        data-name="article" data-target="#article">Article</a>
                                </li>
                                <li class="nav-menu-item">
                                    <a href="#contact-us" class="scroll-to-target" data-offset="-140"
                                        data-name="contact-us" data-target="#contact-us">Contact us</a>
                                </li>
                            </ul>
                        </nav>
                        <!-- Main Menu End-->
                    </div>
                    <div class="outer-box">
                        <div class="mobile-nav-toggler">
                            <i class="icon fa-solid fa-bars"></i>
                        </div>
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
                                <img class="lazy" data-src="{{ asset('logo-putih.png') }}" alt="Logo"
                                    title="Logo">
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
                                <i class="icon fa-solid fa-phone"></i>
                                <span class="title">Contact Us</span>
                                <a href="https://wa.me/+6281388993637" target="_blank">Andri +62 813-8899-3637</a>
                                <a href="https://wa.me/+628112222046" target="_blank">Fangga +62 811-2222-046</a>
                            </div>
                        </li>
                        <li>
                            <!-- Contact Info Box -->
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
            </div><!-- End Mobile Menu -->

            <!-- Header Search -->
            <div class="search-popup">
                <span class="search-back-drop"></span>
                <button class="close-search"><span class="fa fa-close"></span></button>

                <div class="search-inner">
                    <form method="post" action="">
                        <div class="form-group">
                            <input type="search" name="search-field" value="" placeholder="Search..."
                                required="">
                            <button type="submit"><i class="icon fa fa-search"></i></button>
                        </div>
                    </form>
                </div>
            </div>
            <!-- End Header Search -->

            <!-- Sticky Header  -->
            <div class="sticky-header">
                <div class="large-container">
                    <div class="inner-container">
                        <!--Logo-->
                        <div class="logo">
                            <a href="{{ url('') }}" title="">
                                <img class="lazy" data-src="{{ asset('logo-putih.png') }}" alt="Logo"
                                    title="Logo">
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
                            <div class="mobile-nav-toggler">
                                <i class="icon fa-solid fa-bars text-white"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div><!-- End Sticky Menu -->
        </header>
        <!--End Main Header -->

        <!-- Hidden bar back drop -->
        <div class="hidden-bar-back-drop"></div>

        <!-- Hidden Bar -->
        <section class="hidden-bar">
            <div class="inner-box">
                <div class="upper-box">
                    <div class="nav-logo"><a href="{{ url('') }}">
                            <img class="lazy" data-src="{{ asset('logo-putih.png') }}" alt="Logo"
                                title="Logo"></a>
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
            </div>
        </section>
        <!--End Hidden Bar -->

        <!-- Banner Section -->
        <section class="banner-section" id="home">
            <div class="bg bg-pattern-1"></div>

            <div class="auto-container custom">
                <div class="content-box">
                    <h1 class="title-anim">
                        <span class="line-1">Silhouette<span class="text-danger">X</span></span>
                    </h1>
                    <h2 class="hero-sub-title wow fadeInLeft" data-wow-delay="1500ms">EVENT ORGANIZER</h2>
                    <span class="sub-title wow fadeInUp text-warning" data-wow-delay="1500ms" id="sub-title">Bringing
                        Your Ideas to Life <br>Beyond Expectations</span>
                </div>
                <div class="image-box custom">
                    <figure class="image-banner-figure image wow fadeIn" data-wow-delay="600ms">
                        <!-- sm -->
                        <img class="image-banner d-block md-none"
                            src="{{ asset('assets/frontend/images/main-slider/1.jpg') }}" alt="Hero Small">
                        <!-- md -->
                        <img class="image-banner d-none md-block lg-none"
                            src="{{ asset('assets/frontend/images/main-slider/1.jpg') }}" alt="Hero Medium">
                        <!-- lg -->
                        <img class="image-banner d-none md-none lg-block xl-none"
                            src="{{ asset('assets/frontend/images/main-slider/1.jpg') }}" alt="Hero Large">
                        <!-- xl -->
                        <img class="image-banner d-none md-none lg-none xl-block xxl-none"
                            src="{{ asset('assets/frontend/images/main-slider/1.jpg') }}" alt="Hero Extra large">
                        <!-- xxl -->
                        <img class="image-banner d-none md-none lg-none xl-none xxl-block"
                            src="{{ asset('assets/frontend/images/main-slider/1.jpg') }}"
                            alt="Hero Extra extra large">
                    </figure>
                </div>
            </div>
        </section>
        <!-- End Banner Section -->

        <!-- About Section -->
        <section class="about-section" id="aobut-us">
            <div class="bg bg-pattern-13"></div>
            <div class="auto-container">
                <div class="row">
                    <div class="content-column col-lg-6 col-md-12 col-sm-12 order-2">
                        <div class="sec-title">
                            <h2 class="letters-slide-up text-split">About <span class="color2">Us</span></h2>
                            <h6 class="title wow fadeInRight" data-wow-delay="600ms">
                                Starting from a common vision, mission and activities as event workers, SILHOUETTE/X was
                                formed as a forum to optimize communication, creativity, totality and work
                                professionalism. Therefore, we can realize the vision and mission of becoming a reliable
                                and trusted partner by always looking for new innovations and upholding professionalism
                                in carrying out your trust.
                            </h6>
                            <span class="icon icon-arrow-down-2"></span>
                            <span class="icon-star2"></span>
                        </div>
                    </div>

                    <!-- Image Column -->
                    <div class="image-column col-lg-6 col-md-12 col-sm-12">
                        <div class="inner-column wow fadeInLeft">
                            <figure class="image overlay-anim wow fadeInUp"><img class="lazy"
                                    data-src="{{ asset('assets/frontend/images/resource/about-1.jpg') }}"
                                    alt="About Us"></figure>
                            <figure class="image-2 wow zoom-in"><img class="lazy"
                                    data-src="{{ asset('logo.png') }}" alt="Logo"></figure>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--Emd About Section -->

        <!-- Services Section-->
        <section class="services-section" id="services">
            <div class="bg bg-pattern-15"></div>
            <div class="auto-container">
                <div class="sec-title">
                    <div class="row">
                        <div class="col-lg-6 col-md-6">
                            <h2 class="words-rotate-in text-split">Our <span class="color1">Services</span></h2>
                        </div>
                        <div class="col-lg-6 col-md-6 d-flex justify-content-end wow fadeInRight"
                            data-wow-delay="600ms">
                            <div class="text">Infinite Possibilities, Impeccable Events, <br>Trust Us for Perfection.
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <!-- Service Block -->
                    <div class="service-block col-xl-3 col-lg-4 col-md-6 col-sm-12 wow fadeInUp">
                        <div class="inner-box">
                            <figure class="image"><img class="lazy"
                                    data-src="{{ asset('assets/frontend/images/resource/service-1.jpg') }}"
                                    alt="Service Background"></figure>
                            <div class="content">
                                <div class="inner">
                                    <i class="icon flaticon-ux-design"></i>
                                    <h4 class="title"><a href="javascript:void(0)">Live Concert</a></h4>
                                    <div class="text">We bring you the live concert creative concept and execution
                                        that also can bring new experience for your targeted audience.</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Service Block -->
                    <div class="service-block col-xl-3 col-lg-4 col-md-6 col-sm-12 wow fadeInUp"
                        data-wow-delay="300ms">
                        <div class="inner-box">
                            <figure class="image"><img class="lazy"
                                    data-src="{{ asset('assets/frontend/images/resource/service-2.jpg') }}"
                                    alt="Service Background"></figure>
                            <div class="content">
                                <div class="inner">
                                    <i class="icon flaticon-pen-tool"></i>
                                    <h4 class="title"><a href="javascript:void(0)">Exhibition</a></h4>
                                    <div class="text">We create a unique public display, regarding to your
                                        objectives.</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Service Block -->
                    <div class="service-block col-xl-3 col-lg-4 col-md-6 col-sm-12 wow fadeInUp"
                        data-wow-delay="600ms">
                        <div class="inner-box">
                            <figure class="image"><img class="lazy"
                                    data-src="{{ asset('assets/frontend/images/resource/service-3.jpg') }}"
                                    alt="Service Background"></figure>
                            <div class="content">
                                <div class="inner">
                                    <i class="icon flaticon-in-stock"></i>
                                    <h4 class="title"><a href="javascript:void(0)">Gathering</a></h4>
                                    <div class="text">We bring the creative gathering concept and take a deep look
                                        about your company value to make it fit with the gathering activity.</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Service Block -->
                    <div class="service-block col-xl-3 col-lg-4 col-md-6 col-sm-12 wow fadeInUp"
                        data-wow-delay="900ms">
                        <div class="inner-box">
                            <figure class="image"><img class="lazy"
                                    data-src="{{ asset('assets/frontend/images/resource/service-2.jpg') }}"
                                    alt="Service Background"></figure>
                            <div class="content">
                                <div class="inner">
                                    <i class="icon flaticon-pen-tool"></i>
                                    <h4 class="title"><a href="javascript:void(0)">Manpower Services</a></h4>
                                    <div class="text">We provide you the best team to handle your event.</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- End Services Section-->

        <!-- Services Section-->
        <section class="services-section mb-60" id="client">
            <div class="auto-container">
                <div class="sec-title mb-15">
                    <div class="row">
                        <div class="col-lg-6 col-md-6">
                            <h2 class="words-rotate-in text-split">Our <span class="color1">Clients</span></h2>
                        </div>
                        <div class="col-lg-6 col-md-6 d-flex justify-content-end wow fadeInRight"
                            data-wow-delay="600ms">
                            <div class="text">Building Trust, Creating Experiences: <br>Your Events, Our Commitment.
                            </div>
                        </div>
                    </div>
                </div>

                <div class="client-list owl-carousel owl-theme wow fadeInRight" id="client-slider">
                    @foreach ($clients as $client)
                        <div class="item" onclick="showClient('{{ $client->id }}')">
                            <div class="card wow fadeInRight" data-wow-delay="0.1s">
                                <div class="card-body">
                                    <img class="owl-lazy" data-src="{{ $client->fotoUrl() }}"
                                        alt="{{ $client->title }}">
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
        <!-- End Services Section-->

        <!-- News Section -->
        <section class="news-section style-two" id="article">
            <div class="bg bg-pattern-15"></div>
            <div class="auto-container">
                <div class="sec-title">
                    <span class="sub-title">Our News Updates</span>
                    <h2 class="letters-slide-up text-split">Check Our <br> Recent Articles
                    </h2>
                    <span class="icon-star2"></span>
                </div>

                <div class="row">
                    <!-- News Block -->
                    <div class="news-block col-lg-4 col-md-6 col-sm-12 wow fadeInUp">
                        <div class="inner-box">
                            <div class="image-box">
                                <figure class="image"><a href="javascript:void(0)">
                                        <img class="lazy"
                                            data-src="{{ asset('assets/frontend/images/resource/news-1.jpg') }}"
                                            alt="Article">
                                    </a>
                                </figure>
                                <span class="date">30 Mar, 2023</span>
                            </div>
                            <div class="content-box">
                                <h5 class="title"><a href="javascript:void(0)">Discover 10 Ways to Solve Website
                                        Problems</a></h5>
                            </div>
                        </div>
                    </div>

                    <!-- News Block -->
                    <div class="news-block col-lg-4 col-md-6 col-sm-12 wow fadeInUp" data-wow-delay="300ms">
                        <div class="inner-box">
                            <div class="image-box">
                                <figure class="image">
                                    <a href="javascript:void(0)">
                                        <img class="lazy"
                                            data-src="{{ asset('assets/frontend/images/resource/news-2.jpg') }}"
                                            altArticle="">
                                    </a>
                                </figure>
                                <span class="date">30 Mar, 2023</span>
                            </div>
                            <div class="content-box">
                                <h5 class="title"><a href="javascript:void(0)">Discover 10 Ways to Solve Website
                                        Problems</a></h5>
                            </div>
                        </div>
                    </div>
                    <div class="news-block col-lg-4 col-md-6 col-sm-12 wow fadeInUp" data-wow-delay="300ms">
                        <div class="inner-box">
                            <div class="image-box">
                                <figure class="image"><a href="javascript:void(0)">
                                        <img class="lazy"
                                            data-src="{{ asset('assets/frontend/images/resource/news-2.jpg') }}"
                                            alt="Article">
                                    </a>
                                </figure>
                                <span class="date">30 Mar, 2023</span>
                            </div>
                            <div class="content-box">
                                <h5 class="title"><a href="javascript:void(0)">Discover 10 Ways to Solve Website
                                        Problems</a></h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--End News Section -->

        <!-- Call To Action -->
        <section class="call-to-action pt-60 pb-90" id="contact-us">
            <div class="bg bg-pattern-5"></div>
            <div class="auto-container">
                <div class="outer-box">
                    <div class="sec-title text-center">
                        <h2 class="letters-slide-up text-split">Let's make something <br>great together!</h2>
                        <span class="icon-star2"></span>
                    </div>
                    <a href="https://wa.me/+6281388993637" target="_blank" class="contact-us-two wow fadeInUp"
                        data-wow-delay="300ms">
                        <span class="title">Contact<Br> with us</span>
                        <span class="icon icon-arrow-down-right-3"></span>
                    </a>
                </div>
            </div>
        </section>
        <!--End Call To Action -->

        {{-- <!-- Map Section-->
		<section class="map-section">
			<iframe  class="map" src="https://maps.google.com/maps?width=100%25&amp;height=600&amp;hl=en&amp;q=1%20Grafton%20Street,%20Dublin,%20Ireland+(My%20Business%20Name)&amp;t=&amp;z=14&amp;ie=UTF8&amp;iwloc=B&amp;output=embed"></iframe>
		</section>
		<!--End Map Section--> --}}

        <!-- Main Footer -->
        <footer class="main-footer style-three">
            <div class="bg bg-pattern-15"></div>

            <div class="widgets-section">
                <div class="auto-container">
                    <div class="row">
                        <div class="footer-column col-lg-6 col-md-12">
                            <div class="footer-widget about-widget">
                                <h1 class="title">
                                    <a href="{{ url('') }}">
                                        <img class="logo-jes lazy" src="{{ asset('assets/jes-logo.png') }}"
                                            alt="Logo JES">
                                    </a>
                                    PT. Jabat Erat<br> Selamanya. <span class="arrow-icon">
                                        <img src="{{ asset('assets/frontend/images/icons/arrow-icon.png') }}"
                                            alt="Logo JES">
                                    </span>
                                </h1>
                                <ul class="social-icon-two">
                                    {{-- <li><a href="#"><i class="fab fa-twitter"></i></a></li> --}}
                                    <li><a href="#"><i class="fab fa-facebook"></i></a></li>
                                    <li><a href="#"><i class="fa-brands fa-tiktok"></i></a></li>
                                    <li><a href="#"><i class="fab fa-instagram"></i></a></li>
                                </ul>
                            </div>
                        </div>

                        <div class="footer-column col-lg-6 col-md-12">
                            <div class="row">
                                <div class="col-lg-6 col-md-6">
                                    <div class="footer-widget">
                                        <h6 class="widget-title">Address</h6>
                                        <ul class="user-links">
                                            <li>Pasirwangi Raya Kav. 3 Bandung, </li>
                                            <li>West Java, Indonesia.</li>
                                            {{-- dd(explode("\n", $setting->footer_address)); --}}
                                        </ul>
                                    </div>
                                </div>

                                <div class="col-lg-6 col-md-6">
                                    <div class="footer-widget">
                                        <h6 class="widget-title">Contact Us</h6>
                                        <ul class="user-links">
                                            <li><a
                                                    href="mailto:jabateratselamanya@gmail.com">jabateratselamanya@gmail.com</a>
                                            </li>
                                            <li><a href="https://wa.me/+6281388993637" target="_blank">Andri +62
                                                    813-8899-3637</a></li>
                                            <li><a href="https://wa.me/+628112222046" target="_blank">Fangga +62
                                                    811-2222-046</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!--Footer Bottom-->
            <div class="footer-bottom">
                <div class="auto-container">
                    <div class="inner-container">
                        <div class="copyright-text">© Copyright 2024 by <a href="#">Silhouette-X</a></div>
                    </div>
                </div>
            </div>
        </footer>
        <!--End Main Footer -->
    </div>


    <!-- Modal -->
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
        <!-- Scroll To Top -->
        <a href="https://wa.me/+6281388993637" class="whatsapp" target="_blank">
            <i class="fa-brands fa-whatsapp"></i>
        </a>
        <div class="scroll-to-top scroll-to-target" data-target="html"><span class="fa fa-angle-up"></span></div>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"
            integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g=="
            crossorigin="anonymous" referrerpolicy="no-referrer"></script>
        {{-- <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/2.9.2/umd/popper.min.js" integrity="sha512-2rNj2KJ+D8s1ceNasTIex6z4HWyOnEYLVC3FigGOmyQCZc2eBXKgOxQmo3oKLHyfcj53uz4QMsRCWNbLd32Q1g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script> --}}
        <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.0.2/js/bootstrap.min.js"
            integrity="sha512-a6ctI6w1kg3J4dSjknHj3aWLEbjitAXAjLDRUxo2wyYmDFRcz2RJuQr5M3Kt8O/TtUSp8n2rAyaXYy1sjoKmrQ=="
            crossorigin="anonymous" referrerpolicy="no-referrer"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.2.5/jquery.fancybox.min.js"
            integrity="sha512-GtU3C24wUoqw9549QI/9K3/JVLHIVqdwdDVkEkaX8umZS7TGEaBFUSBJe6tU6/VAc20z9BkYN3Yw2Jov7pUrqQ=="
            crossorigin="anonymous" referrerpolicy="no-referrer"></script>
        {{-- <script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js" integrity="sha512-uto9mlQzrs59VwILcLiRYeLKPPbS/bT71da/OEBYEwcdNUk8jYIy+D176RYoop1Da+f9mvkYrmj5MCLZWEtQuA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script> --}}
        <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.11.2/gsap.min.js"
            integrity="sha512-gsEItzcNkWxfxHjr4BaEZAd9YuRWYjxnj7c/yukcZ0/nWehUb5TjJNyyv1ApCU2DFH/qgw+stFZHPOKnoQnIuQ=="
            crossorigin="anonymous" referrerpolicy="no-referrer"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/wow/1.1.2/wow.min.js"
            integrity="sha512-Eak/29OTpb36LLo2r47IpVzPBLXnAMPAVypbSZiZ4Qkf8p/7S/XRG5xp7OKWPPYfJT6metI+IORkR5G8F900+g=="
            crossorigin="anonymous" referrerpolicy="no-referrer"></script>

        {{-- fontawesome --}}
        <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/js/all.min.js"
            integrity="sha512-GWzVrcGlo0TxTRvz9ttioyYJ+Wwk9Ck0G81D+eO63BaqHaJ3YZX9wuqjwgfcV/MrB2PhaVX9DkYVhbFpStnqpQ=="
            crossorigin="anonymous" referrerpolicy="no-referrer"></script>
        <script src="{{ asset('assets/frontend/js/SplitText.min.js') }}"></script>
        <script src="{{ asset('assets/frontend/js/ScrollTrigger.min.js') }}"></script>
        <script src="{{ asset('assets/frontend/js/splitType.js') }}"></script>
        <script src="{{ asset('assets/frontend/js/appear.js') }}"></script>
        <script src="{{ asset('assets/frontend/js/mixitup.js') }}"></script>
        {{-- <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js" integrity="sha512-2ImtlRlf2VVmiGZsjm9bEyhjGW4dU7B6TNwh/hx/iSByxNENtj3WVE6o/9Lj4TJeVXPi4bnOIMXFIJJAeufa0A==" crossorigin="anonymous" referrerpolicy="no-referrer"></script> --}}
        {{-- <script src="https://cdnjs.cloudflare.com/ajax/libs/Swiper/9.1.0/swiper-bundle.min.js" integrity="sha512-sR63/L3Slqn0OWMMafv7gmRGxkYJOcfgdN3jznwea9NYiett6R+cGdZ0t0TRHeH1gZogMyLE1oQpQ0Lc6ULKbg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script> --}}
        <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.2.0/owl.carousel.min.js"
            integrity="sha512-yG5avRhg8AWY1BsP/N//3vL3l74jbsQHivqAXOx7KB3agFQzFbeubQr9zYBinQ8+Iwsebv2s2+muvA9fMw/Ebg=="
            crossorigin="anonymous" referrerpolicy="no-referrer"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.lazy/1.7.11/jquery.lazy.min.js"
            integrity="sha512-eviLb3jW7+OaVLz5N3B5F0hpluwkLb8wTXHOTy0CyNaZM5IlShxX1nEbODak/C0k9UdsrWjqIBKOFY0ELCCArw=="
            crossorigin="anonymous" referrerpolicy="no-referrer"></script>
        @vite('resources/js/frontend/script.js')

        <script>
            $('#client-slider').owlCarousel({
                nav: false,
                loop: true,
                responsiveClass: true,
                responsive: {
                    0: {
                        margin: 8,
                        items: 1,
                    },
                    400: {
                        margin: 12,
                        items: 2,
                    },
                    700: {
                        items: 3,
                        margin: 14,
                    },
                    1200: {
                        items: 4,
                        margin: 16,
                    },
                },
                autoplay: true,
                autoplayTimeout: 5000,
                autoplayHoverPause: true,
                lazyLoad: true,
            });

            const clients = JSON.parse(`@json($clients)`);

            function showClient(id) {
                $('#modalClient').modal('show');
                $('#modalClientLabel').html('');
                $('#modalClientBody').html('');
                const client = clients.find(e => e.id == id);
                if (client) {
                    $('#modalClientLabel').html(client.title);
                    client.projects.forEach(project => {
                        $('#modalClientBody').append(`<h6 class="mb-1 text-white">${project.title}</h6>
					<img src="${project.foto_url}" alt="${project.title}" class="w-100 mb-5">`);
                    });
                }
            }
        </script>
</body>

</html>
