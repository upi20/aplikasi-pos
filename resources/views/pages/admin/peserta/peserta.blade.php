@extends('layouts.admin.master')

@section('content')
    @php
        $can_delete = auth_can(h_prefix('delete'));
        $can_update = auth_can(h_prefix('update'));
        $can_insert = auth_can(h_prefix('insert'));
        $can_blokir = auth_can(h_prefix('blokir'));
        $can_export = auth_can(h_prefix('export'));
        $can_hak_edit = auth_can(h_prefix('hak_edit'));
        $can_hak_edit_nik = auth_can(h_prefix('hak_edit_nik'));
    @endphp
    <div class="card">
        <div class="card-header">
            <div class="d-md-flex justify-content-between">
                <div>
                    <h6 class="mb-0 mt-2">Tabel {{ $page_attr['title'] }}</h6>
                </div>
                <div>
                    @if ($can_export)
                        <button type="button" class="btn btn-success btn-sm" onclick="exportExcel()">
                            <i class="fas fa-file-excel"></i> Export
                        </button>
                    @endif
                    @if ($can_insert)
                        <a href="{{ route(h_prefix('tambah')) }}" class="btn btn-rounded btn-primary btn-sm">
                            <i class="fas fa-plus"></i> Tambah
                        </a>
                    @endif
                </div>
            </div>
        </div>
        <div class="card-body">
            <div>
                @if ($can_hak_edit)
                    <button type="button" class="btn btn-rounded btn-success btn-sm me-1" data-toggle="tooltip"
                        title="Berikan hak untuk mengedit data diri peserta" id="btnCheckboxEditDataBerikan"
                        style="display: none" onclick="checkBoxActionEditDataBerikan()">
                        <i class="fas fa-check me-1"></i>Bisa Edit Biodata</button>
                    <button type="button" class="btn btn-rounded btn-danger btn-sm me-4" data-toggle="tooltip"
                        title="Tarik hak untuk mengedit data diri peserta" id="btnCheckboxEditDataTarik"
                        style="display: none" onclick="checkBoxActionEditDataTarik()">
                        <i class="fas fa-times me-1"></i>Tarik Edit Biodata</button>
                @endif

                @if ($can_hak_edit_nik)
                    <button type="button" class="btn btn-rounded btn-success btn-sm me-1" data-toggle="tooltip"
                        title="Berikan hak untuk mengedit data NIK diri peserta" id="btnCheckboxEditDataNIKBerikan"
                        style="display: none" onclick="checkBoxActionEditDataNIKBerikan()">
                        <i class="fas fa-check me-1"></i>Bisa Edit Data NIK</button>
                    <button type="button" class="btn btn-rounded btn-danger btn-sm me-4" data-toggle="tooltip"
                        title="Tarik hak untuk mengedit data NIK diri peserta" id="btnCheckboxEditDataNIKTarik"
                        style="display: none" onclick="checkBoxActionEditDataNIKTarik()">
                        <i class="fas fa-times me-1"></i>Tarik Edit Data NIK</button>
                @endif

                @if ($can_blokir)
                    <button type="button" class="btn btn-rounded btn-danger btn-sm me-1" data-toggle="tooltip"
                        title="Tarik Blokir Data peserta" id="btnCheckboxBlokirBerikan" style="display: none"
                        onclick="checkBoxActionBlokirBerikan()">
                        <i class="fas fa-check me-1"></i> Blokir</button>
                    <button type="button" class="btn btn-rounded btn-success btn-sm me-4" data-toggle="tooltip"
                        title="Blokir Data Peserta" id="btnCheckboxBlokirTarik" style="display: none"
                        onclick="checkBoxActionBlokirTarik()">
                        <i class="fas fa-times me-1"></i>Tarik Blokir</button>
                @endif

                @if ($can_delete)
                    <button type="button" class="btn btn-rounded btn-danger btn-sm me-1" data-toggle="tooltip"
                        title="Hapus Data Yang Dipilih" id="btnCheckboxDelete" style="display: none"
                        onclick="checkBoxActionDelete()">
                        <i class="fas fa-trash me-1"></i>Hapus </button>
                @endif
            </div>
            <div class="accordion accordion-flush" id="accordionOption">
                <div class="accordion-item">
                    <h6 class="accordion-header" id="headingSix">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#filterData" aria-expanded="false" aria-controls="filterData">
                            Filter Data
                        </button>
                    </h6>
                    <div id="filterData" class="accordion-collapse collapse" aria-labelledby="headingSix"
                        data-bs-parent="#accordionOption">
                        <div class="accordion-body">
                            <form action="javascript:void(0)" id="FilterForm">
                                <div class="form-group float-start me-2 mt-lg-0">
                                    <label for="filter_domisili">Asal</label>
                                    <select class="form-control" id="filter_domisili" name="filter_domisili"
                                        style="width: 200px">
                                        <option value="">Semua</option>
                                        <option value="1">Kota Bandung</option>
                                        <option value="0">Luar Kota Bandung</option>
                                    </select>
                                </div>
                                <div style="clear: both"></div>
                                <br>
                                <h6 class="mt-2 mb-0">Biodata</h6>
                                <div class="form-group float-start me-2 mt-lg-0">
                                    <label for="filter_tanggal_lahir_dari">Tanggal Lahir Dari</label>
                                    <input type="date" class="form-control date-input-str"
                                        id="filter_tanggal_lahir_dari" name="filter_tanggal_lahir_dari"
                                        style="width: 200px" />
                                </div>
                                <div class="form-group float-start me-2 mt-lg-0">
                                    <label for="filter_tanggal_lahir_sampai">Tanggal Lahir Sampai</label>
                                    <input type="date" class="form-control date-input-str"
                                        id="filter_tanggal_lahir_sampai" name="filter_tanggal_lahir_sampai"
                                        style="width: 200px" />
                                </div>
                                <div class="form-group float-start me-2 mt-lg-0">
                                    <label for="filter_usia_saat_daftar_dari">Usia Dari</label>
                                    <input type="number" class="form-control" id="filter_usia_saat_daftar_dari"
                                        name="filter_usia_saat_daftar_dari" style="width: 200px" />
                                </div>
                                <div class="form-group float-start me-2 mt-lg-0">
                                    <label for="filter_usia_saat_daftar_sampai">Usia Sampai</label>
                                    <input type="number" class="form-control" id="filter_usia_saat_daftar_sampai"
                                        name="filter_usia_saat_daftar_sampai" style="width: 200px" />
                                </div>
                                <div class="form-group float-start me-2 mt-lg-0">
                                    <label for="filter_jenis_kelamin">Jenis Kelamin</label>
                                    <select class="form-control" id="filter_jenis_kelamin" name="filter_jenis_kelamin"
                                        style="width: 200px">
                                        <option value="">Semua</option>
                                        <option value="Laki-laki">Laki-laki</option>
                                        <option value="Perempuan">Perempuan</option>
                                    </select>
                                </div>
                                <div class="form-group float-start me-2 mt-lg-0">
                                    <label for="filter_agama">Agama</label>
                                    <select class="form-control" id="filter_agama" name="filter_agama"
                                        style="width: 200px">
                                        <option value="">Semua</option>
                                        @foreach (config('app.peserta.agamas') as $item)
                                            <option value="{{ $item }}">{{ $item }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group float-start me-2 mt-lg-0">
                                    <label for="filter_pendidikan_terakhir">Pendidikan</label>
                                    <select class="form-control" id="filter_pendidikan_terakhir"
                                        name="filter_pendidikan_terakhir" style="width: 200px">
                                        <option value="">Semua</option>
                                        @foreach (config('app.peserta.pendidikans') as $item)
                                            <option value="{{ $item }}">{{ $item }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div style="clear: both"></div>
                                <br>
                                <h6 class="mt-2 mb-0">Alamat KTP</h6>
                                <div class="form-group  float-start me-2 mt-lg-0">
                                    <label for="filter_ktp_provinsi_id" class="me-md-2">Provinsi</label>
                                    <select class="form-control select2" id="filter_ktp_provinsi_id"
                                        name="filter_ktp_provinsi_id" style="width: 200px">
                                        <option value="">Semua Provinsi</option>
                                        @foreach ($provinces as $province)
                                            <option value="{{ $province->id }}">
                                                {{ $province->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group  float-start me-2 mt-lg-0">
                                    <label for="filter_ktp_kab_kot_id" class="me-md-2">Kab/Kota</label>
                                    <select class="form-control" id="filter_ktp_kab_kot_id" name="filter_ktp_kab_kot_id"
                                        style="width: 200px">
                                        <option value="">Semua Kab/Kota</option>
                                    </select>
                                </div>
                                <div class="form-group  float-start me-2 mt-lg-0">
                                    <label for="filter_ktp_kecamatan_id" class="me-md-2">Kec.</label>
                                    <select class="form-control" id="filter_ktp_kecamatan_id"
                                        name="filter_ktp_kecamatan_id" style="width: 200px">
                                        <option value="">Semua Kec.</option>
                                    </select>
                                </div>
                                <div class="form-group  float-start me-2 mt-lg-0">
                                    <label for="filter_ktp_des_kel_id" class="me-md-2">Desa/Kel.</label>
                                    <select class="form-control" id="filter_ktp_des_kel_id" name="filter_ktp_des_kel_id"
                                        style="width: 200px">
                                        <option value="">Semua Desa/Kel.</option>
                                    </select>
                                </div>
                                <div style="clear: both"></div>
                                <br>
                                <h6 class="mt-2 mb-0">Alamat Domisili</h6>
                                <div class="form-group  float-start me-2 mt-lg-0">
                                    <label for="filter_domisili_provinsi_id" class="me-md-2">Provinsi</label>
                                    <select class="form-control select2" id="filter_domisili_provinsi_id"
                                        name="filter_domisili_provinsi_id" style="width: 200px">
                                        <option value="">Semua Provinsi</option>
                                        @foreach ($provinces as $province)
                                            <option value="{{ $province->id }}">
                                                {{ $province->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group  float-start me-2 mt-lg-0">
                                    <label for="filter_domisili_kab_kot_id" class="me-md-2">Kab/Kota</label>
                                    <select class="form-control" id="filter_domisili_kab_kot_id"
                                        name="filter_domisili_kab_kot_id" style="width: 200px">
                                        <option value="">Semua Kab/Kota</option>
                                    </select>
                                </div>
                                <div class="form-group  float-start me-2 mt-lg-0">
                                    <label for="filter_domisili_kecamatan_id" class="me-md-2">Kec.</label>
                                    <select class="form-control" id="filter_domisili_kecamatan_id"
                                        name="filter_domisili_kecamatan_id" style="width: 200px">
                                        <option value="">Semua Kec.</option>
                                    </select>
                                </div>
                                <div class="form-group  float-start me-2 mt-lg-0">
                                    <label for="filter_domisili_des_kel_id" class="me-md-2">Desa/Kel.</label>
                                    <select class="form-control" id="filter_domisili_des_kel_id"
                                        name="filter_domisili_des_kel_id" style="width: 200px">
                                        <option value="">Semua Desa/Kel.</option>
                                    </select>
                                </div>
                                <div style="clear: both"></div>
                                <br>
                                <h6 class="mt-2 mb-0">Lainnya</h6>
                                <div class="form-group float-start me-2 mt-lg-0">
                                    <label for="filter_kurasi_pernah_lulus">Pernah Lulus Kurasi</label>
                                    <select class="form-control" id="filter_kurasi_pernah_lulus"
                                        name="filter_kurasi_pernah_lulus" style="width: 200px">
                                        <option value="">Semua</option>
                                        <option value="1">Pernah</option>
                                        <option value="0">Belum</option>
                                    </select>
                                </div>
                                <div class="form-group float-start me-2 mt-lg-0">
                                    <label for="filter_blokir">Blokir</label>
                                    <select class="form-control" id="filter_blokir" name="filter_blokir"
                                        style="width: 200px">
                                        <option value="">Semua</option>
                                        <option value="1">Ya</option>
                                        <option value="0">Tidak</option>
                                    </select>
                                </div>
                                <div class="form-group float-start me-2 mt-lg-0">
                                    <label for="filter_edit_data">Bisa Edit Data Pribadi</label>
                                    <select class="form-control" id="filter_edit_data" name="filter_edit_data"
                                        style="width: 200px">
                                        <option value="">Semua</option>
                                        <option value="1">Ya</option>
                                        <option value="0">Tidak</option>
                                    </select>
                                </div>
                                <div class="form-group float-start me-2 mt-lg-0">
                                    <label for="filter_edit_data_nik">Bisa Edit Data NIK Pribadi</label>
                                    <select class="form-control" id="filter_edit_data_nik" name="filter_edit_data_nik"
                                        style="width: 200px">
                                        <option value="">Semua</option>
                                        <option value="1">Ya</option>
                                        <option value="0">Tidak</option>
                                    </select>
                                </div>
                                <div class="form-group float-start me-2 mt-lg-0">
                                    <label for="filter_jml_daftar_dari">Jml. Daftar Latsar Dari</label>
                                    <input type="number" class="form-control" id="filter_jml_daftar_dari"
                                        name="filter_jml_daftar_dari" style="width: 200px" />
                                </div>
                                <div class="form-group float-start me-2 mt-lg-0">
                                    <label for="filter_jml_daftar_sampai">Jml. Daftar Latsar Sampai</label>
                                    <input type="number" class="form-control" id="filter_jml_daftar_sampai"
                                        name="filter_jml_daftar_sampai" style="width: 200px" />
                                </div>
                                <div class="form-group float-start me-2 mt-lg-0">
                                    <label for="filter_ada_nib">Sudah Submit NIB</label>
                                    <select class="form-control" id="filter_ada_nib" name="filter_ada_nib"
                                        style="width: 200px">
                                        <option value="">Semua</option>
                                        <option value="1">Sudah</option>
                                        <option value="0">Belum</option>
                                    </select>
                                </div>
                                <div class="form-group float-start me-2 mt-lg-0">
                                    <label for="filter_ada_compro">Sudah Submit Company Profile</label>
                                    <select class="form-control" id="filter_ada_compro" name="filter_ada_compro"
                                        style="width: 200px">
                                        <option value="">Semua</option>
                                        <option value="1">Sudah</option>
                                        <option value="0">Belum</option>
                                    </select>
                                </div>
                            </form>
                            <div style="clear: both"></div>
                            <button type="submit" form="FilterForm" class="btn btn-rounded btn-sm btn-secondary mt-2"
                                data-toggle="tooltip" title="Refresh Filter Table">
                                <i class="fas fa-sync-alt me-1"></i> Terapkan filter
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <table class="table table-striped table-hover" id="tbl_main">
                <thead>
                    <tr>
                        <th>
                            <input type="checkbox" id="checkboxAll" onclick="checkBoxSetAll(this)"
                                class="form-check-input position-relative ms-1">
                        </th>
                        <th>No</th>
                        <th>Peserta</th>
                        <th>Kontak</th>
                        <th>TTL</th>
                        <th>Lainnya</th>
                        <th>Tgl. Daftar</th>
                    </tr>
                </thead>
                <tbody> </tbody>
            </table>
        </div>
    </div>

    {{-- modal --}}
    <div class="modal fade" id="modal-image">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content modal-content-demo">
                <div class="modal-header">
                    <h6 class="modal-title" id="modal-image-title">View Foto</h6><button aria-label="Close"
                        class="btn-close" data-bs-dismiss="modal"><span aria-hidden="true"></span></button>
                </div>
                <div class="modal-body">
                    <img src="" class="img-fluid" id="modal-image-element" alt="Icon Pendaftaran">
                </div>
                <div class="modal-footer">
                    <button class="btn btn-light" data-bs-dismiss="modal">
                        <i class="fas fa-times"></i>
                        Close
                    </button>
                </div>
            </div>
        </div>
    </div>
    {{-- modal --}}
    <div class="modal fade" id="modal-pdf">
        <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
            <div class="modal-content modal-content-demo">
                <div class="modal-header">
                    <h6 class="modal-title" id="modal-pdf-title">View PDF</h6><button aria-label="Close"
                        class="btn-close" data-bs-dismiss="modal"><span aria-hidden="true"></span></button>
                </div>
                <div class="modal-body">

                </div>
                <div class="modal-footer">
                    <button class="btn btn-light" data-bs-dismiss="modal">
                        <i class="fas fa-times"></i>
                        Close
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('stylesheet')
    <link rel="stylesheet" href="{{ asset_admin('plugins/datatable/css/dataTables.bootstrap5.min.css') }}" />
    <link rel="stylesheet" href="{{ asset_admin('plugins/select2/css/select2.min.css') }}" />
    <link rel="stylesheet" href="{{ asset_admin('plugins/select2/css/select2-bootstrap-5-theme.min.css') }}" />
    <style>
        .table-fotov2 {
            margin: auto;
            position: relative;
            margin: auto;
            width: 80px;
            height: 80px;
            border-radius: 4px;
            object-fit: cover;
            object-position: center;
            cursor: pointer;
            margin-right: 16px;
        }
    </style>
@endsection

@section('javascript')
    <script src="{{ asset_admin('plugins/datatable/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset_admin('plugins/datatable/js/dataTables.bootstrap5.min.js') }}"></script>
    <script src="{{ asset_admin('plugins/loading/loadingoverlay.min.js', name: 'sash') }}"></script>
    <script src="{{ asset_admin('plugins/sweet-alert/sweetalert2.all.js', name: 'sash') }}"></script>
    <script src="{{ asset_admin('plugins/select2/js/select2.min.js') }}"></script>
    <script src="{{ asset_admin('plugins/select2/js/select2-custom.js') }}"></script>
    <script src="{{ asset_admin('plugins/jquery.lazy-master/jquery.lazy.min.js', name: 'sash') }}"></script>
    @php
        $resource = resource_loader(
            blade_path: $view,
            params: [
                'can_update' => $can_update ? 'true' : 'false',
                'can_delete' => $can_delete ? 'true' : 'false',
            ],
    ); @endphp
    <script src="{{ $resource }}"></script>
@endsection
