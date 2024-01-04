$(document).ready(function () {
    $('#nik').change(function () {
        if (this.value.length != 16) {
            Swal.fire({
                icon: 'warning',
                title: 'Oops...',
                text: 'NIK yang anda masukan salah.'
            });
        }
    });
    $('#Loginform').submit(function (e) {
        e.preventDefault();
        var formData = new FormData(this);
        if (formData.get('nik').length != 16) {
            Swal.fire({
                icon: 'warning',
                title: 'Oops...',
                text: 'NIK yang anda masukan salah.'
            });

            return false;
        }

        if (!String($('#email').val()).includes("gmail.com")) {
            Swal.fire({
                icon: 'warning',
                title: 'Oops...',
                text: 'Email Wajib Menggunakan Google Mail (gmail.com)'
            });
            return false;
        }

        if (formData.get('password') != formData.get('ulangi_password')) {
            Swal.fire({
                icon: 'warning',
                title: 'Oops...',
                text: 'Ulangi password tidak sama dengan password'
            });

            return false;
        }

        setBtnLoading('button[type=submit]', 'Daftar Sekarang');
        $.ajax({
            url: "{{ route('daftar.send') }}",
            type: "POST",
            dataType: "JSON",
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            data: formData,
            cache: false,
            contentType: false,
            processData: false,
            success: function (response) {
                if (response.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Pendaftaran berhasil!',
                        text: 'You will be redirected in 2 Seconds',
                        timer: 2000,
                        showCancelButton: false,
                        showConfirmButton: false
                    }).then(function () {
                        window.location.href = "{{ $redirect }}";

                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Login Failed!',
                        text: 'Please try again!'
                    });
                }
            },
            error: function (response) {
                Swal.fire({
                    icon: 'error',
                    title: 'Opps!',
                    text: response.responseJSON.message
                });
            },
            complete: function (response) {
                setBtnLoading('button[type=submit]', 'Daftar Sekarang', false);
            }
        });
    });

    function setBtnLoading(element, text, status = true) {
        const el = $(element);
        if (status) {
            el.attr("disabled", "");
            el.html(
                `<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"> </span> ${text}`
            );
        } else {
            el.removeAttr("disabled");
            el.html(text);
        }
    }
});
