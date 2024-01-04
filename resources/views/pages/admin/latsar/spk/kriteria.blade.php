@extends('layouts.admin.master')

@section('content')
    <div class="row">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h6 class="mt-2">Tabel {{ $page_attr['title'] }}</h6>
                </div>
                <div class="card-body">
                    <form action="javascript:void(0)" class="ml-md-3 mb-md-3" id="MainForm">
                        <div class="row">
                            @foreach ($kriteria as $k => $v)
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label class="form-label mb-1" for="{{ $k }}">{{ $v['nama'] }}
                                            <span class="text-danger">*</span></label>
                                        <input type="number" id="{{ $k }}" name="{{ $k }}"
                                            class="form-control" placeholder="{{ $v['nama'] }}"
                                            value="{{ $v['bobot'] }}" required min="1" max="100" />
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </form>
                    <div class="text-end mt-3">
                        <button type="submit" class="btn btn-primary" form="MainForm">
                            <li class="fas fa-save mr-1"></li> Simpan Perubahan
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('javascript')
    <script src="{{ asset_admin('plugins/sweet-alert/sweetalert2.all.js', name: 'sash') }}"></script>
    @php $resource = resource_loader(blade_path: $view); @endphp
    <script src="{{ $resource }}"></script>
@endsection
