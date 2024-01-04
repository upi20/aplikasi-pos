const kab_kot_id = "{{$kab_kot_id}}";
const isTambah = "{{ $isTambah == 'true' ? 'true' : 'false' }}" === "true";
$(document).ready(function () {
    $('#ktp_ada').change(e => {
        ktpAda();
    })

    $('#domisili').change(e => {
        asalPeserta();
    });

    $('#MainForm').submit(function (e) {
        e.preventDefault();
        setBtnLoading('#btn-submit', 'Submit');
        const form = new FormData(this);
        $.ajax({
            url: "{{ route(l_prefix($hpu, 'save', min: $isTambah == 'true' ? 1 : 2)) }}",
            type: "POST",
            dataType: "JSON",
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            data: form,
            cache: false,
            contentType: false,
            processData: false,
            success: function (response) {
                Swal.fire({
                    position: 'center',
                    icon: 'success',
                    title: 'Data berhasil disimpan',
                    showConfirmButton: true,
                    dangerMode: true,
                }).then((willRedirect) => {
                    window.location.reload();
                });
                setBtnLoading('#btn-submit', 'Submit', false);
            },
            error: function (response) {
                setBtnLoading('#btn-submit', 'Submit', false);
                Swal.fire({
                    icon: 'error',
                    title: 'Opps!',
                    text: response.responseJSON.message
                });
            },
            complete: function (response) {
                setBtnLoading('#btn-submit', 'Submit', false);
            }
        });
    });

    //  Select2 ============================================================================================================
    $('.select2').select2({
        theme: "bootstrap-5",
        width: $(this).data('width') ? $(this).data('width') : $(this).hasClass('w-100') ? '100%' : 'style',
    });

    // clear on select ktp
    $('#ktp_provinsi_id').on('select2:select', function (e) {
        clearSelect2('ktp_kab_kot_id');
        clearSelect2('ktp_kecamatan_id');
        clearSelect2('ktp_des_kel_id');
    });

    $('#ktp_kab_kot_id').on('select2:select', function (e) {
        clearSelect2('ktp_kecamatan_id');
        clearSelect2('ktp_des_kel_id');
    });

    $('#ktp_kecamatan_id').on('select2:select', function (e) {
        clearSelect2('ktp_des_kel_id');
    });

    $('#ktp_kab_kot_id').select2({
        ajax: {
            url: "{{ route('address.regencie.select2') }}",
            type: "GET",
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            data: function (params) {
                var query = {
                    search: params.term,
                    province_id: $('#ktp_provinsi_id').val(),
                }
                return query;
            }
        },
        theme: "bootstrap-5",
        width: $(this).data('width') ? $(this).data('width') : $(this).hasClass('w-100') ? '100%' : 'style',
    });

    $('#ktp_kecamatan_id').select2({
        ajax: {
            url: "{{ route('address.district.select2') }}",
            type: "GET",
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            data: function (params) {
                var query = {
                    search: params.term,
                    regency_id: $('#ktp_kab_kot_id').val(),
                }
                return query;
            }
        },
        theme: "bootstrap-5",
        width: $(this).data('width') ? $(this).data('width') : $(this).hasClass('w-100') ? '100%' : 'style',
    });

    $('#ktp_des_kel_id').select2({
        ajax: {
            url: "{{ route('address.village.select2') }}",
            type: "GET",
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            data: function (params) {
                var query = {
                    search: params.term,
                    district_id: $('#ktp_kecamatan_id').val(),
                }
                return query;
            }
        },
        theme: "bootstrap-5",
        width: $(this).data('width') ? $(this).data('width') : $(this).hasClass('w-100') ? '100%' : 'style',
    });

    // clear on select domisili
    $('#domisili_provinsi_id').on('select2:select', function (e) {
        clearSelect2('domisili_kab_kot_id');
        clearSelect2('domisili_kecamatan_id');
        clearSelect2('domisili_des_kel_id');
    });

    $('#domisili_kab_kot_id').on('select2:select', function (e) {
        clearSelect2('domisili_kecamatan_id');
        clearSelect2('domisili_des_kel_id');
    });

    $('#domisili_kecamatan_id').on('select2:select', function (e) {
        clearSelect2('domisili_des_kel_id');
    });

    $('#domisili_kab_kot_id').select2({
        ajax: {
            url: "{{ route('address.regencie.select2') }}",
            type: "GET",
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            data: function (params) {
                var query = {
                    search: params.term,
                    province_id: $('#domisili_provinsi_id').val(),
                }
                return query;
            }
        },
        theme: "bootstrap-5",
        width: $(this).data('width') ? $(this).data('width') : $(this).hasClass('w-100') ? '100%' : 'style',
    });

    $('#domisili_kecamatan_id').select2({
        ajax: {
            url: "{{ route('address.district.select2') }}",
            type: "GET",
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            data: function (params) {
                var query = {
                    search: params.term,
                    regency_id: $('#domisili_kab_kot_id').val(),
                }
                return query;
            }
        },
        theme: "bootstrap-5",
        width: $(this).data('width') ? $(this).data('width') : $(this).hasClass('w-100') ? '100%' : 'style',
    });

    $('#domisili_des_kel_id').select2({
        ajax: {
            url: "{{ route('address.village.select2') }}",
            type: "GET",
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            data: function (params) {
                var query = {
                    search: params.term,
                    district_id: $('#domisili_kecamatan_id').val(),
                }
                return query;
            }
        },
        theme: "bootstrap-5",
        width: $(this).data('width') ? $(this).data('width') : $(this).hasClass('w-100') ? '100%' : 'style',
    });

    // initial function
    refreshPenahLulusKurasi();
    ktpAda();
    asalPeserta();
});

//  Biodata ===========================================================================================================
function ktpAda() {
    const ada = $('#ktp_ada').val();
    const kk_file = $('#kk_file');
    const ktp_file = $('#ktp_file');
    if (ada == 1) {
        kk_file.parent().parent().hide();
        ktp_file.parent().parent().fadeIn();
    } else {
        ktp_file.parent().parent().hide();
        kk_file.parent().parent().fadeIn();
    }
}

//  Alamat ============================================================================================================
function asalPeserta() {
    const domisili = $('#domisili').val();
    const container = $('#alamat-domisili-container');
    if (domisili == 1) {
        container.hide();
    } else {
        container.fadeIn();
    }
}

function viewImage(image, title = '') {
    $('#modal-image').modal('show');
    $('#modal-image-title').html(title);
    const ele = $('#modal-image-element');
    ele.attr('src', image);
    ele.attr('alt', title);
};

//  Lulus Kurasi ======================================================================================================
function refreshPenahLulusKurasi() {
    const val = $('#kurasi_pernah_lulus').val();
    const kurasi_latsar = $('#kurasi_latsar');
    const kurasi_angkatan = $('#kurasi_angkatan');
    if (val == 1) {
        kurasi_latsar.parent().parent().fadeIn();
        kurasi_angkatan.parent().parent().fadeIn();
        kurasi_latsar.attr('required', 1);
        kurasi_angkatan.attr('required', 1);
    } else {
        kurasi_angkatan.removeAttr('required');
        kurasi_latsar.removeAttr('required');
        kurasi_latsar.parent().parent().hide();
        kurasi_angkatan.parent().parent().hide();
    }
}