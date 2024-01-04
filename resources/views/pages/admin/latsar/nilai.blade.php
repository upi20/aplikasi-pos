@extends('layouts.admin.master')

@section('content')
    <div class="card mt-3">
        <div class="card-body">
            <form action="" id="FilterForm" method="GET">
                <div class="form-group  float-start me-2 mt-lg-0">
                    <label for="angkatan" class="me-md-2">Angkatan</label>
                    <select class="form-control select2" id="angkatan" name="angkatan" style="width: 200px">
                        @foreach ($angkatans as $k => $a)
                            <option value="{{ $a }}" {{ $angkatan == $a ? 'selected' : '' }}>
                                {{ $a }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group  float-start me-2 mt-lg-0">
                    <label for="latsar_id" class="me-md-2">Pelatihan Dasar</label>
                    <select class="form-control select2" id="latsar_id" name="latsar_id" style="width: 200px">
                        @foreach ($latsars as $k => $v)
                            <option value="{{ $v->id }}" {{ $v->id == $latsar_id ? 'selected' : '' }}>
                                {{ $v->nama }} ({{ $v->kode }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group float-start me-2 mt-lg-0">
                    <label for="blokir">Diblokir</label>
                    <select class="form-control select2" id="blokir" name="blokir" style="width: 200px">
                        <option value="">Semua</option>
                        <option value="1" {{ $blokir === '1' ? 'selected' : '' }}>Ya</option>
                        <option value="0" {{ $blokir === '0' ? 'selected' : '' }}>Tidak</option>
                    </select>
                </div>
            </form>
            <div style="clear: both"></div>
            <button type="submit" form="FilterForm" class="btn btn-rounded btn-sm btn-secondary mt-2" data-toggle="tooltip"
                title="Refresh Filter Table">
                <i class="fas fa-sync-alt me-1"></i> Terapkan filter
            </button>
            <a href="{{ route(h_prefix('export')) .
                url_params_generator([
                    'latsar_id' => $latsar_id,
                    'angkatan' => $angkatan,
                    'blokir' => $blokir,
                ]) }}"
                type="button" class="btn btn-success btn-sm mt-2">
                <i class="fas fa-file-excel"></i> Export
            </a>
        </div>
    </div>
    <div class="card mt-3">
        <div class="card-body">
            <div class="card-title d-md-flex flex-row justify-content-between">
                <div>
                    <h6 class="mt-2">Tabel {{ $page_attr['title'] }}
                        | Latsar <span class="text-primary">{{ $latsar->nama }}</span>
                        Angkatan <span class="text-primary">{{ $angkatan }}</span>
                    </h6>
                </div>
            </div>
            <table class="table table-striped table-hover w-100 datatable">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        @foreach ($kriteria as $k => $v)
                            <th>{{ $v['nama'] }}</th>
                        @endforeach
                        <th>Jumlah</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($datatable as $k => $data)
                        <tr>
                            <td>{{ $k + 1 }}</td>
                            <td>
                                @if ($data->blokir)
                                    <span class="text-danger fw-bold" data-toggle="tooltip"
                                        title="{{ $data['blokir_catatan'] }}">
                                        {{ $data['nama'] }}
                                    </span>
                                @else
                                    {{ $data['nama'] }}
                                @endif
                            </td>
                            @foreach ($kriteria as $k => $v)
                                <td data-toggle="tooltip" title="{{ $data['nilai_' . $k . '_str'] }}">
                                    {{ $data['nilai_' . $k] }}
                                </td>
                            @endforeach
                            <td data-toggle="tooltip" title="{{ $data['jumlah_str'] }}">
                                {{ $data['jumlah'] }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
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
    @php $resource = resource_loader(blade_path: $view); @endphp
    <script src="{{ $resource }}"></script>
@endsection
