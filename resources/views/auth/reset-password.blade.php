@extends('layouts.frontend.v2.master')

@section('content')
    <section class="space-top space-extra-bottom">
        <div class="d-flex justify-content-center px-4">
            <form class="form-style4 login"
                data-bg-src="{{ asset('assets/templates/frontend/v2/img/bg/course-bg-pattern.jpg') }}"
                style="max-width: 768px" action="{{ route('password.update') }}" id="Loginform" name="Loginform" method="POST">
                @csrf
                <h4 class="form-title mb-0 text-center text-md-start">Ganti Password</h4>
                <p class="mb-0 mt-0">Silahkan masukan password anda yang baru.</p>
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

                <input type="hidden" name="token" value="{{ $request->route('token') }}">
                <div class="form-group d-none">
                    <input type="email" placeholder="Email" name="email"id="email"
                        value="{{ old('email', $request->email) }}">
                </div>

                <div class="form-group">
                    <input type="password" autocomplete="off" name="password" id="password" placeholder="Password Baru"
                        required>
                </div>

                <div class="form-group">
                    <input type="password" autocomplete="off" name="password_confirmation" id="password_confirmation"
                        placeholder="Ulangi Password Baru" required>
                </div>
                <button type="submit" class="vs-btn w-100">Ganti Password</button>
                <br>
                <br>
                <a href="{{ route('login') }}" class="vs-btn mt-3 w-100 text-decoration-none  style4">
                    <i class="fas fa-arrow-left"></i>Kembali Ke login
                </a>
            </form>
        </div>
    </section>
@endsection
