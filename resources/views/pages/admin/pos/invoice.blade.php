@extends('layouts.admin.master')

@section('content')
    @php
        $can_void = auth_can(h_prefix('void'));
    @endphp
    <div class="card mt-3">
        <div class="card-body">
            <div class="card-title d-md-flex flex-row justify-content-between">
                <div>
                    <h6 class="mt-2">{{ $page_attr['title'] }}</h6>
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
                                            <select class="form-select" id="filter_status" name="filter_status">
                                                <option value="">Semua</option>
                                                <option value="PAID">Paid</option>
                                                <option value="UNPAID">Unpaid</option>
                                                <option value="CANCELLED">Cancelled</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="form-label mb-1" for="filter_payment_method">Metode Bayar</label>
                                            <select class="form-select" id="filter_payment_method"
                                                name="filter_payment_method">
                                                <option value="">Semua</option>
                                                <option value="CASH">Cash</option>
                                                <option value="TRANSFER">Transfer</option>
                                                <option value="QR">QR</option>
                                                <option value="CARD">Card</option>
                                                <option value="TEMPO">Tempo</option>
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
                        <th>No. Invoice</th>
                        <th>Tanggal</th>
                        <th>Konsumen</th>
                        <th>Metode</th>
                        <th class="text-end">Total</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>

    {{-- Modal: Invoice Detail --}}
    <div class="modal fade" id="modal-invoice-detail">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="detailTitle">Detail Invoice</h6>
                    <button aria-label="Close" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="detailBody">
                    {{-- filled via JS --}}
                </div>
                <div class="modal-footer">
                    <a href="#" target="_blank" class="btn btn-outline-primary btn-sm" id="detailBtnPrint">
                        <i class="fas fa-print me-1"></i> Print
                    </a>
                    <button class="btn btn-light btn-sm" data-bs-dismiss="modal">
                        <i class="fas fa-times"></i> Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal: Void Invoice --}}
    <div class="modal fade" id="modal-void">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h6 class="modal-title">Batalkan Invoice</h6>
                    <button aria-label="Close" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form action="javascript:void(0)" id="VoidForm">
                        <input type="hidden" id="void_id" />
                        <p>Invoice: <strong id="void_invoice_no"></strong></p>
                        <div class="form-group">
                            <label class="form-label mb-1" for="void_reason">Alasan Pembatalan <span
                                    class="text-danger">*</span></label>
                            <textarea class="form-control" id="void_reason" rows="3" required
                                placeholder="Masukkan alasan pembatalan..."></textarea>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-danger" id="btn-void" form="VoidForm">
                        <i class="fas fa-ban me-1"></i> Batalkan Invoice
                    </button>
                    <button class="btn btn-light" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('stylesheet')
    <link rel="stylesheet" href="{{ asset_admin('plugins/datatable/css/dataTables.bootstrap5.min.css') }}" />
@endsection

@section('javascript')
    <script src="{{ asset_admin('plugins/datatable/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset_admin('plugins/datatable/js/dataTables.bootstrap5.min.js') }}"></script>
    <script src="{{ asset_admin('plugins/loading/loadingoverlay.min.js', name: 'sash') }}"></script>
    <script src="{{ asset_admin('plugins/sweet-alert/sweetalert2.all.js', name: 'sash') }}"></script>
    @php
        $resource = resource_loader(
            blade_path: $view,
            params: [
                'can_void' => $can_void ? 'true' : 'false',
            ],
        );
    @endphp
    <script src="{{ $resource }}"></script>
@endsection
