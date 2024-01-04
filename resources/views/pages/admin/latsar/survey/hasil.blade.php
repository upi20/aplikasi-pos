@extends('layouts.admin.master')

@section('content')
    @php
        $can_update = auth_can(h_prefix('update'));
    @endphp

    <div class="card ">
        <div class="card-header d-md-flex flex-row justify-content-between">
            <div>
                <h6 class="mt-2">Hasil {{ $kegiatan->nama }} |
                    Latsar <span class="text-primary">{{ $kegiatan->latsar->nama }}</span>
                    Angkatan <span class="text-primary">{{ $kegiatan->angkatan }}</span>
                </h6>
            </div>
            <div>
                <a href="{{ route(h_prefix(param: 'kegiatan', min: 2)) }}" class="btn btn-secondary btn-sm">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
                <a href="{{ route(h_prefix(param: 'format', min: 1), $kegiatan->slug) }}" type="button"
                    class="btn btn-success btn-sm">
                    <i class="fas fa-file-excel"></i> Export
                </a>
            </div>
        </div>
        <div class="card-body">
            <div class="accordion accordion-flush" id="accordionOption">
                <div class="accordion-item">
                    <h6 class="accordion-header" id="headingSix">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#filterData" aria-expanded="false" aria-controls="filterData">
                            Lihat Tabel Pertanyaan
                        </button>
                    </h6>
                    <div id="filterData" class="accordion-collapse collapse" aria-labelledby="headingSix"
                        data-bs-parent="#accordionOption">
                        <div class="accordion-body">
                            <table class="table table-striped table-hover w-100">
                                <thead>
                                    <tr>
                                        <th class="text-center">Nomor</th>
                                        <th class="text-center">Pertanyaan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($datatable['header'] as $pertanyaan)
                                        <tr>
                                            <td>
                                                {{ $pertanyaan['nomor'] }}
                                            </td>
                                            <td>
                                                {{ $pertanyaan['pertanyaan'] }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <table class="table table-striped table-hover w-100" id="tbl_main">
                <thead>
                    <tr>
                        <th rowspan="2" class="text-center fw-bold align-middle">No</th>
                        <th rowspan="2" class="text-center fw-bold align-middle">Peserta</th>
                        <th colspan="{{ count($datatable['header']) }}" class="text-center fw-bold align-middle">
                            Pertanyaan
                        </th>
                    </tr>
                    <tr>
                        @foreach ($datatable['header'] as $pertanyaan)
                            <th data-toggle="tooltip" title="{{ $pertanyaan['pertanyaan'] }}" class="text-center">
                                {{ $pertanyaan['nomor'] }}
                            </th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach ($datatable['body'] as $body)
                        <tr>
                            <td></td>
                            @if ($body['blokir'])
                                <td class="text-danger fw-bold" data-toggle="tooltip"
                                    title="{{ $body['blokir_catatan'] }}">
                                    {{ $body['nama'] }}
                                </td>
                            @else
                                <td>
                                    {{ $body['nama'] }}
                                </td>
                            @endif

                            @if (is_null($body['jawabans']))
                                @for ($i = 1; $i <= count($datatable['header']); $i++)
                                    <td></td>
                                @endfor
                            @endif

                            @foreach ($body['jawabans'] ?? [] as $jawaban)
                                <td>
                                    <span class="d-none">
                                        {{ $jawaban['nilai'] }}
                                    </span>
                                    <span class="{{ $jawaban['jawaban'] != null ? 'text-nowrap' : '' }}">
                                        @if ($jawaban['jawaban'] != null)
                                            <i class="fas fa-circle me-1 text-{{ $jawaban['warna'] }}"></i>
                                        @endif
                                        {{ $jawaban['nilai'] }}
                                    </span>
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="modal fade" id="modal-default">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content modal-content-demo">
                <div class="modal-header">
                    <h6 class="modal-title" id="modal-default-title"></h6>
                    <button aria-label="Close" class="btn-close" data-bs-dismiss="modal"><span
                            aria-hidden="true"></span></button>
                </div>
                <div class="modal-body">
                    <form action="javascript:void(0)" id="MainForm" name="MainForm" method="POST"
                        enctype="multipart/form-data">
                        <input type="hidden" name="id" id="id">
                        <div class="form-group">
                            <label class="form-label mb-1" for="nama">Nama <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="nama" name="nama" placeholder="Nama"
                                readonly />
                            <input type="hidden" id="peserta_latsar_id" name="peserta_latsar_id">
                        </div>
                        <hr>
                        <div id="myForm">

                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary" id="btn-save" form="MainForm">
                        <li class="fas fa-save mr-1"></li> Simpan Perubahan
                    </button>
                    <button class="btn btn-light" data-bs-dismiss="modal">
                        <i class="fas fa-times"></i>
                        Close
                    </button>
                </div>
            </div>
        </div>
    </div>


    <div class="modal fade" id="modal-import">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content modal-content-demo">
                <div class="modal-header">
                    <h6 class="modal-title" id="modal-import-title"></h6>
                    <button aria-label="Close" class="btn-close" data-bs-dismiss="modal">
                        <span aria-hidden="true"></span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="javascript:void(0)" id="ImportForm" name="ImportForm" method="POST"
                        enctype="multipart/form-data">
                        <div class="form-group">
                            <div class="flex">
                                <label class="form-label mb-1" for="file">File Excel</label>
                            </div>
                            <input type="file" class="form-control" id="file" name="file"
                                accept="application/vnd.ms-office,application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet"
                                required />
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary" id="btn-save-import" form="ImportForm">
                        <li class="fas fa-save mr-1"></li> Simpan
                    </button>
                    <button class="btn btn-light" data-bs-dismiss="modal">
                        <i class="fas fa-times"></i>
                        Tutup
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
@endsection

@section('javascript')
    <script src="{{ asset_admin('plugins/datatable/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset_admin('plugins/datatable/js/dataTables.bootstrap5.min.js') }}"></script>
    <script src="{{ asset_admin('plugins/loading/loadingoverlay.min.js', name: 'sash') }}"></script>
    <script src="{{ asset_admin('plugins/sweet-alert/sweetalert2.all.js', name: 'sash') }}"></script>
    <script src="{{ asset_admin('plugins/select2/js/select2.min.js') }}"></script>
    <script src="{{ asset_admin('plugins/select2/js/select2-custom.js') }}"></script>
    @php
        $resource = resource_loader(
            blade_path: $view,
            params: [
                'can_update' => $can_update ? 'true' : 'false',
            ],
        );
    @endphp
    <script src="{{ $resource }}"></script>
@endsection
