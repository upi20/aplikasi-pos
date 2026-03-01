@extends('layouts.admin.master')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Two-Factor Authentication</h5>
                </div>
                <div class="card-body">
                    {{-- Status Section --}}
                    <div class="d-flex align-items-center mb-3">
                        <div class="flex-shrink-0">
                            @if ($twoFactorEnabled)
                                <span
                                    class="avatar avatar-md rounded-circle d-flex align-items-center justify-content-center"
                                    style="width: 48px; height: 48px; background-color: rgba(25, 135, 84, 0.1);">
                                    <i class="fas fa-shield-alt fs-4 text-success"></i>
                                </span>
                            @else
                                <span
                                    class="avatar avatar-md rounded-circle d-flex align-items-center justify-content-center"
                                    style="width: 48px; height: 48px; background-color: rgba(108, 117, 125, 0.1);">
                                    <i class="fas fa-shield-alt fs-4 text-secondary"></i>
                                </span>
                            @endif
                        </div>
                        <div class="flex-grow-1 ms-3">
                            @if ($twoFactorEnabled)
                                <h6 class="mb-1 text-success">
                                    <i class="fas fa-check-circle me-1"></i>Status: Aktif
                                </h6>
                                <p class="text-muted mb-0 small">
                                    Diaktifkan pada:
                                    {{ \Carbon\Carbon::parse(auth()->user()->two_factor_confirmed_at)->format('d F Y, H:i') }}
                                </p>
                            @else
                                <h6 class="mb-1">Status: Tidak Aktif</h6>
                                <p class="text-muted mb-0 small">
                                    Autentikasi dua faktor belum diaktifkan pada akun Anda
                                </p>
                            @endif
                        </div>
                    </div>

                    @if (!$twoFactorEnabled)
                        {{-- Info Section (Only when disabled) --}}
                        <div class="alert alert-light border mb-4">
                            <h6 class="alert-heading mb-2">Apa itu Two-Factor Authentication?</h6>
                            <p class="mb-2">
                                Two-factor authentication menambahkan lapisan keamanan ekstra pada akun Anda.
                                Selain password, Anda perlu memasukkan kode 6 digit dari aplikasi
                                authenticator setiap kali login.
                            </p>
                            <hr class="my-2">
                            <p class="mb-0 small">
                                <strong>Aplikasi yang didukung:</strong> Google Authenticator, Authy,
                                Microsoft Authenticator, dan aplikasi TOTP lainnya.
                            </p>
                        </div>

                        <button type="button" class="btn btn-primary" id="btn-enable-2fa">
                            <i class="fas fa-lock me-2"></i>Aktifkan Two-Factor Authentication
                        </button>
                    @else
                        <hr>

                        {{-- Recovery Codes Section --}}
                        <div class="mb-4">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div>
                                    <h6 class="mb-1">Recovery Codes</h6>
                                    <p class="text-muted small mb-0">
                                        Kode darurat untuk login tanpa authenticator
                                    </p>
                                </div>
                                <button type="button" class="btn btn-outline-secondary btn-sm"
                                    id="btn-show-recovery-codes">
                                    Lihat Kode
                                </button>
                            </div>

                            <div class="alert alert-light border small mb-0">
                                <i class="fas fa-info-circle me-1"></i>
                                Anda memiliki <strong id="recovery-codes-count">{{ count($recoveryCodes) }}</strong> kode
                                darurat yang tersisa.
                                Setiap kode hanya dapat digunakan satu kali.
                            </div>
                        </div>

                        <hr>

                        {{-- Disable Section --}}
                        <div>
                            <h6 class="mb-1 text-danger">Nonaktifkan 2FA</h6>
                            <p class="text-muted small mb-3">
                                Menonaktifkan two-factor authentication akan mengurangi keamanan akun Anda.
                            </p>
                            <button type="button" class="btn btn-outline-danger" id="btn-disable-2fa">
                                <i class="fas fa-unlock me-2"></i>Nonaktifkan Two-Factor Authentication
                            </button>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Modal Setup 2FA --}}
    <div class="modal fade" id="modal-setup-2fa" data-bs-backdrop="static" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Setup Two-Factor Authentication</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    {{-- Progress indicator --}}
                    <div class="d-flex justify-content-center mb-4">
                        <div class="d-flex align-items-center">
                            <span
                                class="badge bg-primary rounded-circle me-2 d-flex align-items-center justify-content-center"
                                style="width: 24px; height: 24px;" id="step-1-badge">1</span>
                            <span class="small text-primary fw-medium" id="step-1-text">Scan QR</span>
                        </div>
                        <div class="border-top flex-grow-1 mx-3 mt-2" style="max-width: 40px;"></div>
                        <div class="d-flex align-items-center">
                            <span
                                class="badge bg-secondary rounded-circle me-2 d-flex align-items-center justify-content-center"
                                style="width: 24px; height: 24px;" id="step-2-badge">2</span>
                            <span class="small text-muted" id="step-2-text">Verifikasi</span>
                        </div>
                    </div>

                    {{-- Loading State --}}
                    <div class="text-center py-4" id="setup-loading">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="mt-2 mb-0 text-muted">Menyiapkan 2FA...</p>
                    </div>

                    {{-- QR Code Section --}}
                    <div class="d-none" id="qr-section">
                        <div class="text-center mb-4">
                            <p class="mb-3">
                                Scan QR code berikut dengan aplikasi authenticator Anda:
                            </p>
                            <div class="bg-white p-3 d-inline-block border rounded" id="qr-code-container">
                                {{-- QR Code SVG akan di-inject disini --}}
                            </div>
                        </div>

                        {{-- Manual Entry --}}
                        <div class="mb-4">
                            <p class="small text-muted mb-2">
                                Tidak bisa scan? Masukkan kode ini secara manual:
                            </p>
                            <div class="input-group">
                                <input type="text" class="form-control font-monospace bg-light" id="secret-key" readonly
                                    value="">
                                <button class="btn btn-outline-secondary" type="button" id="btn-copy-secret"
                                    title="Salin kode">
                                    <i class="fas fa-copy"></i>
                                </button>
                            </div>
                        </div>

                        {{-- Verification Input --}}
                        <div class="mb-3">
                            <label for="verification-code" class="form-label">
                                Masukkan kode 6 digit dari aplikasi authenticator:
                            </label>
                            <input type="text" class="form-control form-control-lg text-center font-monospace"
                                id="verification-code" maxlength="6" placeholder="000000" autocomplete="one-time-code"
                                inputmode="numeric">
                            <div class="invalid-feedback" id="code-error"></div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal"
                        id="btn-cancel-setup">Batal</button>
                    <button type="button" class="btn btn-primary" id="btn-verify-code" disabled>
                        <span class="spinner-border spinner-border-sm d-none me-2" id="verify-spinner"></span>
                        Verifikasi
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal Recovery Codes --}}
    <div class="modal fade" id="modal-recovery-codes" data-bs-backdrop="static" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title text-white">
                        <i class="fas fa-check-circle me-2 text-white"></i>2FA Berhasil Diaktifkan
                    </h5>
                </div>
                <div class="modal-body">
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>Penting!</strong> Simpan kode darurat berikut di tempat yang aman.
                        Kode ini dapat digunakan untuk login jika Anda kehilangan akses ke
                        aplikasi authenticator.
                    </div>

                    <p class="small text-muted mb-2">
                        Setiap kode hanya dapat digunakan satu kali:
                    </p>

                    <div class="bg-light rounded p-3 mb-3">
                        <div class="row g-2" id="recovery-codes-list">
                            {{-- Recovery codes akan di-inject disini --}}
                        </div>
                    </div>

                    <div class="d-flex gap-2 mb-3">
                        <button type="button" class="btn btn-outline-primary btn-sm flex-fill" id="btn-download-codes">
                            <i class="fas fa-download me-1"></i>Download
                        </button>
                        <button type="button" class="btn btn-outline-primary btn-sm flex-fill" id="btn-copy-codes">
                            <i class="fas fa-copy me-1"></i>Salin Semua
                        </button>
                    </div>

                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="confirm-saved">
                        <label class="form-check-label" for="confirm-saved">
                            Saya sudah menyimpan kode darurat ini di tempat yang aman
                        </label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" id="btn-finish-setup" disabled>
                        Selesai
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal View Recovery Codes --}}
    <div class="modal fade" id="modal-view-recovery-codes" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Recovery Codes</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-warning small">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        Jaga kerahasiaan kode ini. Siapapun yang memiliki kode ini dapat
                        mengakses akun Anda.
                    </div>

                    <div class="bg-light rounded p-3 mb-3">
                        <div class="row g-2" id="view-recovery-codes-list">
                            @foreach ($recoveryCodes as $code)
                                <div class="col-6">
                                    <code class="d-block text-center py-1">{{ $code }}</code>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="d-flex gap-2 mb-3">
                        <button type="button" class="btn btn-outline-primary btn-sm flex-fill"
                            id="btn-download-codes-view">
                            <i class="fas fa-download me-1"></i>Download
                        </button>
                        <button type="button" class="btn btn-outline-primary btn-sm flex-fill" id="btn-copy-codes-view">
                            <i class="fas fa-copy me-1"></i>Salin Semua
                        </button>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="mb-0 small text-muted">
                                Generate kode baru jika Anda merasa kode lama tidak aman lagi.
                            </p>
                        </div>
                        <button type="button" class="btn btn-warning btn-sm" id="btn-regenerate-codes">
                            <i class="fas fa-sync-alt me-1"></i>Generate Baru
                        </button>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal Disable 2FA --}}
    <div class="modal fade" id="modal-disable-2fa" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Nonaktifkan Two-Factor Authentication</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>Perhatian!</strong> Menonaktifkan 2FA akan mengurangi
                        keamanan akun Anda.
                    </div>

                    <p>Masukkan password Anda untuk mengonfirmasi:</p>

                    <div class="mb-3">
                        <label for="confirm-password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="confirm-password"
                            autocomplete="current-password">
                        <div class="invalid-feedback" id="password-error"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-danger" id="btn-confirm-disable">
                        <span class="spinner-border spinner-border-sm d-none me-2" id="disable-spinner"></span>
                        Nonaktifkan
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('stylesheet')
    <style>
        .font-monospace {
            font-family: SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;
            letter-spacing: 0.1em;
        }

        #verification-code {
            font-size: 1.5rem;
            letter-spacing: 0.5em;
        }

        #qr-code-container svg {
            width: 200px;
            height: 200px;
        }
    </style>
@endsection

@section('javascript')
    <script src="{{ asset_admin('plugins/sweet-alert/sweetalert2.all.js', name: 'sash') }}"></script>
    <script>
        $(document).ready(function() {
            // Variables
            const urlEnable = "{{ $url_enable }}";
            const urlConfirm = "{{ $url_confirm }}";
            const urlDisable = "{{ $url_disable }}";
            const urlRecoveryCodes = "{{ $url_recovery_codes }}";
            let currentRecoveryCodes = {!! $recovery_codes_json !!};
            let tempRecoveryCodes = [];

            // Modal instances
            const modalSetup = new bootstrap.Modal(document.getElementById('modal-setup-2fa'));
            const modalRecoveryCodes = new bootstrap.Modal(document.getElementById('modal-recovery-codes'));
            const modalViewRecoveryCodes = new bootstrap.Modal(document.getElementById(
            'modal-view-recovery-codes'));
            const modalDisable = new bootstrap.Modal(document.getElementById('modal-disable-2fa'));

            // =============================================
            // Enable 2FA
            // =============================================
            $('#btn-enable-2fa').on('click', function() {
                // Reset modal state
                $('#setup-loading').removeClass('d-none');
                $('#qr-section').addClass('d-none');
                $('#verification-code').val('').removeClass('is-invalid');
                $('#btn-verify-code').prop('disabled', true);

                modalSetup.show();

                // Call API to enable 2FA
                $.ajax({
                    url: urlEnable,
                    type: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        if (response.success) {
                            $('#qr-code-container').html(response.svg);
                            $('#secret-key').val(response.secret);
                            $('#setup-loading').addClass('d-none');
                            $('#qr-section').removeClass('d-none');
                        }
                    },
                    error: function(xhr) {
                        modalSetup.hide();
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: xhr.responseJSON?.message || 'Gagal menyiapkan 2FA'
                        });
                    }
                });
            });

            // Enable verify button when code is 6 digits
            $('#verification-code').on('input', function() {
                const code = $(this).val().replace(/\D/g, '');
                $(this).val(code);
                $('#btn-verify-code').prop('disabled', code.length !== 6);
                $(this).removeClass('is-invalid');
            });

            // Verify code
            $('#btn-verify-code').on('click', function() {
                const code = $('#verification-code').val();
                const $btn = $(this);
                const $spinner = $('#verify-spinner');

                $btn.prop('disabled', true);
                $spinner.removeClass('d-none');

                $.ajax({
                    url: urlConfirm,
                    type: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        code: code
                    },
                    success: function(response) {
                        if (response.success) {
                            tempRecoveryCodes = response.recovery_codes;
                            modalSetup.hide();

                            // Show recovery codes modal
                            renderRecoveryCodes('#recovery-codes-list', tempRecoveryCodes);
                            $('#confirm-saved').prop('checked', false);
                            $('#btn-finish-setup').prop('disabled', true);
                            modalRecoveryCodes.show();
                        }
                    },
                    error: function(xhr) {
                        $('#verification-code').addClass('is-invalid');
                        $('#code-error').text(xhr.responseJSON?.message || 'Kode tidak valid');
                        $btn.prop('disabled', false);
                    },
                    complete: function() {
                        $spinner.addClass('d-none');
                    }
                });
            });

            // Copy secret key
            $('#btn-copy-secret').on('click', function() {
                copyToClipboard($('#secret-key').val());
                showToast('Kode berhasil disalin');
            });

            // =============================================
            // Recovery Codes Modal (After Setup)
            // =============================================
            $('#confirm-saved').on('change', function() {
                $('#btn-finish-setup').prop('disabled', !$(this).is(':checked'));
            });

            $('#btn-finish-setup').on('click', function() {
                modalRecoveryCodes.hide();
                location.reload();
            });

            $('#btn-download-codes').on('click', function() {
                downloadRecoveryCodes(tempRecoveryCodes);
            });

            $('#btn-copy-codes').on('click', function() {
                copyRecoveryCodes(tempRecoveryCodes);
            });

            // =============================================
            // View Recovery Codes
            // =============================================
            $('#btn-show-recovery-codes').on('click', function() {
                modalViewRecoveryCodes.show();
            });

            $('#btn-download-codes-view').on('click', function() {
                downloadRecoveryCodes(currentRecoveryCodes);
            });

            $('#btn-copy-codes-view').on('click', function() {
                copyRecoveryCodes(currentRecoveryCodes);
            });

            // Regenerate codes
            $('#btn-regenerate-codes').on('click', function() {
                Swal.fire({
                    title: 'Generate Kode Baru?',
                    text: 'Kode lama tidak akan bisa digunakan lagi.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#ffc107',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, Generate Baru',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        const $btn = $(this);
                        $btn.prop('disabled', true).html(
                            '<i class="fas fa-spinner fa-spin me-1"></i>Loading...');

                        $.ajax({
                            url: urlRecoveryCodes,
                            type: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            success: function(response) {
                                if (response.success) {
                                    currentRecoveryCodes = response.recovery_codes;
                                    renderRecoveryCodes('#view-recovery-codes-list',
                                        currentRecoveryCodes);
                                    $('#recovery-codes-count').text(currentRecoveryCodes
                                        .length);

                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Berhasil',
                                        text: 'Kode darurat baru telah digenerate.',
                                        timer: 2000,
                                        showConfirmButton: false
                                    });
                                }
                            },
                            error: function(xhr) {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: xhr.responseJSON?.message ||
                                        'Gagal generate kode baru'
                                });
                            },
                            complete: function() {
                                $btn.prop('disabled', false).html(
                                    '<i class="fas fa-sync-alt me-1"></i>Generate Baru'
                                    );
                            }
                        });
                    }
                });
            });

            // =============================================
            // Disable 2FA
            // =============================================
            $('#btn-disable-2fa').on('click', function() {
                $('#confirm-password').val('').removeClass('is-invalid');
                modalDisable.show();
            });

            $('#btn-confirm-disable').on('click', function() {
                const password = $('#confirm-password').val();
                const $btn = $(this);
                const $spinner = $('#disable-spinner');

                if (!password) {
                    $('#confirm-password').addClass('is-invalid');
                    $('#password-error').text('Password harus diisi');
                    return;
                }

                $btn.prop('disabled', true);
                $spinner.removeClass('d-none');

                $.ajax({
                    url: urlDisable,
                    type: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        password: password
                    },
                    success: function(response) {
                        if (response.success) {
                            modalDisable.hide();
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil',
                                text: response.message,
                                timer: 2000,
                                showConfirmButton: false
                            }).then(() => {
                                location.reload();
                            });
                        }
                    },
                    error: function(xhr) {
                        $('#confirm-password').addClass('is-invalid');
                        $('#password-error').text(xhr.responseJSON?.message ||
                        'Password salah');
                        $btn.prop('disabled', false);
                    },
                    complete: function() {
                        $spinner.addClass('d-none');
                    }
                });
            });

            $('#confirm-password').on('input', function() {
                $(this).removeClass('is-invalid');
            });

            // =============================================
            // Helper Functions
            // =============================================
            function renderRecoveryCodes(selector, codes) {
                let html = '';
                codes.forEach(function(code) {
                    html +=
                    `<div class="col-6"><code class="d-block text-center py-1">${code}</code></div>`;
                });
                $(selector).html(html);
            }

            function copyToClipboard(text) {
                if (navigator.clipboard && navigator.clipboard.writeText) {
                    navigator.clipboard.writeText(text);
                } else {
                    // Fallback for older browsers
                    const textarea = document.createElement('textarea');
                    textarea.value = text;
                    document.body.appendChild(textarea);
                    textarea.select();
                    document.execCommand('copy');
                    document.body.removeChild(textarea);
                }
            }

            function copyRecoveryCodes(codes) {
                const text = codes.join('\n');
                copyToClipboard(text);
                showToast('Recovery codes berhasil disalin');
            }

            function downloadRecoveryCodes(codes) {
                const text = "Recovery Codes - Two-Factor Authentication\n" +
                    "==========================================\n\n" +
                    "Simpan kode ini di tempat yang aman.\n" +
                    "Setiap kode hanya dapat digunakan satu kali.\n\n" +
                    codes.join('\n') +
                    "\n\n==========================================\n" +
                    "Generated: " + new Date().toLocaleString();

                const blob = new Blob([text], {
                    type: 'text/plain'
                });
                const url = window.URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.href = url;
                a.download = 'recovery-codes.txt';
                document.body.appendChild(a);
                a.click();
                document.body.removeChild(a);
                window.URL.revokeObjectURL(url);

                showToast('Recovery codes berhasil didownload');
            }

            function showToast(message) {
                // Use SweetAlert2 toast
                const Toast = Swal.mixin({
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 2000,
                    timerProgressBar: true
                });

                Toast.fire({
                    icon: 'success',
                    title: message
                });
            }

            // Cancel setup - reset state
            $('#modal-setup-2fa').on('hidden.bs.modal', function() {
                $('#verification-code').val('');
                $('#btn-verify-code').prop('disabled', true);
            });
        });
    </script>
@endsection
