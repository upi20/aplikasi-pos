const can_update = "{{ $can_update == 'true' ? 'true' : 'false' }}" === "true";
const can_delete = "{{ $can_delete == 'true' ? 'true' : 'false' }}" === "true";
const table_html = $('#tbl_main');
let dt_checkbox = new Map();
const btn_checkbox_list = [
    '#btnCheckboxDelete',
    '#btnCheckboxEditDataBerikan',
    '#btnCheckboxEditDataTarik',
    '#btnCheckboxEditDataNIKBerikan',
    '#btnCheckboxEditDataNIKTarik',
    '#btnCheckboxBlokirBerikan',
    '#btnCheckboxBlokirTarik',
];
$(document).ready(function () {
    // select2 ======================================================================================
    $('.select2').select2({
        theme: "bootstrap-5",
        width: $(this).data('width') ? $(this).data('width') : $(this).hasClass('w-100') ? '100%' : 'style',
    });

    // clear on select ktp
    $('#filter_ktp_provinsi_id').on('select2:selwect', function (e) {
        clearSelect2('filter_ktp_kab_kot_id', 'Semua Kab/Kota');
        clearSelect2('filter_ktp_kecamatan_id', 'Semua Kec.');
        clearSelect2('filter_ktp_des_kel_id', 'Semua Desa/Kel.');
    });

    $('#filter_ktp_kab_kot_id').on('select2:select', function (e) {
        clearSelect2('filter_ktp_kecamatan_id', 'Semua Kec.');
        clearSelect2('filter_ktp_des_kel_id', 'Semua Desa/Kel.');
    });

    $('#filter_ktp_kecamatan_id').on('select2:select', function (e) {
        clearSelect2('filter_ktp_des_kel_id', 'Semua Desa/Kel.');
    });

    $('#filter_ktp_kab_kot_id').select2({
        ajax: {
            url: "{{ route('admin.address.regencie.select2') }}",
            type: "GET",
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            data: function (params) {
                var query = {
                    search: params.term,
                    province_id: $('#filter_ktp_provinsi_id').val(),
                    with_empty: true
                }
                return query;
            }
        },
        theme: "bootstrap-5",
        width: $(this).data('width') ? $(this).data('width') : $(this).hasClass('w-100') ? '100%' : 'style',
    });

    $('#filter_ktp_kecamatan_id').select2({
        ajax: {
            url: "{{ route('admin.address.district.select2') }}",
            type: "GET",
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            data: function (params) {
                var query = {
                    search: params.term,
                    regency_id: $('#filter_ktp_kab_kot_id').val(),
                    with_empty: true
                }
                return query;
            }
        },
        theme: "bootstrap-5",
        width: $(this).data('width') ? $(this).data('width') : $(this).hasClass('w-100') ? '100%' : 'style',
    });

    $('#filter_ktp_des_kel_id').select2({
        ajax: {
            url: "{{ route('admin.address.village.select2') }}",
            type: "GET",
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            data: function (params) {
                var query = {
                    search: params.term,
                    district_id: $('#filter_ktp_kecamatan_id').val(),
                    with_empty: true
                }
                return query;
            }
        },
        theme: "bootstrap-5",
        width: $(this).data('width') ? $(this).data('width') : $(this).hasClass('w-100') ? '100%' : 'style',
    });

    // clear on select domisili
    $('#filter_domisili_provinsi_id').on('select2:select', function (e) {
        clearSelect2('filter_domisili_kab_kot_id', 'Semua Kab/Kota');
        clearSelect2('filter_domisili_kecamatan_id', 'Semua Kec.');
        clearSelect2('filter_domisili_des_kel_id', 'Semua Desa/Kel.');
    });

    $('#filter_domisili_kab_kot_id').on('select2:select', function (e) {
        clearSelect2('filter_domisili_kecamatan_id', 'Semua Kec.');
        clearSelect2('filter_domisili_des_kel_id', 'Semua Desa/Kel.');
    });

    $('#filter_domisili_kecamatan_id').on('select2:select', function (e) {
        clearSelect2('filter_domisili_des_kel_id', 'Semua Desa/Kel.');
    });

    $('#filter_domisili_kab_kot_id').select2({
        ajax: {
            url: "{{ route('admin.address.regencie.select2') }}",
            type: "GET",
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            data: function (params) {
                var query = {
                    search: params.term,
                    province_id: $('#filter_domisili_provinsi_id').val(),
                    with_empty: true
                }
                return query;
            }
        },
        theme: "bootstrap-5",
        width: $(this).data('width') ? $(this).data('width') : $(this).hasClass('w-100') ? '100%' : 'style',
    });

    $('#filter_domisili_kecamatan_id').select2({
        ajax: {
            url: "{{ route('admin.address.district.select2') }}",
            type: "GET",
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            data: function (params) {
                var query = {
                    search: params.term,
                    regency_id: $('#filter_domisili_kab_kot_id').val(),
                    with_empty: true
                }
                return query;
            }
        },
        theme: "bootstrap-5",
        width: $(this).data('width') ? $(this).data('width') : $(this).hasClass('w-100') ? '100%' : 'style',
    });

    $('#filter_domisili_des_kel_id').select2({
        ajax: {
            url: "{{ route('admin.address.village.select2') }}",
            type: "GET",
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            data: function (params) {
                var query = {
                    search: params.term,
                    district_id: $('#filter_domisili_kecamatan_id').val(),
                    with_empty: true
                }
                return query;
            }
        },
        theme: "bootstrap-5",
        width: $(this).data('width') ? $(this).data('width') : $(this).hasClass('w-100') ? '100%' : 'style',
    });
    // datatable ====================================================================================
    function formatDetail(full) {
        const parseFoto = ({ src, title }) => {
            if (String(src).includes(".pdf")) {
                return `<iframe src="${src}" style="width: 200px; height: 100%"></iframe> <br><button class="btn btn-primary btn-xs" onclick="viewPdf('${src}','${title}')" >Lihat</button>`;
            } else {
                return `<img onclick="viewImage('${src}','${title}')" src="${src}" alt="${title}" style="max-width: 200px; height: 100%">`;
            }
        };
        return `<table class="table table-striped table-hover ">
                    <tr> <td> <b>Biodata</b> </td> </tr>
                    <tr>
                        <td>Foto KTP</td>
                        <td>Foto KK</td>
                        <td>Foto Domisili</td>
                        <td>Foto Produk</td>
                    </tr>
                    <tr>
                        <td>${parseFoto({ src: full.ktp_file_link, title: 'Foto KTP' })}</td>
                        <td>${parseFoto({ src: full.kk_file_link, title: 'Foto KK' })}</td>
                        <td>${parseFoto({ src: full.domisili_file_link, title: 'Foto Domisili' })}</td>
                        <td>${parseFoto({ src: full.produk_link, title: 'Foto Produk' })}</td>
                    </tr>
                </table>
                <table class="table table-striped table-hover ">
                    <tr>
                        <td> <b>Alamat</b> </td>
                        <td> </td>
                        <td> <b>Kartu Tanda Penduduk</b> </td>
                        <td> <b>|</b> </td>
                        <td> </td>
                        <td>
                            <b>Domisili</b>
                        </td>
                    </tr>
                    <tr>
                        <td>Provinsi</td>
                        <td>:</td>
                        <td>${full.ktp_provinsi ?? ''}</td>
                        <td> <b>|</b> </td>
                        <td>:</td>
                        <td>${full.domisili_provinsi ?? ''}</td>
                    </tr>
                    <tr>
                        <td>Kabupaten/Kota</td>
                        <td>:</td>
                        <td>${full.ktp_kab_kot ?? ''}</td>
                        <td> <b>|</b> </td>
                        <td>:</td>
                        <td>${full.domisili_kab_kot ?? ''}</td>
                    </tr>
                    <tr>
                        <td>Kecamatan</td>
                        <td>:</td>
                        <td>${full.ktp_kecamatan ?? ''}</td>
                        <td> <b>|</b> </td>
                        <td>:</td>
                        <td>${full.domisili_kecamatan ?? ''}</td>
                    </tr>
                    <tr>
                        <td>Desa/Kelurahan</td>
                        <td>:</td>
                        <td>${full.ktp_des_kel ?? ''}</td>
                        <td> <b>|</b> </td>
                        <td>:</td>
                        <td>${full.domisili_des_kel ?? ''}</td>
                    </tr>
                    <tr>
                        <td>RT/RW</td>
                        <td>:</td>
                        <td>${full.ktp_rt ?? ''}/${full.ktp_rw ?? ''} | ${full.ktp_alamat_lengkap ?? ''}</td>
                        <td> <b>|</b> </td>
                        <td>:</td>
                        <td>${full.domisili_rt ?? ''}/${full.domisili_rw ?? ''} | ${full.domisili_alamat_lengkap ?? ''}</td>
                    </tr>
                    <tr>
                        <td>{{__('peserta.item.jenis_kelamin')}}</td>
                        <td>:</td>
                        <td>${full.jenis_kelamin ?? ''}</td>
                    </tr>
                    <tr>
                        <td>{{__('peserta.item.agama')}}</td>
                        <td>:</td>
                        <td>${full.agama ?? ''}</td>
                    </tr>
                    <tr>
                        <td>{{__('peserta.item.pendidikan_terakhir')}}</td>
                        <td>:</td>
                        <td>${full.pendidikan_terakhir ?? ''}</td>
                    </tr>
                </table>
                <table class="table table-striped table-hover ">
                    <tr> <td> <b>{{__('peserta.kategori.ba')}}</b> </td> </tr>
                    <tr>
                        <td>{{__('peserta.item.alasan')}}</td>
                        <td>:</td>
                        <td>${full.alasan ?? ''}</td>
                    </tr>
                    <tr>
                        <td>{{__('peserta.item.usaha')}}</td>
                        <td>:</td>
                        <td>${full.usaha ?? ''}</td>
                    </tr>
                    <tr>
                        <td>{{__('peserta.item.kendala_usaha')}}</td>
                        <td>:</td>
                        <td>${full.kendala_usaha ?? ''}</td>
                    </tr>
                    <tr>
                        <td>{{__('peserta.item.sekilas_usaha')}}</td>
                        <td>:</td>
                        <td>${full.sekilas_usaha ?? ''}</td>
                    </tr>
                    <tr>
                        <td>{{__('peserta.item.pelatihan_dispora_sebelumnya')}}</td>
                        <td>:</td>
                        <td>${full.pelatihan_dispora_sebelumnya ?? ''}</td>
                    </tr>
                    <tr>
                        <td>{{__('peserta.item.pelatihan_lainnya')}}</td>
                        <td>:</td>
                        <td>${full.pelatihan_lainnya ?? ''}</td>
                    </tr>
                    <tr>
                        <td>{{__('peserta.item.komunitas')}}</td>
                        <td>:</td>
                        <td>${full.komunitas ?? ''}</td>
                    </tr>
                    <tr>
                        <td>{{__('peserta.item.ig_komunitas')}}</td>
                        <td>:</td>
                        <td>${full.ig_komunitas ?? ''}</td>
                    </tr>
                    <tr>
                        <td>{{__('peserta.item.profil_komunitas')}}</td>
                        <td>:</td>
                        <td>${full.profil_komunitas ?? ''}</td>
                    </tr>
                </table>
                <table class="table table-striped table-hover ">
                    <tr> <td> <b>{{__('peserta.kategori.sa')}}</b> </td> </tr>
                    <tr>
                        <td>{{__('peserta.item.tentang_diri')}}</td>
                        <td>:</td>
                        <td>${full.tentang_diri ?? ''}</td>
                    </tr>
                    <tr>
                        <td>{{__('peserta.item.plus_minus_diri')}}</td>
                        <td>:</td>
                        <td>${full.plus_minus_diri ?? ''}</td>
                    </tr>
                    <tr>
                        <td>{{__('peserta.item.prestasi_diri')}}</td>
                        <td>:</td>
                        <td>${full.prestasi_diri ?? ''}</td>
                    </tr>
                    <tr>
                        <td>{{__('peserta.item.kegagalan')}}</td>
                        <td>:</td>
                        <td>${full.kegagalan ?? ''}</td>
                    </tr>
                    <tr>
                        <td>{{__('peserta.item.impian')}}</td>
                        <td>:</td>
                        <td>${full.impian ?? ''}</td>
                    </tr>
                    <tr>
                        <td>{{__('peserta.item.wawasan_latsar')}}</td>
                        <td>:</td>
                        <td>${full.wawasan_latsar ?? ''}</td>
                    </tr>
                    <tr>
                        <td>{{__('peserta.item.komitmen')}}</td>
                        <td>:</td>
                        <td>${full.komitmen ?? ''}</td>
                    </tr>
                    <tr>
                        <td>Anak ke berapa</td>
                        <td>:</td>
                        <td>${full.anak_ke_berapa ?? ''} dari ${full.anak_ke_berapa_dari ?? ''}</td>
                    </tr>
                    <tr>
                        <td>{{__('peserta.item.harapan')}}</td>
                        <td>:</td>
                        <td>${full.harapan ?? ''}</td>
                    </tr>
                    <tr>
                        <td>{{__('peserta.item.pengertian_pengusaha')}}</td>
                        <td>:</td>
                        <td>${full.pengertian_pengusaha ?? ''}</td>
                    </tr>
                    <tr>
                        <td>{{__('peserta.item.satusatunya')}}</td>
                        <td>:</td>
                        <td>${full.satusatunya ?? ''}</td>
                    </tr>
                    <tr>
                        <td>{{__('peserta.item.cocok_pengusaha')}}</td>
                        <td>:</td>
                        <td>${full.cocok_pengusaha ?? ''}</td>
                    </tr>
                    <tr>
                        <td>{{__('peserta.item.jika_tidak_jadi_pengusaha')}}</td>
                        <td>:</td>
                        <td>${full.jika_tidak_jadi_pengusaha ?? ''}</td>
                    </tr>
                    <tr>
                        <td>{{__('peserta.item.bidang')}}</td>
                        <td>:</td>
                        <td>${full.bidang ?? ''}</td>
                    </tr>
                    <tr>
                        <td>{{__('peserta.item.bidang_spesifik')}}</td>
                        <td>:</td>
                        <td>${full.bidang_spesifik ?? ''}</td>
                    </tr>
                    <tr>
                        <td>{{__('peserta.item.pekerjaan_saat_ini')}}</td>
                        <td>:</td>
                        <td>${full.pekerjaan_saat_ini ?? ''}</td>
                    </tr>
                    <tr>
                        <td>{{__('peserta.item.persetujuan')}}</td>
                        <td>:</td>
                        <td>${full.persetujuan ?? ''}</td>
                    </tr>
                </table>
                <table class="table table-striped table-hover ">
                    <tr> <td> <b>Lainnya</b> </td> </tr>
                    <tr>
                        <td>Peserta Di Blokir</td>
                        <td>:</td>
                        <td><i class="fas fa-circle me-1 text-${full.blokir_class}" ></i> ${(full.blokir_catatan ?? full.blokir_str)}</td>
                    </tr>
                    <tr>
                        <td>Hak Untuk Mengedit Data Pribadi</td>
                        <td>:</td>
                        <td><i class="fas fa-circle me-1 text-${full.edit_data_class}" ></i> ${full.edit_data_str}</td>
                    </tr>
                    <tr>
                        <td>Hak Untuk Mengedit Data NIK Pribadi</td>
                        <td>:</td>
                        <td><i class="fas fa-circle me-1 text-${full.edit_data_nik_class}" ></i> ${full.edit_data_nik_str}</td>
                    </tr>
                    <tr>
                        <td>Pendaftar Pernah Lulus Kurasi</td>
                        <td>:</td>
                        <td><i class="fas fa-circle me-1 text-${full.kurasi_pernah_lulus_class}" ></i>
                            ${full.kurasi_pernah_lulus_str}
                            ${full.kurasi_pernah_lulus == 1 ? ('(' + full.kurasi_latsar + ' ' + full.kurasi_angkatan + ')') : ''}
                        </td>
                    </tr>
                    <tr>
                        <td>Jumlah Pendaftaran Latsar</td>
                        <td>:</td>
                        <td>${full.jml_daftar} X</td>
                    </tr>
                    <tr>
                        <td>Nomor Induk Berusaha (NIB)</td>
                        <td>:</td>
                        <td>${full.nib ?? ''}</td>
                    </tr>
                    <tr>
                        <td>Company Profile</td>
                        <td>:</td>
                        <td>${full.compro ? `<a href="${full.compro_link}">download</a>` : ''}</td>
                    </tr>
                </table>`;
    }

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
    const new_table = table_html.DataTable({
        searchDelay: 500,
        processing: true,
        serverSide: true,
        responsive: false,
        scrollX: true,
        aAutoWidth: false,
        bAutoWidth: false,
        pageLength: 100,
        type: 'GET',
        ajax: {
            url: "{{ route(l_prefix($hpu)) }}",
            data: function (d) {
                d['filter[domisili]'] = $('#filter_domisili').val();
                d['filter[ktp_provinsi_id]'] = $('#filter_ktp_provinsi_id').val();
                d['filter[ktp_kab_kot_id]'] = $('#filter_ktp_kab_kot_id').val();
                d['filter[ktp_kecamatan_id]'] = $('#filter_ktp_kecamatan_id').val();
                d['filter[ktp_des_kel_id]'] = $('#filter_ktp_des_kel_id').val();
                d['filter[domisili_provinsi_id]'] = $('#filter_domisili_provinsi_id').val();
                d['filter[domisili_kab_kot_id]'] = $('#filter_domisili_kab_kot_id').val();
                d['filter[domisili_kecamatan_id]'] = $('#filter_domisili_kecamatan_id').val();
                d['filter[domisili_des_kel_id]'] = $('#filter_domisili_des_kel_id').val();
                d['filter[kurasi_angkatan]'] = $('#filter_kurasi_angkatan').val();
                d['filter[tanggal_lahir_dari]'] = $('#filter_tanggal_lahir_dari').val();
                d['filter[tanggal_lahir_sampai]'] = $('#filter_tanggal_lahir_sampai').val();
                d['filter[usia_saat_daftar_dari]'] = $('#filter_usia_saat_daftar_dari').val();
                d['filter[usia_saat_daftar_sampai]'] = $('#filter_usia_saat_daftar_sampai').val();
                d['filter[kurasi_pernah_lulus]'] = $('#filter_kurasi_pernah_lulus').val();
                d['filter[blokir]'] = $('#filter_blokir').val();
                d['filter[edit_data]'] = $('#filter_edit_data').val();
                d['filter[edit_data_nik]'] = $('#filter_edit_data_nik').val();
                d['filter[jml_daftar_dari]'] = $('#filter_jml_daftar_dari').val();
                d['filter[jml_daftar_sampai]'] = $('#filter_jml_daftar_sampai').val();
                d['filter[jenis_kelamin]'] = $('#filter_jenis_kelamin').val();
                d['filter[agama]'] = $('#filter_agama').val();
                d['filter[pendidikan_terakhir]'] = $('#filter_pendidikan_terakhir').val();
                d['filter[ada_nib]'] = $('#filter_ada_nib').val();
                d['filter[ada_compro]'] = $('#filter_ada_compro').val();
            },
            complete: function (data) {
                data.responseJSON.data.forEach(e => {
                    const id = String(e.id);
                    if (dt_checkbox.get(id) == undefined) {
                        dt_checkbox.set(id, false);
                    }
                    checkBoxRefresh();
                });

                $('.lazy').Lazy({
                    scrollDirection: 'vertical',
                });
            }
        },
        columns: [{
            data: 'id',
            name: 'id',
            orderable: false,
            render(data, type, full, meta) {
                const checkbox = `<input type="checkbox" id="checkbox-${data}" data-id="${data}" class="form-check-input position-relative ms-1" class="checkbox-bulk" onclick="checkBoxSet(this)">`;
                const btn_update = can_update ? `<br><a href="{{url(l_prefix_uri($hpu, 'ubah'))}}/${data}" type="button" class="btn btn-rounded btn-outline-primary btn-sm me-1 mt-2" data-toggle="tooltip" title="Ubah Data" >
                        <i class="fas fa-edit"></i></a>` : '';
                return checkbox + btn_update;
            },
        },
        {
            data: null,
            name: 'id',
            orderable: false,
            className: 'dt-control',
        },
        {
            data: 'nama',
            name: 'nama',
            render(data, type, full, meta) {
                const nopeserta = full.nopeserta ? `<br><small data-toggle="tooltip" title="Nomor Peserta">${full.nopeserta}</small>` : '';
                const jenis_kelamin = full.jenis_kelamin ? `<br><small class="text-nowrap"  data-toggle="tooltip" title="Jenis Kelamin"><i class="fas fa-venus-mars me-1"></i> ${full.jenis_kelamin}</small>` : '';
                const nik = full.nik ? `<br><small class="text-nowrap" class="text-nowrap" data-toggle="tooltip" title="Nomor Induk Kependudukan"><i class="fas fa-id-card me-1"></i> ${full.nik}</small>` : '';
                const latsar = full.latsar ? `<br><small class="text-nowrap" class="text-nowrap" data-toggle="tooltip" title="Pelatihand dasar"><i class="fas fa-bullseye me-1"></i></i> ${full.latsar}</small>` : '';
                const nama = full.blokir == '1' ? `<span class="text-danger fw-bold" data-toggle="tooltip" title="Peserta diblokir">${full.nama}</span>` : `<span class="fw-bold">${data}</span>`;

                const foto = `<img class="table-fotov2 lazy dt-control" data-src="${full.foto_profile_link}" alt="${full.nama}" onclick="viewImage('${full.foto_profile_link}', 'Foto Profile ${full.nama}')">`;
                const data_lain = nama + nopeserta + latsar + nik + jenis_kelamin;
                return `<small class="d-flex flex-row  justify-content-start"><div> ${foto}</div> <div>${data_lain}</div> </small>`;
            },
            className: 'dt-control',
        },
        {
            data: 'email',
            name: 'email',
            render(data, type, full, meta) {
                const email = full.email ? `<span class="text-nowrap"><i class="fas fa-at me-1"></i>${full.email}</span>` : '';
                const whatsapp = full.no_whatsapp ? `<br><span class="text-nowrap"><i class="fab fa-whatsapp me-1"></i><a href="{{url('admin/setting/wa/send')}}/${full.email}" target="_blank">${full.no_whatsapp}</a></span>` : '';
                const instagram = full.instagram ? `<br><span class="text-nowrap"><i class="fab fa-instagram me-1"></i><a href="https://instagram.com/${String(full.instagram).replace("@", "")}" target="_blank">${full.instagram}</a></span>` : '';
                const facebook = full.facebook ? `<br><span class="text-nowrap"><i class="fab fa-facebook me-1"></i>${full.facebook}</span>` : '';
                const twitter = full.twitter ? `<br><span class="text-nowrap"><i class="fab fa-twitter me-1"></i>${full.twitter}</span>` : '';
                return `<small>
                ${email}
                ${whatsapp}
                ${instagram}
                ${facebook}
                ${twitter}
                </small>`;
            },
        },
        {
            data: 'tanggal_lahir',
            name: 'tanggal_lahir',
            render(data, type, full, meta) {
                const usia = full.usia_saat_daftar ? `<span class="text-nowrap" data-toggle="tooltip" title="Usia saat daftar latsar">
                    <i class="fas fa-circle me-1 ${full.tanggal_lahir_class}" ></i> ${full.usia_saat_daftar ?? ''} Tahun
                </span>` : '';
                return `<small>${full.tempat_lahir ? `${full.tempat_lahir},<br>` : ''}
                <span class="text-nowrap">${full.tanggal_lahir_str ? `${full.tanggal_lahir_str}<br>` : ''}</span>
                ${usia}</small>`;
            },
            className: 'dt-control',
        },
        {
            data: 'id',
            name: 'id',
            render(data, type, full, meta) {
                const blokir = `<span class="text-nowrap badge bg-${full.blokir_class}" data-toggle="tooltip" title="Peserta Di Blokir">
                                    <i class="fas fa-ban me-1"></i> ${full.blokir == '1' ? (full.blokir_catatan ?? full.blokir_str) : full.blokir_str} </span>`;

                const edit_data = `<span class="text-nowrap badge bg-${full.edit_data_class}" data-toggle="tooltip" title="Hak Untuk Mengedit Data Pribadi">
                                    <i class="fas fa-id-card me-1"></i> ${full.edit_data_str} </span>`;

                const edit_data_nik = `<span class="text-nowrap badge bg-${full.edit_data_nik_class}" data-toggle="tooltip" title="Hak Untuk Mengedit Data NIK Pribadi">
                                    <i class="fas fa-key me-1"></i>${full.edit_data_nik_str} </span>`;

                const kurasi_pernah_lulus = `<span class="text-nowrap badge bg-${full.kurasi_pernah_lulus_class}" data-toggle="tooltip" title="Pendaftar Pernah Lulus Kurasi">
                                    <i class="fas fa-user-check me-1"></i>${full.kurasi_pernah_lulus_str}
                                </span>`;

                const jml_daftar = `<span class="text-nowrap badge bg-secondary" data-toggle="tooltip" title="Jumlah Akun Melakukan Pendaftaran Latsar">
                                    <i class="fas fa-edit me-1"></i>${full.jml_daftar} X
                                </span>`;

                return `<small>
                    <div class="text-nowrap">
                        ${blokir} ${edit_data} ${edit_data_nik}
                    </div> 
                    <div class="text-nowrap">
                        ${kurasi_pernah_lulus} ${jml_daftar}
                    </div> 
                </small>`;
            },
            orderable: false,
            className: 'dt-control',
        },
        {
            data: 'created_str',
            name: 'created_at',
            render: (data, type, full, meta) => `<small>${String(data).replace(' ', '<br>')}</small>`,
            className: 'dt-control',
        },
        ],
        order: [
            [2, 'asc']
        ],
        language: { url: datatable_indonesia_language_url }
    });

    new_table.on('draw.dt', function () {
        tooltip_refresh();
        var PageInfo = table_html.DataTable().page.info();
        new_table.column(1, {
            page: 'current'
        }).nodes().each(function (cell, i) {
            cell.innerHTML = i + 1 + PageInfo.start;
        });
    });

    $('#FilterForm').submit(function (e) { e.preventDefault(); var oTable = table_html.dataTable(); oTable.fnDraw(false); checkBoxBtnReset(); });

    table_html.on('click', 'td.dt-control', function () {
        var tr = $(this).closest('tr');
        var row = new_table.row(tr);

        if (row.child.isShown()) {
            row.child.hide();
            tr.removeClass('shown');
        } else {
            row.child(formatDetail(row.data())).show();
            tr.addClass('shown');
        }
    });
});

function viewImage(image, title) {
    $('#modal-image').modal('show');
    $('#modal-image-title').html(title);
    const ele = $('#modal-image-element');
    ele.attr('src', image);
    ele.attr('alt', title);
};

function clearSelect2(id, text = '', value = '') {
    $(`#${id}`).append((new Option(text, value, true, true))).trigger('change');
}

// Datatable Checkbox =========================================================================================
function checkBoxSet(element) {
    const id = element.dataset.id;
    const checked = element.checked;
    dt_checkbox.set(String(id), checked);
    checkBoxRefresh(id);
}

function checkBoxRefresh(except = 0) {
    let all = true;
    let btn_show = false;
    for (const [key, value] of dt_checkbox) {
        if (value == false) all = false;
        if (value) btn_show = true;
        if (key == except) continue;
        $(`#checkbox-${key}`).prop("checked", value);
    }
    $('#checkboxAll').prop("checked", all);
    checkBoxBtn(btn_show);
}

function checkBoxSetAll(element) {
    const checked = element.checked;
    for (const [key, value] of dt_checkbox) {
        $(`#checkbox-${key}`).prop("checked", checked);
        dt_checkbox.set(key, checked);
    }
    checkBoxBtn(checked);
}

function checkBoxBtn(show) {
    btn_checkbox_list.forEach(e => {
        const el = $(e);
        if (show && dt_checkbox.size > 0) {
            el.fadeIn();
        } else {
            el.fadeOut();
        }
    });
}

function checkBoxBtnReset() {
    dt_checkbox = new Map();
    checkBoxBtn(false);
}

// checkboxbtnAction ==================================================================================================
function checkBoxActionDelete() {
    const form = new FormData();
    let jml_data = 0;
    for (const [key, value] of dt_checkbox) {
        if (value == false) continue;
        form.append('ids[]', key);
        jml_data++;
    }

    swal.fire({
        title: 'Apakah anda yakin?',
        text: `Data yang akan anda hapus berjumlah ${jml_data} data?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes'
    }).then(function (result) {
        if (result.value) {
            $.ajax({
                url: `{{ route(l_prefix($hpu, 'delete')) }}`,
                type: 'POST',
                data: form,
                cache: false,
                contentType: false,
                processData: false,
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                beforeSend: function () {
                    swal.fire({ title: 'Please Wait..!', text: 'Is working..', onOpen: function () { Swal.showLoading() } });
                },
                success: function (data) {
                    Swal.fire({
                        position: 'center',
                        icon: 'success',
                        title: 'Data deleted successfully',
                        showConfirmButton: false,
                        timer: 1500
                    })
                    checkBoxBtnReset();
                    var oTable = table_html.dataTable();
                    oTable.fnDraw(false);
                },
                complete: function () {
                    swal.hideLoading();
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    swal.hideLoading();
                    const res = jqXHR.responseJSON ?? {};
                    Swal.fire({ position: 'center', icon: 'error', text: res.message ?? 'Something went wrong', showConfirmButton: true, })
                }
            });
        }
    });
}

function checkBoxActionEditDataBerikan() {
    const form = new FormData();
    let jml_data = 0;
    for (const [key, value] of dt_checkbox) {
        if (value == false) continue;
        form.append('ids[]', key);
        jml_data++;
    }

    swal.fire({
        title: 'Apakah anda yakin?',
        text: `Data yang akan anda berikan hak akses untuk mengubah data pribadi nya berjumlah ${jml_data} data?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes'
    }).then(function (result) {
        if (result.value) {
            $.ajax({
                url: `{{ route(l_prefix($hpu, 'hak_edit_berikan')) }}`,
                type: 'POST',
                data: form,
                cache: false,
                contentType: false,
                processData: false,
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                beforeSend: function () {
                    swal.fire({ title: 'Please Wait..!', text: 'Is working..', onOpen: function () { Swal.showLoading() } });
                },
                success: function (data) {
                    Swal.fire({
                        position: 'center',
                        icon: 'success',
                        title: 'Data Berhasil Disimpan',
                        showConfirmButton: false,
                        timer: 1500
                    })
                    checkBoxBtnReset();
                    var oTable = table_html.dataTable();
                    oTable.fnDraw(false);
                },
                complete: function () {
                    swal.hideLoading();
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    swal.hideLoading();
                    const res = jqXHR.responseJSON ?? {};
                    Swal.fire({ position: 'center', icon: 'error', text: res.message ?? 'Something went wrong', showConfirmButton: true, })
                }
            });
        }
    });
}

function checkBoxActionEditDataTarik() {
    const form = new FormData();
    let jml_data = 0;
    for (const [key, value] of dt_checkbox) {
        if (value == false) continue;
        form.append('ids[]', key);
        jml_data++;
    }

    swal.fire({
        title: 'Apakah anda yakin?',
        text: `Data yang akan anda menarik hak akses untuk mengubah data pribadi nya berjumlah ${jml_data} data?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes'
    }).then(function (result) {
        if (result.value) {
            $.ajax({
                url: `{{ route(l_prefix($hpu, 'hak_edit_tarik')) }}`,
                type: 'POST',
                data: form,
                cache: false,
                contentType: false,
                processData: false,
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                beforeSend: function () {
                    swal.fire({ title: 'Please Wait..!', text: 'Is working..', onOpen: function () { Swal.showLoading() } });
                },
                success: function (data) {
                    Swal.fire({
                        position: 'center',
                        icon: 'success',
                        title: 'Data Berhasil Disimpan',
                        showConfirmButton: false,
                        timer: 1500
                    })
                    checkBoxBtnReset();
                    var oTable = table_html.dataTable();
                    oTable.fnDraw(false);
                },
                complete: function () {
                    swal.hideLoading();
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    swal.hideLoading();
                    const res = jqXHR.responseJSON ?? {};
                    Swal.fire({ position: 'center', icon: 'error', text: res.message ?? 'Something went wrong', showConfirmButton: true, })
                }
            });
        }
    });
}

function checkBoxActionEditDataNIKBerikan() {
    const form = new FormData();
    let jml_data = 0;
    for (const [key, value] of dt_checkbox) {
        if (value == false) continue;
        form.append('ids[]', key);
        jml_data++;
    }

    swal.fire({
        title: 'Apakah anda yakin?',
        text: `Data yang akan anda berikan hak akses untuk mengubah data nik pribadi nya berjumlah ${jml_data} data?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes'
    }).then(function (result) {
        if (result.value) {
            $.ajax({
                url: `{{ route(l_prefix($hpu, 'hak_edit_nik_berikan')) }}`,
                type: 'POST',
                data: form,
                cache: false,
                contentType: false,
                processData: false,
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                beforeSend: function () {
                    swal.fire({ title: 'Please Wait..!', text: 'Is working..', onOpen: function () { Swal.showLoading() } });
                },
                success: function (data) {
                    Swal.fire({
                        position: 'center',
                        icon: 'success',
                        title: 'Data Berhasil Disimpan',
                        showConfirmButton: false,
                        timer: 1500
                    })
                    checkBoxBtnReset();
                    var oTable = table_html.dataTable();
                    oTable.fnDraw(false);
                },
                complete: function () {
                    swal.hideLoading();
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    swal.hideLoading();
                    const res = jqXHR.responseJSON ?? {};
                    Swal.fire({ position: 'center', icon: 'error', text: res.message ?? 'Something went wrong', showConfirmButton: true, })
                }
            });
        }
    });
}

function checkBoxActionEditDataNIKTarik() {
    const form = new FormData();
    let jml_data = 0;
    for (const [key, value] of dt_checkbox) {
        if (value == false) continue;
        form.append('ids[]', key);
        jml_data++;
    }

    swal.fire({
        title: 'Apakah anda yakin?',
        text: `Data yang akan anda menarik hak akses untuk mengubah data nik pribadi nya berjumlah ${jml_data} data?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes'
    }).then(function (result) {
        if (result.value) {
            $.ajax({
                url: `{{ route(l_prefix($hpu, 'hak_edit_nik_tarik')) }}`,
                type: 'POST',
                data: form,
                cache: false,
                contentType: false,
                processData: false,
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                beforeSend: function () {
                    swal.fire({ title: 'Please Wait..!', text: 'Is working..', onOpen: function () { Swal.showLoading() } });
                },
                success: function (data) {
                    Swal.fire({
                        position: 'center',
                        icon: 'success',
                        title: 'Data Berhasil Disimpan',
                        showConfirmButton: false,
                        timer: 1500
                    })
                    checkBoxBtnReset();
                    var oTable = table_html.dataTable();
                    oTable.fnDraw(false);
                },
                complete: function () {
                    swal.hideLoading();
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    swal.hideLoading();
                    const res = jqXHR.responseJSON ?? {};
                    Swal.fire({ position: 'center', icon: 'error', text: res.message ?? 'Something went wrong', showConfirmButton: true, })
                }
            });
        }
    });
}

function checkBoxActionBlokirBerikan() {
    const form = new FormData();
    let jml_data = 0;
    for (const [key, value] of dt_checkbox) {
        if (value == false) continue;
        form.append('ids[]', key);
        jml_data++;
    }

    swal.fire({
        title: 'Apakah anda yakin?',
        text: `Data yang akan anda blokir berjumlah ${jml_data} data? Masukan Catatan Tidak lolos kurasi.`,
        input: 'text',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes'
    }).then(function (result) {
        if (result.isConfirmed) {
            form.append('catatan', result.value);
            $.ajax({
                url: `{{ route(l_prefix($hpu, 'blokir')) }}`,
                type: 'POST',
                data: form,
                cache: false,
                contentType: false,
                processData: false,
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                beforeSend: function () {
                    swal.fire({ title: 'Please Wait..!', text: 'Is working..', onOpen: function () { Swal.showLoading() } });
                },
                success: function (data) {
                    Swal.fire({
                        position: 'center',
                        icon: 'success',
                        title: 'Data Berhasil Disimpan',
                        showConfirmButton: false,
                        timer: 1500
                    })
                    checkBoxBtnReset();
                    var oTable = table_html.dataTable();
                    oTable.fnDraw(false);
                },
                complete: function () {
                    swal.hideLoading();
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    swal.hideLoading();
                    const res = jqXHR.responseJSON ?? {};
                    Swal.fire({ position: 'center', icon: 'error', text: res.message ?? 'Something went wrong', showConfirmButton: true, })
                }
            });
        }
    });
}

function checkBoxActionBlokirTarik() {
    const form = new FormData();
    let jml_data = 0;
    for (const [key, value] of dt_checkbox) {
        if (value == false) continue;
        form.append('ids[]', key);
        jml_data++;
    }

    swal.fire({
        title: 'Apakah anda yakin?',
        text: `Data yang akan anda batalkan blokir nya berjumlah ${jml_data} data?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes'
    }).then(function (result) {
        if (result.value) {
            $.ajax({
                url: `{{ route(l_prefix($hpu, 'blokir_batal')) }}`,
                type: 'POST',
                data: form,
                cache: false,
                contentType: false,
                processData: false,
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                beforeSend: function () {
                    swal.fire({ title: 'Please Wait..!', text: 'Is working..', onOpen: function () { Swal.showLoading() } });
                },
                success: function (data) {
                    Swal.fire({
                        position: 'center',
                        icon: 'success',
                        title: 'Data Berhasil Disimpan',
                        showConfirmButton: false,
                        timer: 1500
                    })
                    checkBoxBtnReset();
                    var oTable = table_html.dataTable();
                    oTable.fnDraw(false);
                },
                complete: function () {
                    swal.hideLoading();
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    swal.hideLoading();
                    const res = jqXHR.responseJSON ?? {};
                    Swal.fire({ position: 'center', icon: 'error', text: res.message ?? 'Something went wrong', showConfirmButton: true, })
                }
            });
        }
    });
}


function exportExcel() {
    const exportExcelRedirect = (keterangan) => {
        const params = buildURLParams({
            keterangan,
            'search[value]': $('input[aria-controls=tbl_main]').val(),
            'filter[domisili]': $('#filter_domisili').val(),
            'filter[ktp_provinsi_id]': $('#filter_ktp_provinsi_id').val(),
            'filter[ktp_kab_kot_id]': $('#filter_ktp_kab_kot_id').val(),
            'filter[ktp_kecamatan_id]': $('#filter_ktp_kecamatan_id').val(),
            'filter[ktp_des_kel_id]': $('#filter_ktp_des_kel_id').val(),
            'filter[domisili_provinsi_id]': $('#filter_domisili_provinsi_id').val(),
            'filter[domisili_kab_kot_id]': $('#filter_domisili_kab_kot_id').val(),
            'filter[domisili_kecamatan_id]': $('#filter_domisili_kecamatan_id').val(),
            'filter[domisili_des_kel_id]': $('#filter_domisili_des_kel_id').val(),
            'filter[kurasi_angkatan]': $('#filter_kurasi_angkatan').val(),
            'filter[tanggal_lahir_dari]': $('#filter_tanggal_lahir_dari').val(),
            'filter[tanggal_lahir_sampai]': $('#filter_tanggal_lahir_sampai').val(),
            'filter[usia_saat_daftar_dari]': $('#filter_usia_saat_daftar_dari').val(),
            'filter[usia_saat_daftar_sampai]': $('#filter_usia_saat_daftar_sampai').val(),
            'filter[kurasi_pernah_lulus]': $('#filter_kurasi_pernah_lulus').val(),
            'filter[blokir]': $('#filter_blokir').val(),
            'filter[edit_data]': $('#filter_edit_data').val(),
            'filter[edit_data_nik]': $('#filter_edit_data_nik').val(),
            'filter[jml_daftar_dari]': $('#filter_jml_daftar_dari').val(),
            'filter[jml_daftar_sampai]': $('#filter_jml_daftar_sampai').val(),
            'filter[jenis_kelamin]': $('#filter_jenis_kelamin').val(),
            'filter[agama]': $('#filter_agama').val(),
            'filter[pendidikan_terakhir]': $('#filter_pendidikan_terakhir').val(),
            'filter[ada_nib]': $('#filter_ada_nib').val(),
            'filter[ada_compro]': $('#filter_ada_compro').val(),
        });
        return window.location.href = `{{route(l_prefix($hpu, 'export'))}}?${params}`;
    };
    swal.fire({
        title: 'Export Master Data',
        text: `Data yang di export akan digunakan untuk keperluan?`,
        input: 'text',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Export'
    }).then(function (result) {
        if (result.isConfirmed && result.value != '') {
            return exportExcelRedirect(result.value);
        }
    });
}


function viewPdf(pdf, title) {
    $('#modal-pdf').modal('show');
    $('#modal-pdf-title').html(title);
    $('#modal-pdf').find('.modal-body').html(`<iframe src="${pdf}" style="width: 100%; height: 720px"></iframe>`);
};
