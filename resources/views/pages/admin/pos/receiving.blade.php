@extends('layouts.admin.master')

@section('content')
    @php
        $can_insert = auth_can(h_prefix('store'));
        $can_submit = auth_can(h_prefix('submit'));
        $can_cancel = auth_can(h_prefix('cancel'));
        $can_items  = auth_can(h_prefix('items'));
    @endphp
    <div class="card mt-3">
        <div class="card-body">
            <div class="card-title d-md-flex flex-row justify-content-between">
                <div>
                    <h6 class="mt-2">{{ $page_attr['title'] }}</h6>
                </div>
                <div>
                    @if ($can_insert)
                        <button type="button" class="btn btn-rounded btn-primary btn-sm" data-bs-effect="effect-scale"
                            data-bs-toggle="modal" href="#modal-create" data-target="#modal-create">
                            <i class="fas fa-plus"></i> Buat Penerimaan
                        </button>
                    @endif
                </div>
            </div>
            <hr class="mt-1 mb-0" />

            {{-- Filter --}}
            <div class="accordion accordion-flush" id="accordionOption">
                <div class="accordion-item">
                    <h6 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#filterData">
                            Filter Data
                        </button>
                    </h6>
                    <div id="filterData" class="accordion-collapse collapse">
                        <div class="accordion-body">
                            <form action="javascript:void(0)" id="FilterForm">
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="form-label mb-1" for="filter_status">Status</label>
                                            <select class="form-select" id="filter_status">
                                                <option value="">Semua</option>
                                                @foreach ($statuses as $st)
                                                    <option value="{{ $st }}">{{ $st }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="form-label mb-1" for="filter_supplier">Supplier</label>
                                            <select class="form-select" id="filter_supplier">
                                                <option value="">Semua</option>
                                                @foreach ($suppliers as $sup)
                                                    <option value="{{ $sup->id }}">{{ $sup->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="form-label mb-1" for="filter_date_from">Dari Tanggal</label>
                                            <input type="date" class="form-control" id="filter_date_from" />
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="form-label mb-1" for="filter_date_to">Sampai Tanggal</label>
                                            <input type="date" class="form-control" id="filter_date_to" />
                                        </div>
                                    </div>
                                </div>
                            </form>
                            <button type="submit" form="FilterForm"
                                class="btn btn-rounded btn-sm btn-secondary mt-2">
                                <i class="fas fa-sync-alt me-1"></i> Terapkan filter
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <table class="table table-striped table-hover" id="tbl_main">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>No. Penerimaan</th>
                        <th>Tanggal</th>
                        <th>Supplier</th>
                        <th>Status</th>
                        <th>Jumlah Item</th>
                        <th>Total Qty</th>
                        <th>Dibuat Oleh</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>

    {{-- Modal: Create Receiving --}}
    <div class="modal fade" id="modal-create">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title">Buat Penerimaan Barang</h6>
                    <button aria-label="Close" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form action="javascript:void(0)" id="CreateForm">
                        <div class="form-group mb-3">
                            <label class="form-label mb-1" for="create_supplier">Supplier</label>
                            <select class="form-select" id="create_supplier">
                                <option value="">-- Tanpa Supplier --</option>
                                @foreach ($suppliers as $sup)
                                    <option value="{{ $sup->id }}">{{ $sup->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label mb-1" for="create_notes">Catatan</label>
                            <textarea class="form-control" id="create_notes" rows="3"
                                placeholder="Catatan opsional..."></textarea>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary" form="CreateForm">
                        <i class="fas fa-save me-1"></i> Buat
                    </button>
                    <button class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal: Detail / Edit Receiving --}}
    <div class="modal fade" id="modal-detail">
        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="detailTitle">Detail Penerimaan Barang</h6>
                    <button aria-label="Close" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="detailBody">
                    {{-- filled via JS --}}
                </div>
                <div class="modal-footer" id="detailFooter">
                    <button class="btn btn-light btn-sm" data-bs-dismiss="modal">
                        <i class="fas fa-times"></i> Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('stylesheet')
    <link rel="stylesheet" href="{{ asset_admin('plugins/datatable/css/dataTables.bootstrap5.min.css') }}" />
    <link rel="stylesheet" href="{{ asset_admin('plugins/select2/css/select2.min.css', name: 'sash') }}" />
    <link rel="stylesheet"
        href="{{ asset_admin('plugins/select2/css/select2-bootstrap-5-theme.min.css', name: 'sash') }}" />
@endsection

@section('javascript')
    <script src="{{ asset_admin('plugins/datatable/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset_admin('plugins/datatable/js/dataTables.bootstrap5.min.js') }}"></script>
    <script src="{{ asset_admin('plugins/loading/loadingoverlay.min.js', name: 'sash') }}"></script>
    <script src="{{ asset_admin('plugins/sweet-alert/sweetalert2.all.js', name: 'sash') }}"></script>
    <script src="{{ asset_admin('plugins/select2/js/select2.full.min.js', name: 'sash') }}"></script>
    <script>
        const products = @json($products);
        const suppliers = @json($suppliers);
    </script>
    @php
        $resource = resource_loader(
            blade_path: $view,
            params: [
                'can_insert' => $can_insert ? 'true' : 'false',
                'can_submit' => $can_submit ? 'true' : 'false',
                'can_cancel' => $can_cancel ? 'true' : 'false',
                'can_items'  => $can_items ? 'true' : 'false',
            ],
        );
    @endphp
    <script src="{{ $resource }}"></script>
@endsection
