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

    <div class="card radius-10">
        <div class="card-body">
            <div>
                <h6 class="my-1 text-primary">Nilai Bobot Kriteria</h6>
            </div>
            <div class="d-flex align-items-center">
                <table class="table table-bordered">
                    <tr>
                        <td class="fw-bold">Kriteria</td>
                        @foreach ($kriteria as $k)
                            <td>
                                {{ $k['nama'] }}
                            </td>
                        @endforeach
                    </tr>
                    <tr>
                        <td class="fw-bold">Bobot</td>
                        @foreach ($kriteria as $k)
                            <td title="{{ $k['bobot'] }} / 100%" data-toggle="tooltip">
                                {{ $k['bobot'] / 100 }}
                            </td>
                        @endforeach
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <div class="card radius-10 border-start border-0 border-4 border-primary mt-4">
        <div class="card-body">
            <div class="d-flex align-items-center">
                <div>
                    <h6 class="my-1 text-primary">Perhitungan dengan metode simple additive weighting (SAW)</h6>
                </div>
            </div>
        </div>
    </div>

    @php
        $index = 0;
        $data = $saw[$index++];
    @endphp
    <div class="card mt-3">
        <div class="card-body">
            <div class="card-title d-md-flex flex-row justify-content-between">
                <div>
                    <h6 class="mt-2 text-uppercase">1. Membuat matriks keputusan</h6>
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
                    @foreach ($data['body'] as $k => $b)
                        <tr>
                            <td>{{ $k + 1 }}</td>
                            <td>{{ $b['nama'] }}</td>
                            @foreach ($kriteria as $k => $v)
                                <td data-toggle="tooltip" title="{{ $b["nilai_{$k}_str"] }}">
                                    {{ $b["nilai_$k"] }}
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <th></th>
                        <th>Max</th>
                        @foreach ($kriteria as $k => $v)
                            <th>{{ $data['max'][$k] }}</th>
                        @endforeach
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    @php $data = $saw[$index++]; @endphp
    <div class="card mt-3">
        <div class="card-body">
            <div class="card-title d-md-flex flex-row justify-content-between">
                <div>
                    <h6 class="mt-2 text-uppercase">2. Dibagi nilai tertinggi</h6>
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
                    @foreach ($data['body'] as $k => $b)
                        <tr>
                            <td>{{ $k + 1 }}</td>
                            <td>{{ $b['nama'] }}</td>
                            @foreach ($kriteria as $k => $v)
                                <td data-toggle="tooltip" title="{{ $b["nilai_{$k}_str"] }}">
                                    {{ $b["nilai_$k"] }}
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    @php $data = $saw[$index++]; @endphp
    <div class="card mt-3">
        <div class="card-body">
            <div class="card-title d-md-flex flex-row justify-content-between">
                <div>
                    <h6 class="mt-2 text-uppercase">3. Dikali bobot kriteria</h6>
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
                    @foreach ($data['body'] as $k => $b)
                        <tr>
                            <td>{{ $k + 1 }}</td>
                            <td>{{ $b['nama'] }}</td>
                            @foreach ($kriteria as $k => $v)
                                <td data-toggle="tooltip" title="{{ $b["nilai_{$k}_str"] }}">
                                    {{ $b["nilai_$k"] }}
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    @php $data = $saw[$index++]; @endphp
    <div class="card mt-3">
        <div class="card-body">
            <div class="card-title d-md-flex flex-row justify-content-between">
                <div>
                    <h6 class="mt-2 text-uppercase">4. Dijumlahkan untuk mendapatkan hasil</h6>
                    <small>Nilai dari setiap alternatif di jumlahkan kemudian hasilnya di buat ranking</small>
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
                        <th>Total</th>
                        <th>Peringkat</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($data['body'] as $k => $b)
                        <tr>
                            <td>{{ $k + 1 }}</td>
                            <td>{{ $b['nama'] }}</td>
                            @foreach ($kriteria as $k => $v)
                                <td data-toggle="tooltip" title="{{ $b["nilai_{$k}_str"] }}">
                                    {{ $b["nilai_$k"] }}
                                </td>
                            @endforeach
                            <td data-toggle="tooltip" title="{{ $b['total_str'] }}">
                                {{ $b['total'] }}
                            </td>
                            <td>{{ $b['rank'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>


    <div class="card radius-10 border-start border-0 border-4 border-primary mt-4">
        <div class="card-body">
            <div class="d-flex align-items-center">
                <div>
                    <h6 class="my-1 text-primary">Perhitungan dengan metode weight product (WP)</h6>
                </div>
            </div>
        </div>
    </div>

    @php
        $index = 0;
        $data = $wp[$index++];
    @endphp
    <div class="card mt-3">
        <div class="card-body">
            <div class="card-title d-md-flex flex-row justify-content-between">
                <div>
                    <h6 class="mt-2 text-uppercase">1. Membuat matriks keputusan</h6>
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
                    @foreach ($data['body'] as $k => $b)
                        <tr>
                            <td>{{ $k + 1 }}</td>
                            <td>{{ $b['nama'] }}</td>
                            @foreach ($kriteria as $k => $v)
                                <td data-toggle="tooltip" title="{{ $b["nilai_{$k}_str"] }}">
                                    {{ $b["nilai_$k"] }}
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    @php $data = $wp[$index++]; @endphp
    <div class="card mt-3">
        <div class="card-body">
            <div class="card-title d-md-flex flex-row justify-content-between">
                <div>
                    <h6 class="mt-2 text-uppercase">2. Nilai asli kriteria di pangkat bobot kriteria </h6>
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
                        <th>Jumlah</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($data['body'] as $k => $b)
                        <tr>
                            <td>{{ $k + 1 }}</td>
                            <td>{{ $b['nama'] }}</td>
                            @foreach ($kriteria as $k => $v)
                                <td data-toggle="tooltip" title="{{ $b["nilai_{$k}_str"] }}">
                                    {{ $b["nilai_$k"] }}
                                </td>
                            @endforeach
                            <td data-toggle="tooltip" title="{{ $b['total_str'] }}">
                                {{ $b['total'] }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <th></th>
                        <th colspan="{{ count($kriteria) }}">Total</th>
                        <th>{{ $data['total'] }}</th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    @php $data = $wp[$index++]; @endphp
    <div class="card mt-3">
        <div class="card-body">
            <div class="card-title d-md-flex flex-row justify-content-between">
                <div>
                    <h6 class="mt-2 text-uppercase">
                        3. Nilai vektor dibagi Jumlah total
                    </h6>
                    <small>Nilai vektor jumlah per alternatif dibagi Jumlah total kemudian hasilnya di buat
                        ranking</small>
                </div>
            </div>
            <table class="table table-striped table-hover w-100 datatable">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Total</th>
                        <th>Peringkat</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($data['body'] as $k => $b)
                        <tr>
                            <td>{{ $k + 1 }}</td>
                            <td>{{ $b['nama'] }}</td>
                            <td data-toggle="tooltip" title="{{ $b['total_str'] }}">
                                {{ $b['total'] }}
                            </td>
                            <td>{{ $b['rank'] }}</td>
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
