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
                        @foreach ($latsars as $k => $latsar)
                            <option value="{{ $latsar->id }}" {{ $latsar->id == $latsar_id ? 'selected' : '' }}>
                                {{ $latsar->nama }} ({{ $latsar->kode }})
                            </option>
                        @endforeach
                    </select>
                </div>
            </form>
            <div style="clear: both"></div>
            <button type="submit" form="FilterForm" class="btn btn-rounded btn-sm btn-secondary mt-2" data-toggle="tooltip"
                title="Refresh Filter Table" onclick="getTable()">
                <i class="fas fa-sync-alt me-1"></i> Terapkan filter
            </button>
        </div>
    </div>

    <div class="card mt-3">
        <div class="card-body">
            <div class="card-title d-md-flex flex-row justify-content-between">
                <div>
                    <h6 class="mt-2">Tabel {{ $page_attr['title'] }}</h6>
                </div>
            </div>
            <table class="table table-striped table-hover w-100 datatable">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        @foreach ($kriteria as $k => $v)
                            <th data-toggle="tooltip" title="{{ $v['bobot'] }}">{{ $v['nama'] }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach ($datatable as $k => $data)
                        <tr>
                            <td>{{ $k + 1 }}</td>
                            <td>{{ $data['nama'] }}</td>
                            @foreach ($kriteria as $k => $v)
                                <td data-toggle="tooltip" title="{{ $data['nilai_' . $k . '_str'] }}">
                                    {{ $data['nilai_' . $k] }}
                                </td>
                            @endforeach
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
