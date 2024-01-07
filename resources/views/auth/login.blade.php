@extends('layouts.frontend.bootstrap5-blank.master')

@section('content')
    <section class="container mt-95">
        <div class="row">
            <div class="col-lg-3 col-md-6 col-sm-8 mx-auto my-5">
                <div class="card" id="card-login">
                    <div class="card-body">
                        <form class=""
                            data-bg-src="{{ asset('assets/templates/frontend/v2/img/bg/course-bg-pattern.jpg') }}"
                            style="max-width: 768px" action="javascript:void(0)" id="Loginform" name="Loginform"
                            method="POST" enctype="multipart/form-data">
                            <h2 class="h5">Login Admin</h2>
                            @if (session('message'))
                                <span class="text-danger">
                                    {{ session('message') }}
                                </span>
                            @endif
                            <div class="form-group mt-2">
                                <input type="email" class="form-control" name="email" id="email" placeholder="Email"
                                    required>
                            </div>
                            <div class="form-group mt-2">
                                <input type="password" class="form-control" id="password" name="password"
                                    placeholder="Password" required>
                            </div>
                            <div class="form-group mt-1">
                                <input type="checkbox" name="password-visibility" id="password-visibility">
                                <label for="password-visibility" class="form-label">Show Password</label>
                            </div>
                            <button type="submit" class="btn btn-primary w-100 mt-2">Login</button>
                            <a class="btn btn-outline-secondary w-100 mt-3"
                                href="{{ route('login.porvider', 'google') . '?redirect=' . $redirect }}"
                                class="vs-btn mt-3 w-100 text-decoration-none  style4">
                                <i class="fab fa-google me-2 text-primary"></i><span>Login Using Google</span>
                            </a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
@section('content')
@endsection

@section('javascript')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="{{ asset_admin('plugins/sweet-alert/sweetalert2.all.js', name: 'sash') }}"></script>
    <script src="{{ resource_loader('pages/admin/auth/login.js', params: ['redirect' => $redirect]) }}"></script>
    <script src="{{ asset_admin('plugins/jquery.lazy-master/jquery.lazy.min.js', name: 'sash') }}"></script>
@endsection
