@if (count($notifikasi))
    <div class="mt-95"></div>
@endif
@foreach ($notifikasi ?? [] as $v)
    <div class="alert alert-primary alert-dismissible fade show border-0" role="alert" style="border-radius: 0">
        <span class="alert-inner--text">
            {{ $v->deskripsi }}
            @if ($v->link)
                <a href="{{ $v->link }}" class="fw-bold">{{ $v->link_nama }}</a>
            @endif
        </span>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
            <span aria-hidden="true"></span>
        </button>
    </div>
@endforeach

<nav class="navbar fixed-top navbar-expand-lg py-0" id="nav-main">
    <div class="container">
        <a class="navbar-brand" href="/">
            <img src="{{ asset(setting_get(set_front('app.foto_dark_landscape_mode'))) }}" alt="Logo"
                style="max-height: 50px" id="logo-light" />
            <img src="{{ asset(setting_get(set_front('app.foto_dark_landscape_mode'))) }}" alt="Logo"
                style="max-height: 50px; display:none" id="logo-dark" />
        </a>
        <button class="navbar-toggler border-0 text-white" type="button" data-bs-toggle="collapse"
            data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
            aria-label="Toggle navigation" title="Toggle navigation">
            <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="currentColor" class="bi bi-list"
                viewBox="0 0 16 16">
                <path fill-rule="evenodd"
                    d="M2.5 12a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5zm0-4a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5zm0-4a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5z" />
            </svg>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                {!! navbar_menu_front_v2_desktop($page_attr->navigation) !!}
            </ul>
        </div>
        <button type="button" class="btn btn-secodnary d-none d-lg-block switch-mode ms-lg-2 text-white">
            <i class="far fa-sun"></i>
        </button>
    </div>
</nav>
