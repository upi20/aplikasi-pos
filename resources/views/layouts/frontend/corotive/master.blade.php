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

$getSosmed_val = feSocialMedia();
$notifikasi = feTopNotification();
$feKontakLists = feKontakList();
$footerArtikels = \App\Models\Artikel\Artikel::getFooterViewData();

$compact = isset($compact) ? $compact : [];
$compact = array_merge($compact, compact('page_attr_title', 'search_master_key', 'notifikasi', 'page_attr', 'getSosmed_val', 'feKontakLists', 'footerArtikels'));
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
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.0.2/css/bootstrap.min.css" integrity="sha512-usVBAd66/NpVNfBge19gws2j6JZinnca12rAe2l+d+QkLU9fiG02O1X8Q6hepIpr/EYKZvKx/I9WsnujJuOmBA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/2.0/animate.min.css" integrity="sha512-SrqlXkIssa5iyDD06GCvGUpk1d2ebGhGnqI7DwaOwkIKj/k1yy91PdG96w0GoY6rw98MM8HutZbxyfF/aHlrbw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.2.0/assets/owl.carousel.min.css" integrity="sha512-wOFbhKjhJWoAjlnxMK+uNACGNi2xrcTarIBCLpktzzajCOfxCR4AnJcT9mBEiVTFWmthRvQHY23v4OhyY981Lg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/Swiper/9.1.0/swiper-bundle.min.css" integrity="sha512-n/86mxSdfFpsFtq9QYVhRlke9BQ/ZqIaRBe/dboH4l8JwBVitjpCS2HnDfbZnISV5Zq1lKONL/aQDqDQmtY/cA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.2.5/jquery.fancybox.min.css" integrity="sha512-jrDXSF9AvYxucIemk/2r7ntYBCMYWlNwl9D+DeL+3CxpbWC+JEwU3FTGFFLKm62s1ybn9hO5BImk6z0vTV3jdA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.css" integrity="sha512-aOG0c6nPNzGk+5zjwyJaoRUgCdOrfSDhmMID2u4+OIslr0GjpLKo7Xm0Ao3xmpM4T8AmIouRkqwj1nrdVsLKEQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" integrity="sha512-nMNlpuaDPrqlEls3IX/Q56H36qvBASwb3ipuo3MxeWbsQB1881ox0cRv7UPTgBlriqoynt35KjEwgGUeUXIPnw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&amp;display=swap" rel="stylesheet">
	{{-- fontawesome --}}
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
	<link rel="shortcut icon" href="{{asset('favicon.ico')}}" type="image/x-icon">
	<link rel="icon" href="{{asset('favicon.ico')}}" type="image/x-icon">
	
  @vite(['resources/css/frontend/style.css'])
</head>

<body>
	<div class="page-wrapper dark-layout">

		<!-- Cursor Animation -->
		<!-- <div class="circle"></div>
		<div class="circle-follow"></div> -->
		
		<!-- Preloader -->
		<div class="preloader flex-column justify-content-center align-items-center">
			<img src="{{asset('logo.png')}}" alt="Preloader logo">
			<h6>Loading...</h6>
		</div>
		
		<!-- Main Header-->
		<header class="main-header header-style-one">
			<div class="">
				<!-- Main box -->
				<div class="main-box">
					<div class="logo-box">
						<div class="logo">
							<a href="{{url('')}}">
								<img src="{{asset('silhouette-x logo putih.png')}}" alt="" title="Tronis">
							</a>
						</div>
					</div>
					
					<!--Nav Box-->
					<div class="nav-outer">
						<nav class="nav main-menu">
							<ul class="navigation">
								<li class="current nav-menu-item">
									<a href="#home" class="scroll-to-target" data-name="home" data-name="home" data-target="#home">Home</a>
								</li>
								<li class="nav-menu-item">
									<a href="#aobut-us" class="scroll-to-target" data-offset="-70" data-name="aobut-us" data-target="#aobut-us">About Us</a>
								</li>
								<li class="nav-menu-item">
									<a href="javascript:void(0)" class="scroll-to-target" data-offset="-70" data-name="" data-target="">Services</a>
								</li>
								<li class="nav-menu-item">
									<a href="javascript:void(0)" class="scroll-to-target" data-offset="-70" data-name="" data-target="">Client</a>
								</li>
								<li class="nav-menu-item">
									<a href="#article" class="scroll-to-target" data-offset="-60" data-name="article" data-target="#article">Article</a>
								</li>
								<li class="nav-menu-item">
									<a href="#contact-us" class="scroll-to-target" data-offset="-140" data-name="contact-us" data-target="#contact-us">Contact us</a>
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
							<a href="{{url('')}}">
								<img src="{{asset('silhouette-x logo putih.png')}}" alt="" title="">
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
				<button class="close-search"><span class="fa fa-close"></span></button>
			
				<div class="search-inner">
					<form method="post" action="https://html.kodesolution.com/2023/crotive-html/index.html">
						<div class="form-group">
							<input type="search" name="search-field" value="" placeholder="Search..." required="">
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
							<a href="{{url('')}}" title="">
								<img src="{{asset('silhouette-x logo putih.png')}}" alt="" title="">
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
					<div class="nav-logo"><a href="{{url('')}}">
						<img src="{{asset('silhouette-x logo putih.png')}}" alt="" title=""></a>
					</div>
					<div class="close-btn"><i class="icon fa fa-times"></i></div>
				</div>

				<div class="text-box">
					<h4 class="title">Innovative Tech Solutions Partner</h4>
					<div class="text">Sed ut perspiciatis unde omnis natus error voluptatem santium doloremque laudantium, totam rem aperiam, eaque ipsa quae ab nllo inventore veritatis quasi architecto beatae vitae</div>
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
					<span class="sub-title wow fadeInUp text-warning" data-wow-delay="1500ms" id="sub-title">Bringing Your Ideas to Life <br>Beyond Expectations</span>
				</div>
				<div class="image-box custom">
					<figure class="image-banner-figure image wow fadeIn" data-wow-delay="600ms">
						<!-- sm -->
						<img class="image-banner d-block md-none" src="{{asset('assets/frontend/images/main-slider/1.jpg')}}" alt="Hero Small">
						<!-- md -->
						<img class="image-banner d-none md-block lg-none" src="{{asset('assets/frontend/images/main-slider/1.jpg')}}" alt="Hero Medium">
						<!-- lg -->
						<img class="image-banner d-none md-none lg-block xl-none" src="{{asset('assets/frontend/images/main-slider/1.jpg')}}" alt="Hero Large">
						<!-- xl -->
						<img class="image-banner d-none md-none lg-none xl-block xxl-none" src="{{asset('assets/frontend/images/main-slider/1.jpg')}}" alt="Hero Extra large">
						<!-- xl -->
						<img class="image-banner d-none md-none lg-none xl-none xxl-block" src="{{asset('assets/frontend/images/main-slider/1.jpg')}}" alt="Hero Extra extra large">
					</figure>
				</div>
			</div>
		</section>
		<!-- End Banner Section -->

		<!-- About Section -->
		<section class="about-section" id="aobut-us">
			<div class="auto-container">
				<div class="row">
					<div class="content-column col-lg-6 col-md-12 col-sm-12 order-2 wow fadeInRight" data-wow-delay="600ms">
						<div class="sec-title">
							<h2 class="letters-slide-up text-split">About <span class="color2">Us</span></h2>
							<h6 class="title">
								Starting from a common vision, mission and activities as event workers, SILHOUETTE/X was formed as a forum to optimize communication, creativity, totality and work professionalism. Therefore, we can realize the vision and mission of becoming a reliable and trusted partner by always looking for new innovations and upholding professionalism in carrying out your trust.
							</h6>
							<span class="icon icon-arrow-down-2"></span>
							<span class="icon-star2"></span>
						</div>
					</div>

					<!-- Image Column -->
					<div class="image-column col-lg-6 col-md-12 col-sm-12">
						<div class="inner-column wow fadeInLeft">
							<figure class="image overlay-anim wow fadeInUp"><img src="{{asset('assets/frontend/images/resource/about-1.jpg')}}" alt=""></figure>
							<figure class="image-2 wow zoom-in"><img src="{{asset('logo.png')}}" alt=""></figure>
						</div>
					</div>
				</div>
			</div>
		</section>
		<!--Emd About Section -->

		<!-- Services Section Two -->
		<section class="services-section-two pt-0">
			<div class="auto-container">
				<div class="sec-title">
					<div class="row">
						<div class="col-lg-6 col-md-6">
							<h2 class="words-rotate-in text-split">Our <span class="color1">Services</span></h2>
						</div>
						<div class="col-lg-6 col-md-6 d-flex justify-content-end">
							<div class="text">Infinite Possibilities, <br> Impeccable Events: <br>Trust Us for Perfection.</div>
						</div>
					</div>
				</div>
				
				<!-- service Block Two -->
				<div class="service-block-two wow fadeInUp">
					<div class="inner-box">
						<div class="image-box">
							<figure class="image"><a href="page-service-details.html"><img src="{{asset('assets/frontend/images/resource/service2-1.jpg')}}" alt=""></a></figure>
						</div>
						<div class="content-box">
							<h4 class="title"><a href="page-service-details.html">Live Concert</a></h4>
							<div class="text">
								We bring you the live concert creative concept and execution that also can bring new experience for your targeted audience.
							</div>
						</div>
						<div class="icon-box">
							<i class="icon flaticon-pack"></i>
						</div>
					</div>
				</div>

				<!-- Service Block Two -->
				<div class="service-block-two wow fadeInUp">
					<div class="inner-box">
						<div class="image-box">
							<figure class="image"><a href="page-service-details.html"><img src="{{asset('assets/frontend/images/resource/service2-1.jpg')}}" alt=""></a></figure>
						</div>
						<div class="content-box">
							<h4 class="title"><a href="page-service-details.html">Exhibition</a></h4>
							<div class="text">
								We create a unique public display, regarding to your objectives.
							</div>
						</div>
						<div class="icon-box">
							<i class="icon flaticon-open-box"></i>
						</div>
					</div>
				</div>

				
				<div class="service-block-two wow fadeInUp">
					<div class="inner-box">
						<div class="image-box">
							<figure class="image"><a href="page-service-details.html"><img src="{{asset('assets/frontend/images/resource/service2-1.jpg')}}" alt=""></a></figure>
						</div>
						<div class="content-box">
							<h4 class="title"><a href="page-service-details.html">Gathering</a></h4>
							<div class="text">
								We bring the creative gathering concept and take a deep look about your company value to make it fit with the gathering activity.
							</div>
						</div>
						<div class="icon-box">
							<i class="icon flaticon-in-stock"></i>
						</div>
					</div>
				</div>

				<!-- Service Block Two -->
				<div class="service-block-two wow fadeInUp">
					<div class="inner-box">
						<div class="image-box">
							<figure class="image"><a href="page-service-details.html"><img src="{{asset('assets/frontend/images/resource/service2-1.jpg')}}" alt=""></a></figure>
						</div>
						<div class="content-box">
							<h4 class="title"><a href="page-service-details.html">Manpower Services</a></h4>
							<div class="text">
								We provide you the best team to handle your event
							</div>
						</div>
						<div class="icon-box">
							<i class="icon flaticon-open-box"></i>
						</div>
					</div>
				</div>
			</div>
		</section>
		<!--End Project Section Two -->

		<!-- Services Section Four-->
		<section class="services-section-four">
			<div class="auto-container">
				<div class="sec-title">
					<div class="row">
						<div class="col-xl-7">
							<h1 class="letters-slide-up text-split wow fadeInUp">Our services<br>Solution</h1>
						</div>
						<div class="col-xl-5 wow fadeInUp">
							<span class="icon icon-arrow-down-2"></span>
							<div class="text">Lorem ipsum dolor sit amet, consectetuer adipiscing elit sed diam nonummy nibh euismod
								tincidunt ut laoreet dolore magna aliquam erat volutpat.</div>
						</div>
					</div>
				</div>

				<div class="outer-box">
					<div class="row">
						<!-- Service Block four -->
						<div class="service-block-four col-xl-3 col-lg-6 col-md-6 col-sm-12 wow fadeInUp">
							<div class="inner-box">
								<figure class="image"><img src="{{asset('assets/frontend/images/resource/service4-1.jpg')}}" alt=""></figure>
								<span class="letter">W</span>
								<div class="content">
									<span class="letter">W</span>
									<h4 class="title"><a href="page-service-details.html">Website <br>development</a></h4>
									<div class="text">Lorem ipsum dolor sit amet, do consectetur adipiscing.</div>
									<a href="page-service-details.html" class="read-more"><i class="icon-arrow-down"></i></a>
								</div>
							</div>
						</div>

						<!-- Service Block four -->
						<div class="service-block-four col-xl-3 col-lg-6 col-md-6 col-sm-12 wow fadeInUp" data-wow-delay="300ms">
							<div class="inner-box">
								<figure class="image"><img src="{{asset('assets/frontend/images/resource/service4-2.jpg')}}" alt=""></figure>
								<span class="letter">G</span>
								<div class="content">
									<span class="letter">G</span>
									<h4 class="title"><a href="page-service-details.html">Graphic <br>designing</a></h4>
									<div class="text">Lorem ipsum dolor sit amet, do consectetur adipiscing.</div>
									<a href="page-service-details.html" class="read-more"><i class="icon-arrow-down"></i></a>
								</div>
							</div>
						</div>

						<!-- Service Block four -->
						<div class="service-block-four col-xl-3 col-lg-6 col-md-6 col-sm-12 wow fadeInUp" data-wow-delay="600ms">
							<div class="inner-box">
								<figure class="image"><img src="{{asset('assets/frontend/images/resource/service4-3.jpg')}}" alt=""></figure>
								<span class="letter">M</span>
								<div class="content">
									<span class="letter">M</span>
									<h4 class="title"><a href="page-service-details.html">Mobile <br>application</a></h4>
									<div class="text">Lorem ipsum dolor sit amet, do consectetur adipiscing.</div>
									<a href="page-service-details.html" class="read-more"><i class="icon-arrow-down"></i></a>
								</div>
							</div>
						</div>

						<!-- Service Block four -->
						<div class="service-block-four col-xl-3 col-lg-6 col-md-6 col-sm-12 wow fadeInUp" data-wow-delay="900ms">
							<div class="inner-box">
								<figure class="image"><img src="{{asset('assets/frontend/images/resource/service4-4.jpg')}}" alt=""></figure>
								<span class="letter">M</span>
								<div class="content">
									<span class="letter">D</span>
									<h4 class="title"><a href="page-service-details.html">designing <br> Branding</a></h4>
									<div class="text">Lorem ipsum dolor sit amet, do consectetur adipiscing.</div>
									<a href="page-service-details.html" class="read-more"><i class="icon-arrow-down"></i></a>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>
		<!-- End Services Section-->

		<!-- Awards Section -->
		<section class="awards-section style-two pt-0">
			<div class="bg bg-pattern-13"></div>
			<!-- Marquee -->
			<div class="marquee">
				<div class="marquee-group">
					<div class="text">awards <span class="color1">&amp;</span> achievements </div> &nbsp;
				</div>
				<div aria-hidden="true" class="marquee-group">
					<div class="text">awards <span class="color1">&amp;</span> achievements </div> &nbsp;
				</div>
			</div>

			<div class="auto-container">
				<div class="row">
					<!-- Umage column -->
					<div class="image-column col-lg-5 col-md-12 col-sm-12">
						<div class="inner-column">
							<div class="text">Duis aute lorem ipsum is simply free text available in the market reprehen.</div>
							<figure class="image"><img src="{{asset('assets/frontend/images/resource/award.png')}}" alt=""></figure>
							<span class="circles"></span>
						</div>
					</div>

					<!-- Content column -->
					<div class="content-column col-lg-7 col-md-12 col-sm-12">
						<div class="inner-column">
							<ul class="awards-list">
								<li class="award-block">
									<span class="count">x2</span>
									<h6 class="title">Awwwards Interior <br>Excellence</h6>
									<span class="date">2018</span>
									<a href="#" class="plus-icon"><i class="fal fa-plus"></i></a>
								</li>

								<li class="award-block">
									<span class="count">x2</span>
									<h6 class="title">FWA, <br>Site of the Day</h6>
									<span class="date">2019</span>
									<a href="#" class="plus-icon"><i class="fal fa-plus"></i></a>
								</li>

								<li class="award-block">
									<span class="count">x2</span>
									<h6 class="title">Creative Agencies<br>Worldwide</h6>
									<span class="date">2020</span>
									<a href="#" class="plus-icon"><i class="fal fa-plus"></i></a>
								</li>

								<li class="award-block">
									<span class="count">x2</span>
									<h6 class="title">Awesome <br>business models</h6>
									<span class="date">2022</span>
									<a href="#" class="plus-icon"><i class="fal fa-plus"></i></a>
								</li>
							</ul>
						</div>
					</div>
				</div>
			</div>
		</section>
		<!--End Awards Section -->

		<!-- Project Section Three -->
		<section class="project-section-three">
			<span class="devider"></span>
			<div class="auto-container">
				<div class="sec-title">
					<div class="row">
						<div class="col-xl-7">
							<h1 class="letters-slide-up text-split">Our selected projects</h1>
						</div>
						<div class="col-xl-5">
							<span class="icon icon-arrow-down-2"></span>
							<div class="text">Lorem ipsum dolor sit amet, consectetuer adipiscing elit sed diam nonummy nibh euismod
								tincidunt ut laoreet dolore magna aliquam erat volutpat.</div>
						</div>
					</div>
				</div>
			</div>

			<div class="outer-box">
				<!-- Swiper -->
				<div class="row g-0">

					<!-- Project Block Three-->
					<div class="project-block-three col-xl-3 col-lg-6 col-md-6 col-sm-12">
						<div class="inner-box">
							<div class="image-box">
								<figure class="image"><a href="#"><img src="{{asset('assets/frontend/images/resource/project3-1.jpg')}}" alt=""></a></figure>
								<div class="overlay-content">
									<span class="cat">graphic design</span>
									<h3 class="title"><a href="page-project-details.html">Modern Villa</a></h3>
								</div>
							</div>
						</div>
					</div>

					<!-- Project Block Three-->
					<div class="project-block-three col-xl-3 col-lg-6 col-md-6 col-sm-12">
						<div class="inner-box">
							<div class="image-box">
								<figure class="image"><a href="#"><img src="{{asset('assets/frontend/images/resource/project3-2.jpg')}}" alt=""></a></figure>
								<div class="overlay-content">
									<span class="cat">graphic design</span>
									<h3 class="title"><a href="page-project-details.html">Modern Villa</a></h3>
								</div>
							</div>
						</div>
					</div>

					<!-- Project Block Three-->
					<div class="project-block-three col-xl-6 col-lg-12 col-md-12 col-sm-12">
						<div class="inner-box">
							<div class="image-box">
								<figure class="image"><a href="#"><img src="{{asset('assets/frontend/images/resource/project3-3.jpg')}}" alt=""></a></figure>
								<div class="overlay-content">
									<span class="cat">graphic design</span>
									<h3 class="title"><a href="page-project-details.html">Modern Villa</a></h3>
								</div>
							</div>
						</div>
					</div>

					<!-- Project Block Three-->
					<div class="project-block-three col-xl-6 col-lg-12 col-md-12 col-sm-12">
						<div class="inner-box">
							<div class="image-box">
								<figure class="image"><a href="#"><img src="{{asset('assets/frontend/images/resource/project3-4.jpg')}}" alt=""></a></figure>
								<div class="overlay-content">
									<span class="cat">graphic design</span>
									<h3 class="title"><a href="page-project-details.html">Modern Villa</a></h3>
								</div>
							</div>
						</div>
					</div>

					<!-- Project Block Three-->
					<div class="project-block-three col-xl-3 col-lg-6 col-md-6 col-sm-12">
						<div class="inner-box">
							<div class="image-box">
								<figure class="image"><a href="#"><img src="{{asset('assets/frontend/images/resource/project3-5.jpg')}}" alt=""></a></figure>
								<div class="overlay-content">
									<span class="cat">graphic design</span>
									<h3 class="title"><a href="page-project-details.html">Modern Villa</a></h3>
								</div>
							</div>
						</div>
					</div>

					<!-- Project Block Three-->
					<div class="project-block-three col-xl-3 col-lg-6 col-md-6 col-sm-12">
						<div class="inner-box">
							<div class="image-box">
								<figure class="image"><a href="#"><img src="{{asset('assets/frontend/images/resource/project3-6.jpg')}}" alt=""></a></figure>
								<div class="overlay-content">
									<span class="cat">graphic design</span>
									<h3 class="title"><a href="page-project-details.html">Modern Villa</a></h3>
								</div>
							</div>
						</div>
					</div>

				</div>
			</div>
		</section>
		<!--End Project Section Three -->

		<!-- Team Section -->
		<section class="team-section style-two">
			<div class="bg bg-pattern-14"></div>
			<div class="auto-container">
				<div class="sec-title">
					<span class="icon-arrow-down-3"></span>
					<span class="icon icon-star2"></span>
					<h1>
						<span class="line-1">Expert</span>
						<span class="line-2">People</span>
					</h1>
					<div class="text">Duis aute lorem ipsum is simply free text available in biggest agencies and brands because
						they trust our expertise the market reprehen.</div>
				</div>


				<div class="outer-box">
					<div class="row">
						<!-- Team block -->
						<div class="team-block col-lg-3 col-md-6 col-sm-12 wow fadeInUp">
							<div class="inner-box">
								<div class="image-box">
									<figure class="image"><a href="page-team-details.html"><img src="{{asset('assets/frontend/images/resource/team-1.jpg')}}" alt=""></a></figure>
									<div class="social-links">
										<a href="#"><i class="fab fa-twitter"></i></a>
										<a href="#"><i class="fab fa-facebook"></i></a>
										<a href="#"><i class="fab fa-pinterest-p"></i></a>
										<a href="#"><i class="fab fa-instagram"></i></a>
									</div>
									<span class="share-icon fa fa-share-alt"></span>
									<a href="mailto:company@mail.com" class="mail-icon"><i class="fa fa-envelope"></i></a>
								</div>
								<div class="info-box">
									<h6 class="name"><a href="page-team-details.html">Mike Hardson</a></h6>
									<span class="designation">Designer</span>
								</div>
							</div>
						</div>

						<!-- Team block -->
						<div class="team-block col-lg-3 col-md-6 col-sm-12 wow fadeInUp" data-wow-delay="400ms">
							<div class="inner-box">
								<div class="image-box">
									<figure class="image"><a href="page-team-details.html"><img src="{{asset('assets/frontend/images/resource/team-2.jpg')}}"
												alt=""></a></figure>
									<div class="social-links">
										<a href="#"><i class="fab fa-twitter"></i></a>
										<a href="#"><i class="fab fa-facebook"></i></a>
										<a href="#"><i class="fab fa-pinterest-p"></i></a>
										<a href="#"><i class="fab fa-instagram"></i></a>
									</div>
									<span class="share-icon fa fa-share-alt"></span>
									<a href="mailto:company@mail.com" class="mail-icon"><i class="fa fa-envelope"></i></a>
								</div>
								<div class="info-box">
									<h6 class="name"><a href="page-team-details.html">Sarah albert</a></h6>
									<span class="designation">Designer</span>
								</div>
							</div>
						</div>

						<!-- Team block -->
						<div class="team-block col-lg-3 col-md-6 col-sm-12 wow fadeInUp" data-wow-delay="800ms">
							<div class="inner-box">
								<div class="image-box">
									<figure class="image"><a href="page-team-details.html"><img src="{{asset('assets/frontend/images/resource/team-3.jpg')}}"
												alt=""></a></figure>
									<div class="social-links">
										<a href="#"><i class="fab fa-twitter"></i></a>
										<a href="#"><i class="fab fa-facebook"></i></a>
										<a href="#"><i class="fab fa-pinterest-p"></i></a>
										<a href="#"><i class="fab fa-instagram"></i></a>
									</div>
									<span class="share-icon fa fa-share-alt"></span>
									<a href="mailto:company@mail.com" class="mail-icon"><i class="fa fa-envelope"></i></a>
								</div>
								<div class="info-box">
									<h6 class="name"><a href="page-team-details.html">michale smith</a></h6>
									<span class="designation">Designer</span>
								</div>
							</div>
						</div>

						<!-- Team block -->
						<div class="team-block col-lg-3 col-md-6 col-sm-12 wow fadeInUp" data-wow-delay="1200ms">
							<div class="inner-box">
								<div class="image-box">
									<figure class="image"><a href="page-team-details.html"><img src="{{asset('assets/frontend/images/resource/team-4.jpg')}}"
												alt=""></a></figure>
									<div class="social-links">
										<a href="#"><i class="fab fa-twitter"></i></a>
										<a href="#"><i class="fab fa-facebook"></i></a>
										<a href="#"><i class="fab fa-pinterest-p"></i></a>
										<a href="#"><i class="fab fa-instagram"></i></a>
									</div>
									<span class="share-icon fa fa-share-alt"></span>
									<a href="mailto:company@mail.com" class="mail-icon"><i class="fa fa-envelope"></i></a>
								</div>
								<div class="info-box">
									<h6 class="name"><a href="page-team-details.html">Aleesha brown</a></h6>
									<span class="designation">Designer</span>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>
		<!-- End Team Section -->

		<!-- Pricing Sectioin Two -->
		<section class="pricing-section-two">
			<hr class="devider">
			<div class="bg bg-pattern-6"></div>

			<div class="auto-container">
				<div class="sec-title">
					<div class="row">
						<div class="col-xl-7">
							<h1 class="letters-slide-up text-split">Our Pricing <br>Plans</h1>
						</div>
						<div class="col-xl-5">
							<span class="icon icon-arrow-down-2 mt-0"></span>
							<div class="text">Lorem ipsum dolor sit amet, consectetuer adipiscing elit sed diam nonummy nibh euismod
								tincidunt ut laoreet dolore magna aliquam erat volutpat.</div>
						</div>
					</div>
				</div>

				<div class="row">
					<!-- Pricing block Two -->
					<div class="pricing-block-two col-lg-4 col-md-6 col-sm-12">
						<div class="inner-box">
							<div class="price-box">
								<div class="price"><sup>$</sup>69</div>
								<span class="duration"> / Monthly</span>
							</div>
							<h6 class="title">Small Business</h6>
							<div class="features-box">
								<ul class="features">
									<li>3D Visualization</li>
									<li>Planning Solution</li>
									<li>Selection of Materials</li>
									<li>10 Construction Drawings</li>
								</ul>
							</div>
							<div class="btn-box">
								<a href="page-pricing.html" class="theme-btn btn-style-two"><span class="btn-title">Select
										Now</span></a>
							</div>
						</div>
					</div>

					<!-- Pricing block Two -->
					<div class="pricing-block-two tagged col-lg-4 col-md-6 col-sm-12" data-wow-delay="300ms">
						<div class="inner-box">
							<div class="price-box">
								<div class="price"><sup>$</sup>89</div>
								<span class="duration">Monthly</span>
							</div>
							<h6 class="title">Large Business</h6>
							<div class="features-box">
								<ul class="features">
									<li>3D Visualization</li>
									<li>Planning Solution</li>
									<li>Selection of Materials</li>
									<li>10 Construction Drawings</li>
								</ul>
							</div>
							<div class="btn-box">
								<a href="page-pricing.html" class="theme-btn btn-style-two"><span class="btn-title">Select
										Now</span></a>
							</div>
						</div>
					</div>

					<!-- Pricing block Two -->
					<div class="pricing-block-two col-lg-4 col-md-6 col-sm-12" data-wow-delay="900ms">
						<div class="inner-box">
							<div class="price-box">
								<div class="price"><sup>$</sup>79</div>
								<span class="duration">Monthly</span>
							</div>
							<h6 class="title">Medium Business</h6>
							<div class="features-box">
								<ul class="features">
									<li>3D Visualization</li>
									<li>Planning Solution</li>
									<li>Selection of Materials</li>
									<li>10 Construction Drawings</li>
								</ul>
							</div>
							<div class="btn-box">
								<a href="page-pricing.html" class="theme-btn btn-style-two"><span class="btn-title">Select
										Now</span></a>
							</div>
						</div>
					</div>
				</div>

			</div>
		</section>
		<!-- End Pricing Section Two -->

		<!-- Clients Section -->
		<section class="clients-section">
			<div class="auto-container">
				<!-- Sponsors Outer -->
				<div class="sponsors-outer">
					<div class="text">1K+ Brands Trust Us</div>
					<!--clients carousel-->
					<ul class="clients-carousel owl-carousel owl-theme">
						<li class="client-block"> <a href="#"><img src="{{asset('assets/frontend/images/clients/1.png')}}" alt=""></a></li>
						<li class="client-block"> <a href="#"><img src="{{asset('assets/frontend/images/clients/2.png')}}" alt=""></a></li>
						<li class="client-block"> <a href="#"><img src="{{asset('assets/frontend/images/clients/3.png')}}" alt=""></a></li>
						<li class="client-block"> <a href="#"><img src="{{asset('assets/frontend/images/clients/4.png')}}" alt=""></a></li>
						<li class="client-block"> <a href="#"><img src="{{asset('assets/frontend/images/clients/5.png')}}" alt=""></a></li>
					</ul>
				</div>
			</div>
		</section>
		<!--End Clients Section -->

		<!-- Video Section -->
		<section class="video-section style-two">
			<div class="bg bg-image" style="background-image: url({{asset('assets/frontend/images/background/2.jpg')}})"></div>
			<div class="auto-container">
				<div class="play-btn-box">
					<a href="https://www.youtube.com/watch?v=Fvae8nxzVz4" class="play-btn" data-fancybox="gallery"
						data-caption="">
						<i class="icon fa fa-play" aria-hidden="true"></i>
						<span class="circle-text"><img src="{{asset('assets/frontend/images/icons/circle-text.png')}}" alt=""></span>
					</a>
				</div>
			</div>
		</section>
		<!--Emd Video Section -->

		<!-- Marquee Section -->
		<div class="marquee-section style-two">
			<div class="marquee">
				<div class="marquee-group">
					<div class="text">*Transofrm ideas into reality</div>
					<div class="text">*INSPIRED WITH CREATIVITY</div>
					<div class="text">*Design & development craft</div>
					<div class="text">*unlock the potential</div>
					<div class="text">*crafting emotional designs</div>
				</div>

				<div aria-hidden="true" class="marquee-group">
					<div class="text">*Transofrm ideas into reality</div>
					<div class="text">*INSPIRED WITH CREATIVITY</div>
					<div class="text">*Design & development craft</div>
					<div class="text">*unlock the potential</div>
					<div class="text">*crafting emotional designs</div>
				</div>
			</div>
		</div>
		<!-- End Marquee Section -->

		<!-- News Section -->
		<section class="news-section style-two" id="article">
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
								<figure class="image"><a href="news-details.html"><img src="{{asset('assets/frontend/images/resource/news-1.jpg')}}" alt=""></a>
								</figure>
								<span class="date">30 Mar, 2023</span>
							</div>
							<div class="content-box">
								<h5 class="title"><a href="news-details.html">Discover 10 Ways to Solve Website Problems</a></h5>
							</div>
						</div>
					</div>

					<!-- News Block -->
					<div class="news-block col-lg-4 col-md-6 col-sm-12 wow fadeInUp" data-wow-delay="300ms">
						<div class="inner-box">
							<div class="image-box">
								<figure class="image"><a href="news-details.html"><img src="{{asset('assets/frontend/images/resource/news-2.jpg')}}" alt=""></a>
								</figure>
								<span class="date">30 Mar, 2023</span>
							</div>
							<div class="content-box">
								<h5 class="title"><a href="news-details.html">Discover 10 Ways to Solve Website Problems</a></h5>
							</div>
						</div>
					</div>
					<div class="news-block col-lg-4 col-md-6 col-sm-12 wow fadeInUp" data-wow-delay="300ms">
						<div class="inner-box">
							<div class="image-box">
								<figure class="image"><a href="news-details.html"><img src="{{asset('assets/frontend/images/resource/news-2.jpg')}}" alt=""></a>
								</figure>
								<span class="date">30 Mar, 2023</span>
							</div>
							<div class="content-box">
								<h5 class="title"><a href="news-details.html">Discover 10 Ways to Solve Website Problems</a></h5>
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>
		<!--End News Section -->

		<!-- Call To Action -->
		<section class="call-to-action pt-0" id="contact-us">
			<div class="bg bg-pattern-5"></div>
			<div class="auto-container">
				<div class="outer-box">
					<div class="sec-title text-center">
						<h2 class="letters-slide-up text-split">Let's make something <br>great together!</h2>
						<span class="icon-star2"></span>
					</div>
					<a href="https://wa.me/+6281388993637" target="_blank" class="contact-us-two wow fadeInUp" data-wow-delay="300ms">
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
									<a href="{{url('')}}">
										<img class="logo-jes" src="{{asset('assets/jes-logo.png')}}" alt="Logo JES">
									</a>
									PT. Jabat Erat<br> Selamanya. <span class="arrow-icon"><img src="{{asset('assets/frontend/images/icons/arrow-icon.png')}}" alt=""></span>
								</h1>
								<ul class="social-icon-two">
									<li><a href="#"><i class="fab fa-twitter"></i></a></li>
									<li><a href="#"><i class="fab fa-facebook"></i></a></li>
									<li><a href="#"><i class="fab fa-pinterest"></i></a></li>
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
										</ul>
									</div>
								</div>

								<div class="col-lg-6 col-md-6">
									<div class="footer-widget">
										<h6 class="widget-title">Contact Us</h6>
										<ul class="user-links">
											<li><a href="mailto:jabateratselamanya@gmail.com">jabateratselamanya@gmail.com</a></li>
											<li><a href="https://wa.me/+6281388993637" target="_blank">Andri +62 813-8899-3637</a></li>
											<li><a href="https://wa.me/+628112222046" target="_blank">Fangga +62 811-2222-046</a></li>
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
	<!-- Scroll To Top -->
	<div class="scroll-to-top scroll-to-target" data-target="html"><span class="fa fa-angle-up"></span></div>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/2.9.2/umd/popper.min.js" integrity="sha512-2rNj2KJ+D8s1ceNasTIex6z4HWyOnEYLVC3FigGOmyQCZc2eBXKgOxQmo3oKLHyfcj53uz4QMsRCWNbLd32Q1g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.0.2/js/bootstrap.min.js" integrity="sha512-a6ctI6w1kg3J4dSjknHj3aWLEbjitAXAjLDRUxo2wyYmDFRcz2RJuQr5M3Kt8O/TtUSp8n2rAyaXYy1sjoKmrQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.2.5/jquery.fancybox.min.js" integrity="sha512-GtU3C24wUoqw9549QI/9K3/JVLHIVqdwdDVkEkaX8umZS7TGEaBFUSBJe6tU6/VAc20z9BkYN3Yw2Jov7pUrqQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js" integrity="sha512-uto9mlQzrs59VwILcLiRYeLKPPbS/bT71da/OEBYEwcdNUk8jYIy+D176RYoop1Da+f9mvkYrmj5MCLZWEtQuA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.11.2/gsap.min.js" integrity="sha512-gsEItzcNkWxfxHjr4BaEZAd9YuRWYjxnj7c/yukcZ0/nWehUb5TjJNyyv1ApCU2DFH/qgw+stFZHPOKnoQnIuQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/wow/1.1.2/wow.min.js" integrity="sha512-Eak/29OTpb36LLo2r47IpVzPBLXnAMPAVypbSZiZ4Qkf8p/7S/XRG5xp7OKWPPYfJT6metI+IORkR5G8F900+g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

	{{-- fontawesome --}}
	<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/js/all.min.js" integrity="sha512-GWzVrcGlo0TxTRvz9ttioyYJ+Wwk9Ck0G81D+eO63BaqHaJ3YZX9wuqjwgfcV/MrB2PhaVX9DkYVhbFpStnqpQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
  <script src="{{asset('assets/frontend/js/SplitText.min.js')}}"></script>
  <script src="{{asset('assets/frontend/js/ScrollTrigger.min.js')}}"></script>
  <script src="{{asset('assets/frontend/js/splitType.js')}}"></script>
  <script src="{{asset('assets/frontend/js/appear.js')}}"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js" integrity="sha512-2ImtlRlf2VVmiGZsjm9bEyhjGW4dU7B6TNwh/hx/iSByxNENtj3WVE6o/9Lj4TJeVXPi4bnOIMXFIJJAeufa0A==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/Swiper/9.1.0/swiper-bundle.min.js" integrity="sha512-sR63/L3Slqn0OWMMafv7gmRGxkYJOcfgdN3jznwea9NYiett6R+cGdZ0t0TRHeH1gZogMyLE1oQpQ0Lc6ULKbg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.2.0/owl.carousel.min.js" integrity="sha512-yG5avRhg8AWY1BsP/N//3vL3l74jbsQHivqAXOx7KB3agFQzFbeubQr9zYBinQ8+Iwsebv2s2+muvA9fMw/Ebg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
	@vite('resources/js/frontend/script.js')
</body>

</html>