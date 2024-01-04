@extends('layouts.frontend.v2.master')

@section('content')
    <section class="space-top space-extra-bottom">
        <div class="d-flex justify-content-center px-4">
            <form class="form-style4 login"
                data-bg-src="{{ asset('assets/templates/frontend/v2/img/bg/course-bg-pattern.jpg') }}"
                style="max-width: 768px" action="{{ route('password.email') }}" id="Loginform" name="Loginform" method="POST">
                @csrf
                <h4 class="form-title mb-0 text-center text-md-start">Lupa Password?</h4>
                <p class="mb-0 mt-0">Masukan email yang sudah terdaftar </p>
                @if (session('status'))
                    <p class="text-success">
                        {{ session('status') }}
                    </p>
                @endif

                @if ($errors->any())
                    <div class="mt-1">
                        <div class="fw-bold text-danger">{{ __('Whoops! Something went wrong.') }}
                        </div>
                        <ul class="text-danger">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <div class="form-group">
                    <input type="email" autocomplete="off" name="email" id="email"
                        placeholder="emailpeserta@gmail.com" required>
                </div>
                <button type="submit" class="vs-btn w-100">Kirim</button>
                <br>
                <br>
                <a href="{{ route('login') }}" class="vs-btn mt-3 w-100 text-decoration-none  style4">
                    <i class="fas fa-arrow-left"></i>Kembali Ke login
                </a>
            </form>
        </div>
    </section>
@endsection
