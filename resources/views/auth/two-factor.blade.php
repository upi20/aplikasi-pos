@extends('layouts.frontend.bootstrap5-blank.master')

@section('content')
    <section class="container mt-95">
        <div class="row">
            <div class="col-lg-4 col-md-6 col-sm-8 mx-auto my-5">
                <div class="card" id="card-2fa">
                    <div class="card-body">
                        <div class="text-center mb-4">
                            <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3"
                                style="width: 64px; height: 64px; background-color: rgba(13, 110, 253, 0.1);">
                                <i class="fas fa-shield-alt fs-3 text-primary"></i>
                            </div>
                            <h5 class="mb-1">Two-Factor Authentication</h5>
                            <p class="text-muted small mb-0">
                                Masukkan kode 6 digit dari aplikasi authenticator Anda
                            </p>
                        </div>

                        {{-- OTP Form --}}
                        <form action="javascript:void(0)" id="form-2fa" method="POST">
                            <div id="otp-section">
                                <div class="form-group mb-3">
                                    <label for="otp-code" class="form-label">Kode OTP</label>
                                    <input type="text" class="form-control form-control-lg text-center font-monospace"
                                        name="code" id="otp-code" maxlength="6" placeholder="000000"
                                        autocomplete="one-time-code" inputmode="numeric" autofocus>
                                    <div class="invalid-feedback" id="otp-error"></div>
                                </div>

                                <button type="submit" class="btn btn-primary w-100" id="btn-verify">
                                    <span class="spinner-border spinner-border-sm d-none me-2" id="verify-spinner"></span>
                                    Verifikasi
                                </button>
                            </div>

                            {{-- Recovery Code Section (Hidden by default) --}}
                            <div id="recovery-section" class="d-none">
                                <div class="form-group mb-3">
                                    <label for="recovery-code" class="form-label">Recovery Code</label>
                                    <input type="text" class="form-control font-monospace" name="recovery_code"
                                        id="recovery-code" placeholder="xxxx-xxxx-xxxx" autocomplete="off">
                                    <div class="invalid-feedback" id="recovery-error"></div>
                                </div>

                                <button type="submit" class="btn btn-primary w-100" id="btn-verify-recovery">
                                    <span class="spinner-border spinner-border-sm d-none me-2"
                                        id="verify-recovery-spinner"></span>
                                    Verifikasi
                                </button>
                            </div>
                        </form>

                        <hr class="my-3">

                        <div class="text-center">
                            <button type="button" class="btn btn-link btn-sm text-decoration-none" id="toggle-recovery">
                                <span id="toggle-text">Gunakan recovery code</span>
                            </button>
                        </div>

                        <div class="text-center mt-2">
                            <a href="{{ route('login') }}" class="btn btn-link btn-sm text-muted text-decoration-none">
                                <i class="fas fa-arrow-left me-1"></i>Kembali ke Login
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('stylesheet')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
        integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        .font-monospace {
            font-family: SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;
            letter-spacing: 0.1em;
        }

        #otp-code {
            font-size: 1.5rem;
            letter-spacing: 0.5em;
        }
    </style>
@endsection

@section('javascript')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"
        integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="{{ asset_admin('plugins/sweet-alert/sweetalert2.all.js', name: 'sash') }}"></script>
    <script>
        $(document).ready(function() {
            const urlVerify = "{{ route('login.two-factor.verify') }}";
            const redirectUrl = "{{ $redirect }}";
            let useRecoveryCode = false;

            // Auto focus dan filter input OTP
            $('#otp-code').on('input', function() {
                const code = $(this).val().replace(/\D/g, '');
                $(this).val(code);
                $(this).removeClass('is-invalid');
            });

            // Toggle antara OTP dan Recovery Code
            $('#toggle-recovery').on('click', function() {
                useRecoveryCode = !useRecoveryCode;

                if (useRecoveryCode) {
                    $('#otp-section').addClass('d-none');
                    $('#recovery-section').removeClass('d-none');
                    $('#toggle-text').text('Gunakan kode OTP');
                    $('#recovery-code').focus();
                } else {
                    $('#recovery-section').addClass('d-none');
                    $('#otp-section').removeClass('d-none');
                    $('#toggle-text').text('Gunakan recovery code');
                    $('#otp-code').focus();
                }
            });

            // Submit form
            $('#form-2fa').on('submit', function(e) {
                e.preventDefault();

                let data = {};
                let $btn, $spinner, $input, $error;

                if (useRecoveryCode) {
                    const recoveryCode = $('#recovery-code').val().trim();
                    if (!recoveryCode) {
                        $('#recovery-code').addClass('is-invalid');
                        $('#recovery-error').text('Recovery code harus diisi');
                        return;
                    }
                    data.recovery_code = recoveryCode;
                    $btn = $('#btn-verify-recovery');
                    $spinner = $('#verify-recovery-spinner');
                    $input = $('#recovery-code');
                    $error = $('#recovery-error');
                } else {
                    const code = $('#otp-code').val().trim();
                    if (code.length !== 6) {
                        $('#otp-code').addClass('is-invalid');
                        $('#otp-error').text('Kode OTP harus 6 digit');
                        return;
                    }
                    data.code = code;
                    $btn = $('#btn-verify');
                    $spinner = $('#verify-spinner');
                    $input = $('#otp-code');
                    $error = $('#otp-error');
                }

                $btn.prop('disabled', true);
                $spinner.removeClass('d-none');

                $.ajax({
                    url: urlVerify,
                    type: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: data,
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Verifikasi Berhasil!',
                                text: 'Anda akan diarahkan dalam 2 detik...',
                                timer: 2000,
                                showConfirmButton: false
                            }).then(function() {
                                window.location.href = redirectUrl;
                            });
                        }
                    },
                    error: function(xhr) {
                        $input.addClass('is-invalid');
                        $error.text(xhr.responseJSON?.message || 'Verifikasi gagal');
                        $btn.prop('disabled', false);
                    },
                    complete: function() {
                        $spinner.addClass('d-none');
                    }
                });
            });

            // Clear error on input
            $('#recovery-code').on('input', function() {
                $(this).removeClass('is-invalid');
            });
        });
    </script>
@endsection
