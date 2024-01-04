<?php
$page_attr = (object) [
    'title' => isset($page_attr['title']) ? $page_attr['title'] : '',
    'description' => isset($page_attr['description']) ? $page_attr['description'] : setting_get(set_front('meta.description')),
    'keywords' => isset($page_attr['keywords']) ? $page_attr['keywords'] : setting_get(set_front('meta.keyword')),
    'author' => isset($page_attr['author']) ? $page_attr['author'] : setting_get(set_front('meta.author')),
    'image' => isset($page_attr['image']) ? $page_attr['image'] : asset(setting_get(set_front('meta.image'))),
    'navigation' => isset($page_attr['navigation']) ? $page_attr['navigation'] : false,
    'loader' => isset($page_attr['loader']) ? $page_attr['loader'] : setting_get(set_front('app.preloader')),
    'breadcrumbs' => isset($page_attr['breadcrumbs']) ? (is_array($page_attr['breadcrumbs']) ? $page_attr['breadcrumbs'] : false) : false,
    'url' => isset($page_attr['url']) ? $page_attr['url'] : url(''),
    'type' => isset($page_attr['type']) ? $page_attr['type'] : 'website',
    'plugins' => isset($page_attr['plugins']) ? $page_attr['plugins'] : [],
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
<html lang="{{ app()->getLocale() }}">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}" />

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
    <meta name="theme-color" content="#234F76">
    <meta name="msapplication-TileImage" content="{{ asset('favicon/icon-144x144.png') }}">

    <!-- META DATA -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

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


    <meta name="robots" content="INDEX,FOLLOW">
    <meta name="viewport" content="width=device-width,initial-scale=1,shrink-to-fit=no">
    <link rel="preconnect" href="https://fonts.googleapis.com/">
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&amp;display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/templates/frontend/v2/css/app.min.css') }}">
    <link rel="stylesheet"
        href="{{ asset_admin('plugins/fontawesome-free-5.15.4-web/css/all.min.css', name: 'sash') }}">
    <link rel="stylesheet" href="{{ asset('assets/templates/frontend/v2/css/fontawesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/templates/frontend/v2/css/style.css') }}">
    @foreach (json_decode(setting_get(set_admin('meta_list'), '{}')) as $meta)
        <!-- custom {{ $meta->name }} -->
        {!! $meta->value !!}
    @endforeach

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @yield('stylesheet')

    <style>
        .text-primary {
            color: #234F76 !important;
        }

        .bottom-left-container {
            position: fixed;
            bottom: 60px;
            right: 60px;
            z-index: 998;
        }

        .button-float {
            height: 50px;
            width: 50px;
            background-repeat: no-repeat;
            background-position: center;
            transition: background-color .1s linear;
            -moz-transition: background-color .1s linear;
            -webkit-transition: background-color .1s linear;
            -o-transition: background-color .1s linear;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            border: #FFF 3px solid;
        }


        @media only screen and (max-width: 991px) {
            .bottom-left-container {
                right: 16px;
                bottom: 50px;
            }
        }

        @media only screen and (max-width: 768px) {
            .button-float {
                height: 47px;
                width: 47px;
            }

            .bottom-left-container {
                right: 19px;
                bottom: 20px;
            }
        }

        @media only screen and (max-width: 767px) {
            .button-float {
                height: 45px;
                width: 45px;
            }

            .bottom-left-container {
                right: 17px;
                bottom: 17px;
            }
        }

        .bg-instagram {
            background: #f09433;
            background: -moz-linear-gradient(45deg, #f09433 0%, #e6683c 25%, #dc2743 50%, #cc2366 75%, #bc1888 100%);
            background: -webkit-linear-gradient(45deg, #f09433 0%, #e6683c 25%, #dc2743 50%, #cc2366 75%, #bc1888 100%);
            background: linear-gradient(45deg, #f09433 0%, #e6683c 25%, #dc2743 50%, #cc2366 75%, #bc1888 100%);
            filter: progid:DXImageTransform.Microsoft.gradient(startColorstr='#f09433', endColorstr='#bc1888', GradientType=1);
        }
    </style>
</head>

<body>
    @if ($page_attr->loader)
        <div class="preloader"><button class="vs-btn preloaderCls">Tutup Loading</button>
            <div class="preloader-inner">
                <div class="loader"></div>
            </div>
        </div>
    @endif

    {{-- @include('layouts.frontend.v2.body.header', $compact) --}}
    @include('layouts.frontend.v2.body.header-with-logo', $compact)

    @yield('content')

    @include('layouts.frontend.v2.body.footer', $compact)

    <div class="bottom-left-container">
        <a class="button -green-5 p-20 text-white fw-bold bg-instagram button-float mb-2"
            href="https://www.instagram.com/cempor_disporabdg" target="_blank">
            <i class="fab fa-instagram" style="font-size: 1.5em"></i>
        </a>
        <a class="button -green-5 p-20 text-white fw-bold bg-dark button-float mb-2"
            href="https://www.tiktok.com/@cempordispora" target="_blank">
            <i class="fab fa-tiktok" style="font-size: 1.5em"></i>
        </a>
        <a class="button -green-5 p-20 text-white fw-bold bg-success button-float mb-2"
            href="https://wa.me/{{ settings()->get(set_front('app.no_whatsapp')) }}" target="_blank">
            <i class="fab fa-whatsapp" style="font-size: 1.5em"></i>
        </a>
    </div>

    <a href="#" class="scrollToTop scroll-btn"><i class="far fa-arrow-up"></i></a>
    <script src="{{ asset('assets/templates/frontend/v2/js/vendor/jquery-3.6.0.min.js') }}"></script>
    <script src="{{ asset('assets/templates/frontend/v2/js/app.min.js') }}"></script>
    <script src="{{ asset('assets/templates/frontend/v2/js/main.js') }}"></script>
    <script src="{{ asset_admin('plugins/jquery.lazy-master/jquery.lazy.min.js', name: 'sash') }}"></script>
    <script src="{{ resource_loader('pages/frontend/frontend.js') }}"></script>

    <script>
        $(window).scroll(function() {
            const hasShow = $('.scrollToTop.scroll-btn').hasClass('show');
            if (hasShow) {
                const width = $(document).width();

                let bottom = width <= 991 ? 90 : 130;
                bottom = width <= 767 ? 75 : bottom;
                $('.bottom-left-container').attr('style', `bottom: ${bottom}px;`);
            } else {
                $('.bottom-left-container').attr('style', '');
            }
        });
    </script>
    @yield('javascript')
</body>


</html>
