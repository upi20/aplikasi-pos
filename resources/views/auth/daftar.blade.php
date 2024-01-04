@extends('layouts.frontend.v2.master')

@section('content')
    <section class="space-top space-extra-bottom">
        <div class="d-flex justify-content-center px-4">
            <form class="form-style4 login col-12 col-sm-10 col-md-8 col-lg-6 col-xl-4"
                data-bg-src="{{ asset('assets/templates/frontend/v2/img/bg/course-bg-pattern.jpg') }}"
                action="javascript:void(0)" id="Loginform" name="Loginform" method="POST" enctype="multipart/form-data">
                <h2 class="form-title mb-0 text-center text-md-start">Daftar Akun</h2>
                <p class="mb-0 mt-0">Anda sudah punya akun ?
                    <a href="{{ route('login') }}">Login</a>
                </p>
                <div class="form-group">
                    <input type="number" name="nik" id="nik" placeholder="Nomor Induk Kependudukan" required>
                </div>
                <div class="form-group">
                    <input type="text" name="nama" id="nama" placeholder="Nama Lengkap" required>
                </div>
                <div class="form-group">
                    <input type="text" name="no_whatsapp" id="no_whatsapp" placeholder="Nomor Whatsapp" required>
                </div>
                <div class="form-group">
                    <input type="email" name="email" id="email" placeholder="Email" required>
                </div>
                <div class="form-group">
                    <input type="password" id="password" name="password" placeholder="Password" required>
                </div>
                <div class="form-group">
                    <input type="password" id="ulangi_password" name="ulangi_password" placeholder="Ulangi Password"
                        required>
                </div>
                <div class="row justify-content-between">
                    <div class="col-auto form-group">
                        <input type="checkbox" name="password-visibility" id="password-visibility">
                        <label for="password-visibility">Tampilkan Password</label>
                    </div>
                </div>
                <button type="submit" class="vs-btn">Daftar Sekarang</button>
            </form>
        </div>
    </section>
@endsection

@section('javascript')
    <script src="{{ asset_admin('plugins/sweet-alert/sweetalert2.all.js', name: 'sash') }}"></script>
    <script src="{{ resource_loader('pages/admin/auth/daftar.js', params: ['redirect' => $redirect]) }}"></script>
    <script>
        $(document).ready(function() {
            $('#password-visibility').change(function() {
                const password = $('#password')

                // password toggle
                if (this.checked) {
                    $('#ulangi_password').attr('type', 'text');
                    password.attr('type', 'text')
                } else {
                    $('#ulangi_password').attr('type', 'password');
                    password.attr('type', 'password');
                }
            })
        });
    </script>
@endsection
