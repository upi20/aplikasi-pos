const table_html = $('#tbl_main');
let dt_checkbox = new Map();
const btn_checkbox_list = [
    '#btnCheckboxKurasiUmur',
    '#btnCheckboxKurasiLolos',
    '#btnCheckboxKurasiTidakLolos'
];

const pageTitleDefault = $('#page-title').text();
let new_table = null;

$(document).ready(function () {
    refreshPageTitle();

    // select2 ======================================================================================
    $('.select2').select2({
        theme: "bootstrap-5",
        width: $(this).data('width') ? $(this).data('width') : $(this).hasClass('w-100') ? '100%' : 'style',
    });

    // clear on select ktp
    $('#filter_ktp_provinsi_id').on('select2:select', function (e) {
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

    $('#peserta_id').select2({
        ajax: {
            url: "{{ route(l_prefix($hpu,'peserta_select2')) }}",
            type: "GET",
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            data: function (params) {
                var query = {
                    search: params.term,
                }
                return query;
            }
        },
        dropdownParent: $('#modal-default'),
        theme: "bootstrap-5",
        width: $(this).data('width') ? $(this).data('width') : $(this).hasClass('w-100') ? '100%' : 'style',
        placeholder: 'Piliha Data Master',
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

    $('#filter_peserta_id').select2({
        ajax: {
            url: "{{ route(l_prefix($hpu, 'peserta_select2')) }}",
            type: "GET",
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            data: function (params) {
                var query = {
                    search: params.term,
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
                        <td>
                            ${parseFoto({ src: full.ktp_file_link, title: 'Foto KTP' })}
                            <br>
                            <br>
                            <label for="ktp_file" class="form-label">Upload Foto</label>
                            <input form="fotoForm" type="file" class="form-control" id="ktp_file" name="ktp_file" accept="image/*">
                        </td>
                        <td>
                            ${parseFoto({ src: full.kk_file_link, title: 'Foto KK' })}
                            <br>
                            <br>
                            <label for="kk_file" class="form-label">Upload Foto</label>
                            <input form="fotoForm" type="file" class="form-control" id="kk_file" name="kk_file" accept="image/*">
                        </td>
                        <td>
                            ${parseFoto({ src: full.domisili_file_link, title: 'Foto Domisili' })}
                            <br>
                            <br>
                            <label for="domisili_file" class="form-label">Upload Foto</label>
                            <input form="fotoForm" type="file" class="form-control" id="domisili_file" name="domisili_file" accept="image/*">
                        </td>
                        <td>
                            ${parseFoto({ src: full.produk_link, title: 'Foto Produk' })}
                            <br>
                            <br>
                            <label for="produk" class="form-label">Upload Foto</label>
                            <input form="fotoForm" type="file" class="form-control" id="produk" name="produk" accept="image/*">
                        </td>
                    </tr>
                    <tr>
                        <td colspan="4">
                            <input form="fotoForm" type="hidden" id="peserta_id" name="peserta_id" value="${full.peserta_id ?? ''}">
                            <button type="submit" form="fotoForm" class="btn btn-primary">Upload</button>
                        </td>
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
                        <td>Alamat Asal</td>
                        <td>:</td>
                        <td>
                            <div class="d-flex flex-row">
                                <select class="form-control me-2" style="max-width:200px">
                                    <option value="1"${full.domisili == 1 ? "selected" : ""}>Kota Bandung</option>
                                    <option value="0"${full.domisili == 0 ? "selected" : ""}>Luar Kota Bandung</option>
                                </select>
                                <button type="button" class="btn btn-primary" onclick="save_domisili(this, ${full.peserta_id})">Simpan</button>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td>Whatsapp</td>
                        <td>:</td>
                        <td>
                            <div class="d-flex flex-row">
                                <input class="form-control me-2" value="${full.no_whatsapp ?? ''}" required="" style="max-width:200px">
                                <button type="button" class="btn btn-primary" onclick="save_whatsapp(this, ${full.peserta_id})">Simpan</button>
                            </div>
                        </td>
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
    new_table = table_html.DataTable({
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
                d['filter[domisili_file]'] = $('#filter_domisili_file').val();
                d['filter[ktp_file]'] = $('#filter_ktp_file').val();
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
                d['filter[latsar_id]'] = $('#filter_latsar_id').val();
                d['filter[angkatan]'] = $('#filter_angkatan').val();
                d['filter[peserta_id]'] = $('#filter_peserta_id').val();
                d['filter[daftar_status]'] = $('#filter_daftar_status').val();
                d['filter[jml_daftar_dari]'] = $('#filter_jml_daftar_dari').val();
                d['filter[jml_daftar_sampai]'] = $('#filter_jml_daftar_sampai').val();
                d['filter[blokir]'] = $('#filter_blokir').val();
                d['filter[jenis_kelamin]'] = $('#filter_jenis_kelamin').val();
                d['filter[agama]'] = $('#filter_agama').val();
                d['filter[pendidikan_terakhir]'] = $('#filter_pendidikan_terakhir').val();
                d['filter[ada_nib]'] = $('#filter_ada_nib').val();
                d['filter[ada_compro]'] = $('#filter_ada_compro').val();
                d['filter[status_kurasi_tahapan1]'] = $('#filter_status_kurasi_tahapan1').val();
                d['filter[kurasi_tahapan_page]'] = $('#filter_kurasi_tahapan_page').val();
                d['filter[kurasi_pernah_lulus]'] = $('#filter_kurasi_pernah_lulus').val();
            },
            complete: function (data) {
                data.responseJSON.data.forEach(e => {
                    const id = String(e.daftar_id);
                    if (dt_checkbox.get(id) == undefined) {
                        dt_checkbox.set(id, false);
                    }
                    checkBoxRefresh();
                });

                $('.lazy').Lazy({ scrollDirection: 'vertical', });

                dynamicColumn();
            }
        },
        columns: [{
            data: 'daftar_id',
            name: 'id',
            orderable: false,
            render(data, type, full, meta) {
                return `<input type="checkbox" id="checkbox-${data}" data-id="${data}" class="form-check-input position-relative ms-1" class="checkbox-bulk" onclick="checkBoxSet(this)">`;
            },
        },
        {
            data: 'id',
            name: 'id',
            orderable: false,
            className: 'dt-control',
        },
        {
            data: 'latsar',
            name: 'daftar_nopeserta',
            render(data, type, full, meta) {
                const angkatan = full.daftar_angkatan ? `<small class="angkatan" data-toggle="tooltip" title="Pendaftaran Angkatan">(${full.daftar_angkatan})</small>` : '';
                const nopeserta = full.daftar_nopeserta ? `<small data-toggle="tooltip" title="Nomor Peserta">${full.daftar_nopeserta}</small>${angkatan}` : '';
                const latsar = full.latsar ? `<br><small data-toggle="tooltip" title="Pelatihand dasar"><i class="fas fa-bullseye me-1"></i></i> ${full.latsar}</small>` : '';
                return nopeserta + latsar;
            },
            className: 'dt-control',
        },
        {
            data: 'nama',
            name: 'nama',
            render(data, type, full, meta) {
                const angkatan = full.daftar_angkatan ? `<small class="angkatan" data-toggle="tooltip" title="Pendaftaran Angkatan">(${full.daftar_angkatan})</small>` : '';
                const nopeserta = full.daftar_nopeserta ? `<span class="col-nopeserta text-nowrap"><br><small data-toggle="tooltip" title="Nomor Peserta">${full.daftar_nopeserta}</small>${angkatan}</span>` : '';

                const jenis_kelamin = full.jenis_kelamin ? `<br><small class="text-nowrap"  data-toggle="tooltip" title="Jenis Kelamin"><i class="fas fa-venus-mars me-1"></i> ${full.jenis_kelamin}</small>` : '';
                const nik = full.nik ? `<br><small class="text-nowrap" class="text-nowrap" data-toggle="tooltip" title="Nomor Induk Kependudukan"><i class="fas fa-id-card me-1"></i> ${full.nik}</small>` : '';
                const blokir = full.blokir == '1' ? `<br><small data-toggle="tooltip" title="Peserta diblokir"><i class="fas fa-ban me-1"></i> ${(full.blokir_catatan ?? full.blokir_str)}</small>` : '';
                const nama = full.blokir == '1' ? `<span class="text-danger fw-bold" data-toggle="tooltip" title="Peserta diblokir">${full.nama}</span>` : data;

                const foto = `<img class="table-fotov2 lazy" data-src="${full.foto_profile_link}" alt="${full.nama}" onclick="viewImage('${full.foto_profile_link}', 'Foto Profile ${full.nama}')">`;
                const data_lain = nama + nik + nopeserta + jenis_kelamin + blokir;
                return `<div class="d-flex flex-row  justify-content-start"><div> ${foto}</div> <div>${data_lain}</div> </div>`;
            },
            className: 'dt-control',
        },
        {
            data: 'email',
            name: 'email',
            render(data, type, full, meta) {
                const email = full.email ? `<span class="text-nowrap"><i class="fas fa-at me-1"></i>${full.email}</span>` : '';
                const whatsapp = full.no_whatsapp ? `<br><span class="text-nowrap"><i class="fab fa-whatsapp me-1"></i><a href="{{url('admin/setting/wa/send')}}/${full.email}" target="_blank">${full.no_whatsapp}</a></span>` : '';
                const instagram = full.instagram ? `<br><span class="text-nowrap"><i class="fab fa-instagram me-1"></i>${full.instagram}</span>` : '';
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
            data: 'domisili',
            name: 'domisili',
            render(data, type, full, meta) {
                const kurasi_pernah_lulus = `<span class="text-nowrap badge bg-${full.kurasi_pernah_lulus_class}" data-toggle="tooltip" title="Pendaftar Pernah Lulus Kurasi">
                                    <i class="fas fa-user-check me-1"></i>${full.kurasi_pernah_lulus_str}
                                </span>`;
                const jml_daftar = `<span class="text-nowrap badge bg-secondary" data-toggle="tooltip" title="Jumlah Akun Melakukan Pendaftaran Latsar">
                                    <i class="fas fa-edit me-1"></i>${full.jml_daftar} X
                                </span>`;
                return `<small><i class="fas fa-circle me-1 ${full.domisili_class}"></i> ${full.domisili_str}</small> <div class="text-nowrap">${kurasi_pernah_lulus} ${jml_daftar}</div>`;
            },
            className: 'dt-control',
        },
        {
            data: 'kurasi_tahapan',
            name: 'kurasi_tahapan',
            render(data, type, full, meta) {
                const status = `<i class="fas fa-circle me-2 text-${full.kurasi_tahapan1_class}"></i> ${full.kurasi_tahapan1_text}`;
                const catatan = full.daftar_status_catatan != null && full.daftar_status_catatan != '' ? `<br> ${full.daftar_status_catatan}` : '';
                return `<small><span class="text-nowrap">${status}</span> ${catatan}</small>`;
            },
            className: 'dt-control',
        },
        ],
        order: [
            [3, 'asc']
        ],
        language: { url: datatable_indonesia_language_url }
    });

    new_table.on('draw.dt', function () {
        tooltip_refresh();
        var PageInfo = table_html.DataTable().page.info();
        new_table.column(1, {
            page: 'current'
        }).nodes().each(function (cell, i) {
            const ele = $(cell);
            const id = ele.text();
            ele.parent().addClass(`peserta_id_${id}`);
            ele.html(i + 1 + PageInfo.start);
        });
    });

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

    $('#FilterForm').submit(function (e) {
        e.preventDefault();
        checkBoxBtnReset();
        var oTable = table_html.dataTable();
        oTable.fnDraw(false);
        refreshPageTitle();

        // set navigasi
        const latsar_id = $('#filter_latsar_id').val();
        $('ul.nav[role=tablist]').find('.nav-link').each((i, e) => {
            if (e.dataset.latsar_id == latsar_id) $(e).addClass('active');
            else $(e).removeClass('active');
        });

        $(`#nav_angkatan`).val($('#filter_angkatan').val()).trigger('change');
        $(`#nav_status_kurasi_tahapan`).val($('#filter_status_kurasi_tahapan1').val()).trigger('change');
    });


    // Upload Foto ================================================================================
    $('#fotoForm').submit(function (e) {
        e.preventDefault();
        resetErrorAfterInput();
        const formData = new FormData(this);
        setBtnLoading('button[form=fotoForm]', 'Upload');
        $.ajax({
            type: "POST",
            url: "{{ route(l_prefix($hpu,'upload_foto')) }}",
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            data: formData,
            cache: false,
            contentType: false,
            processData: false,
            success: (data) => {
                Swal.fire({
                    position: 'center',
                    icon: 'success',
                    title: 'Berhasil disimpan',
                    showConfirmButton: true,
                    timer: 5000
                });

                // ambil element
                const ktp_file = $('#ktp_file');
                const kk_file = $('#kk_file');
                const domisili_file = $('#domisili_file');
                const produk = $('#produk');

                // kosongkan file
                ktp_file.val('');
                kk_file.val('');
                domisili_file.val('');
                produk.val('');

                // perbarui
                ktp_file.parent().find('img').attr('src', data.ktp_file_link);
                kk_file.parent().find('img').attr('src', data.kk_file_link);
                domisili_file.parent().find('img').attr('src', data.domisili_file_link);
                produk.parent().find('img').attr('src', data.produk_link);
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
                });
            },
            complete: function () {
                setBtnLoading('button[form=fotoForm]', 'Upload', false);
            }
        });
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

function refreshPageTitle() {
    const angkatan = $('#filter_angkatan').val();
    const latsar_id = $('#filter_latsar_id').val();
    const status_kurasi = $('#filter_status_kurasi_tahapan1');
    const latsar = JSON.parse(latsarsJson).find(e => e.id == latsar_id);

    const separator = (angkatan || latsar) ? ' |' : '';
    console.log(status_kurasi.find(":selected"));
    $('#page-title').html(pageTitleDefault
        + separator
        + (latsar ? ` Latsar <span class="text-primary">${latsar.nama}</span>` : '')
        + (angkatan ? ` Angkatan <span class="text-primary">${angkatan}</span>` : '')
        + (status_kurasi.val() ? ` Status Kurasi <span class="text-primary">${status_kurasi.find(":selected").text()}</span>` : '')
    );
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
    let btn_show = false;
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

// Datatable Checkbox =========================================================================================
function checkBoxActionKurasiUmur() {
    const form = new FormData();
    let jml_data = 0;
    // preproces
    for (const [key, value] of dt_checkbox) {
        if (value == false) continue;
        form.append('ids[]', key);
        jml_data++;
    }

    swal.fire({
        title: 'Apakah anda yakin?',
        text: `Jumlah data yang akan dikurasi berdasarkan usia adalah ${jml_data} data?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes'
    }).then(function (result) {
        if (result.value) {
            $.ajax({
                url: `{{ route(l_prefix($hpu, 'kurasi_usia')) }}`,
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
                        title: 'Berhasil disimpan',
                        showConfirmButton: true,
                        timer: 5000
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

function checkBoxActionKurasiLolos() {
    const form = new FormData();
    let jml_data = 0;
    // preproces
    for (const [key, value] of dt_checkbox) {
        if (value == false) continue;
        form.append('ids[]', key);
        jml_data++;
    }

    swal.fire({
        title: 'Apakah anda yakin?',
        text: `Jumlah data yang lolos kurasi adalah ${jml_data} data?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes'
    }).then(function (result) {
        if (result.value) {
            $.ajax({
                url: `{{ route(l_prefix($hpu, 'kurasi_lolos')) }}`,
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
                        title: 'Berhasil disimpan',
                        showConfirmButton: true,
                        timer: 5000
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

function checkBoxActionKurasiTidakLolos() {
    const form = new FormData();
    let jml_data = 0;
    // preproces
    for (const [key, value] of dt_checkbox) {
        if (value == false) continue;
        form.append('ids[]', key);
        jml_data++;
    }

    swal.fire({
        title: 'Apakah anda yakin?',
        text: `Jumlah data yang tidak lolos kurasi adalah ${jml_data} data? Masukan Catatan Tidak lolos kurasi.`,
        input: 'text',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes'
    }).then(function (result) {
        if (result.isConfirmed) {
            form.append('catatan', result.value);
            $.ajax({
                url: `{{ route(l_prefix($hpu, 'kurasi_tidak_lolos')) }}`,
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
                        title: 'Berhasil disimpan',
                        showConfirmButton: true,
                        timer: 5000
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

function viewPdf(pdf, title) {
    $('#modal-pdf').modal('show');
    $('#modal-pdf-title').html(title);
    $('#modal-pdf').find('.modal-body').html(`<iframe src="${pdf}" style="width: 100%; height: 720px"></iframe>`);
};

function save_domisili(element, peserta_id) {
    const domisili = $(element).parent().find("select");
    const formData = new FormData();
    formData.append('domisili', domisili.val());
    formData.append('peserta_id', peserta_id);
    setBtnLoading(element, "Simpan");
    $.ajax({
        type: "POST",
        url: "{{ route(l_prefix($hpu,'simpan_domisili')) }}",
        headers: { "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content") },
        data: formData,
        cache: false,
        contentType: false,
        processData: false,
        success: (data) => {
            Swal.fire({
                position: "center",
                icon: "success",
                title: "Berhasil disimpan",
                showConfirmButton: true,
                timer: 5000,
            });

            // simpan domisili
            const domisili_str = data.domisili == 1 ? 'Kota Bandung' : 'Luar Kota Bandung';
            const icon_class = data.domisili == 1 ? 'success' : (data.domisili_file != null ? 'warning' : 'danger');
            const html_domisili = `<i class="fas fa-circle me-2 text-${icon_class}"></i> ${domisili_str}`;
            $(`.peserta_id_${data.id}`).each((i, e) => {
                $(e).find('.domisili').html(html_domisili);
            })
        },
        error: function (data) {
            const res = data.responseJSON ?? {};
            errorAfterInput = [];
            for (const property in res.errors) {
                errorAfterInput.push(property);
                setErrorAfterInput(res.errors[property], `#${property}`);
            }
            Swal.fire({
                position: "center",
                icon: "error",
                title: res.message ?? "Something went wrong",
                showConfirmButton: false,
                timer: 1500,
            });
        },
        complete: function () {
            setBtnLoading(element, "Simpan", false);
        },
    });
}

function save_whatsapp(element, peserta_id) {
    const whatsapp = $(element).parent().find('input').val();
    const formData = new FormData();
    formData.append('whatsapp', whatsapp);
    formData.append('peserta_id', peserta_id);
    setBtnLoading(element, "Simpan");
    $.ajax({
        type: "POST",
        url: "{{ route(l_prefix($hpu,'simpan_whatsapp')) }}",
        headers: { "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content") },
        data: formData,
        cache: false,
        contentType: false,
        processData: false,
        success: (data) => {
            Swal.fire({
                position: "center",
                icon: "success",
                title: "Berhasil disimpan",
                showConfirmButton: true,
                timer: 5000,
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
                position: "center",
                icon: "error",
                title: res.message ?? "Something went wrong",
                showConfirmButton: false,
                timer: 1500,
            });
        },
        complete: function () {
            setBtnLoading(element, "Simpan", false);
        },
    });
}

function navChange() {
    const angkatan = $('#nav_angkatan').val();
    const nav_status_kurasi_tahapan = $('#nav_status_kurasi_tahapan').val();
    const latsar_id = $('#nav_latsar_id').val();
    $(`#filter_angkatan`).val(angkatan).trigger('change');
    $(`#filter_latsar_id`).val(latsar_id).trigger('change');
    $(`#filter_status_kurasi_tahapan1`).val(nav_status_kurasi_tahapan).trigger('change');

    var oTable = table_html.dataTable();
    oTable.fnDraw(false);
    refreshPageTitle();
}

function gantiLatsar(latsar_id = null) {
    $('#nav_latsar_id').val(latsar_id ?? '');
    navChange();
}

$('#nav_angkatan').on('select2:select', navChange);
$('#nav_status_kurasi_tahapan').on('select2:select', navChange);


function dynamicColumn() {
    if ($(`#filter_latsar_id`).val() == '') {
        new_table.column(2).visible(true);
        $('.col-nopeserta').fadeOut();
    } else {
        new_table.column(2).visible(false);
    }

    if ($(`#filter_angkatan`).val() == '') {
        $('.angkatan').fadeIn();
    } else {
        $('.angkatan').fadeOut();
    }
}