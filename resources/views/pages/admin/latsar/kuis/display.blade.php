@extends('layouts.admin-full.master')

@section('content')
    <div class="card mt-3">
        <div class="card-body">
            <div class="card-title d-md-flex flex-row justify-content-between">
                <h6 class="mt-2">Kuis {{ $kegiatan->nama }} | {{ $kegiatan->latsar->nama }}</h6>
                <div>
                    <a href="{{ route(h_prefix(param: 'waiting', min: 1), $kegiatan->slug) }}"
                        class="btn btn-secondary btn-sm">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>
            </div>
            <div id="container">
            </div>
        </div>
    </div>
@endsection

@section('stylesheet')
@endsection

@section('javascript')
    <script src="{{ asset_admin('plugins/sweet-alert/sweetalert2.all.js', name: 'sash') }}"></script>
    <script>
        $(document).ready(function() {
            function refreshDisplay() {
                $.ajax({
                    url: '{{ $route }}',
                    type: 'GET',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: null,
                    beforeSend: function() {
                        setSpinner(true);
                    },
                    success: function(data) {
                        let str_html = '';
                        data.forEach((peserta, i) => {
                            str_html += `<hr><div class="d-flex flex-row justify-content-between"><h6>${i+1}. ${peserta.nama}</h6><h6>${peserta.total}</h6></div>
                            <div class="d-flex flex-row">
                                <img src="${peserta.foto}" class="user-img me-3" alt="${peserta.nama}">
                                <div class="progress w-100" style="height:42px;">
                                    <div class="progress-bar bg-primary" role="progressbar" style="width: ${peserta.benar}%" aria-valuenow="${peserta.benar}" aria-valuemin="0" aria-valuemax="100"></div>
                                    <div class="progress-bar bg-danger" role="progressbar" style="width: ${peserta.salah}%" aria-valuenow="${peserta.salah}" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                            </div>`;
                        });
                        $('#container').html(str_html);
                    },
                    complete: function() {
                        setSpinner();
                        setTimeout(() => {
                            refreshDisplay();
                        }, 1000);
                    },
                    error: function(jqXHR, textStatus, errorThrown) {
                        setSpinner();
                        swal.hideLoading();
                        swal.fire("!Opps ", "Something went wrong, try again later", "error");
                    }
                });
            }
            refreshDisplay();
        });
    </script>
@endsection
