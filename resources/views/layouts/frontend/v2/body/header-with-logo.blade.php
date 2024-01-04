<div class="vs-menu-wrapper">
    <div class="vs-menu-area text-center">
        <button class="vs-menu-toggle"><i class="fal fa-times"></i></button>
        <div class="mobile-logo">
            <a href="{{ url('') }}">
                <img src="{{ asset(setting_get(set_front('app.foto_dark_landscape_mode'))) }}" alt="Logo">
            </a>
        </div>

        {{-- menu mobile --}}
        <div class="vs-mobile-menu">
            <ul>
                {!! navbar_menu_front_v2_mobile($page_attr->navigation) !!}
                <li><a href="{{ route('login') }}">Masuk</a></li>
            </ul>
        </div>

    </div>
</div>

@foreach ($notifikasi ?? [] as $v)
    <div class="alert alert-primary alert-dismissible fade show border-0" role="alert" style="border-radius: 0">
        <span class="alert-inner--text">
            {{ $v->deskripsi }}
            @if ($v->link)
                <a href="{{ $v->link }}" class="fw-bold">{{ $v->link_nama }}</a>
            @endif
        </span>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">x</span>
        </button>
    </div>
@endforeach

<div class="popup-search-box d-none d-lg-block"><button class="searchClose"><i class="fal fa-times"></i></button>
    <form action="#"><input type="text" class="border-theme" placeholder="What are you looking for">
        <button type="submit"><i class="fal fa-search"></i></button>
    </form>
</div>

<header class="vs-header header-layout1">
    <div class="header-top">
        <div class="container">
            <div class="d-flex align-items-center justify-content-between">

                <div class="header-social ms-0">
                    <img src="{{ asset('upload/instansi/dispora.webp') }}" alt="Logo Dispora" style="height: 35px">
                    {{-- <img src="{{ asset('upload/instansi/gedor.webp') }}" alt="Logo Gedor" style="height: 35px"> --}}
                </div>

                <div class="py-3">
                    @if (!auth()->check())
                        <a class="user-login {{ request()->routeIs('login') ? 'text-primary' : '' }}"
                            href="{{ route('login') }}">
                            <i class="fas fa-user-circle {{ request()->routeIs('login') ? 'text-primary' : '' }}"></i>
                            Masuk
                        </a>
                    @else
                        <a class="user-login" href="{{ route('dashboard') }}">
                            <i class="fas fa-user-circle"></i> {{ auth()->user()->name }}
                        </a>
                    @endif
                </div>

            </div>
        </div>
    </div>

    <div class="sticky-wrapper">
        <div class="sticky-active">
            <div class="container position-relative z-index-common">
                <div class="row align-items-center justify-content-between">
                    <div class="col-auto">
                        <div class="vs-logo">
                            <a href="{{ url('') }}">
                                <img src="{{ asset(setting_get(set_front('app.foto_dark_landscape_mode'))) }}"
                                    alt="logo">
                            </a>
                        </div>
                    </div>
                    <div class="col text-end text-xl-center">

                        {{-- menu desktop --}}
                        <nav class="main-menu menu-style1 d-none d-lg-block">
                            <ul>
                                {!! navbar_menu_front_v2_desktop($page_attr->navigation) !!}
                            </ul>
                        </nav>
                        <button class="vs-menu-toggle d-inline-block d-lg-none"><i class="fal fa-bars"></i>
                        </button>
                    </div>
                    <div class="col-auto d-none d-xl-block">
                        <div class="header-btns">
                            <button type="button" class="searchBoxTggler"><i class="far fa-search"></i></button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
