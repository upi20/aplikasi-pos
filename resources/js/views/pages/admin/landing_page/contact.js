
$(document).ready(function () {
    $('#CTAForm').submit(function (e) {
        e.preventDefault();
        var formData = new FormData(this);
        resetErrorAfterInput();
        setBtnLoading('button[type=submit][form=CTAForm]', 'Simpan');
        $.ajax({
            type: "POST",
            url: "{{ route(l_prefix($hpu,'update_cta')) }}",
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            data: formData,
            cache: false,
            contentType: false,
            processData: false,
            success: (data) => {
                Swal.fire({
                    position: 'center',
                    icon: 'success',
                    title: 'Data berhasil disimpan',
                    showConfirmButton: false,
                    timer: 2000
                }).then(function () {
                    // window.location.reload();
                });

            },
            error: function (data) {
                const res = data.responseJSON ?? {};
                errorAfterInput = [];
                for (const property in res.errors) {
                    errorAfterInput.push(property);
                    setErrorAfterInput(res.errors[property], `#${property}`);
                }
                Swal.fire({
                    position: 'center',
                    icon: 'error',
                    title: res.message ?? 'Something went wrong',
                    showConfirmButton: false,
                    timer: 1500
                })
            },
            complete: function () {
                setBtnLoading('button[type=submit][form=CTAForm]', '<li class="fas fa-save mr-1"></li> Simpan', false);
            }
        });
    });

    $('#FooterForm').submit(function (e) {
        e.preventDefault();
        var formData = new FormData(this);
        resetErrorAfterInput();
        setBtnLoading('button[type=submit][form=FooterForm]', 'Simpan');
        $.ajax({
            type: "POST",
            url: "{{ route(l_prefix($hpu,'update_footer')) }}",
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            data: formData,
            cache: false,
            contentType: false,
            processData: false,
            success: (data) => {
                Swal.fire({
                    position: 'center',
                    icon: 'success',
                    title: 'Data berhasil disimpan',
                    showConfirmButton: false,
                    timer: 2000
                }).then(function () {
                    window.location.reload();
                });

            },
            error: function (data) {
                const res = data.responseJSON ?? {};
                errorAfterInput = [];
                for (const property in res.errors) {
                    errorAfterInput.push(property);
                    setErrorAfterInput(res.errors[property], `#${property}`);
                }
                Swal.fire({
                    position: 'center',
                    icon: 'error',
                    title: res.message ?? 'Something went wrong',
                    showConfirmButton: false,
                    timer: 1500
                })
            },
            complete: function () {
                setBtnLoading('button[type=submit][form=FooterForm]', '<li class="fas fa-save mr-1"></li> Simpan', false);
            }
        });
    });
    $('.lazy').lazy();
})
