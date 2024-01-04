@extends('layouts.admin-full.master')

@section('content')
    <input type="hidden" id="kegiatan_id" value="{{ $kegiatan->id }}">
    <div class="card mt-3">
        <div class="card-header d-md-flex flex-row justify-content-between">
            <div class="d-md-flex flex-row">
                <div>
                    <a href="{{ route(h_prefix('kegiatan', min: 3)) }}" class="btn btn-secondary btn-sm me-2">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>
                <h6 class="mt-1">Ruang Tunggu Kuis {{ $kegiatan->nama }} | {{ $kegiatan->latsar->nama }}</h6>
            </div>
            <div>
                <button class="btn btn-primary btn-sm" id="btn-buka-ruang" onclick="setStatus(2,this)"
                    data-alert="akan membuka ruang tunggu kuis" style="{{ $kegiatan->dibuka == 0 ? '' : 'display:none' }}">
                    <i class="fas fa-door-open"></i> Buka Ruang Kuis
                </button>
                <button class="btn btn-warning btn-sm" id="btn-tutup-ruang" onclick="setStatus(0,this)"
                    data-alert="akan menutup ruang tunggu kuis" style="{{ $kegiatan->dibuka == 2 ? '' : 'display:none' }}">
                    <i class="fas fa-door-closed"></i> Tutup Ruang Kuis
                </button>
                <button class="btn btn-danger btn-sm" id="btn-buka-kuis" onclick="setStatus(1,this)"
                    data-alert="akan memulai kuis" style="{{ $kegiatan->dibuka == 2 ? '' : 'display:none' }}">
                    <i class="fas fa-step-backward"></i> Mulai Kuis
                </button>
                <a class="btn btn-warning btn-sm" id="btn-display"
                    style="{{ $kegiatan->dibuka == 1 ? '' : 'display:none' }}"
                    href="{{ route(h_prefix(min: 2), $kegiatan->slug) }}">
                    <i class="fas fa-desktop"></i>
                    Skor Peserta
                </a>
                <button class="btn btn-danger btn-sm" id="btn-tutup-kuis" onclick="setStatus(0,this)"
                    data-alert="akan menutup kuis" style="{{ $kegiatan->dibuka == 1 ? '' : 'display:none' }}">
                    <i class="fas fa-ban"></i> Tutup Kuis
                </button>
            </div>
        </div>
        <div class="card-body">
            <div class="d-flex flex-row justify-content-between" id="presentase">

            </div>
            <div id="container" class="row"> </div>
        </div>
    </div>
@endsection

@section('stylesheet')
    <style>
        .peserta-img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            border: 0 solid #e5e5e5;
            padding: 0;
            object-fit: cover;
        }

        @media only screen and (min-width: 1400px) {
            .peserta-img {
                width: 100px;
                height: 100px;
                border-radius: 50%;
                border: 0 solid #e5e5e5;
                padding: 0;
                object-fit: cover;
            }
        }
    </style>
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
                        $('#presentase').html(`<div class="progress mb-3 w-100 me-2" style="height: 45px">
                                <div class="progress-bar" role="progressbar" style="width: ${data.persen}%; font-size:2em " aria-valuenow="${data.persen}"
                                    aria-valuemin="0" aria-valuemax="100">${Math.floor(data.persen)}%</div>
                            </div> <div style="font-size:2em"> ${data.total_masuk}/${data.total_peserta} </div>`);
                        let str_html = ``;
                        data.datas.forEach((peserta, i) => {
                            str_html += `<div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-2 col-xxl-1">
                                <div class="card ${peserta.in ? '':'bg-danger'}">
                                    <div class="card-body text-center">
                                        <img src="${peserta.foto}" alt="${peserta.nama}" class="peserta-img">
                                        <h6 class="mt-3">${peserta.nama}</h6>
                                        ${peserta.ket? `<span>${peserta.ket}</span>`:''}
                                    </div>
                                </div>
                            </div>`;
                        });
                        $('#container').html(str_html);
                    },
                    complete: function() {
                        setSpinner();
                        setTimeout(() => {
                            refreshDisplay();
                        }, 2000);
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

        function setStatus(dibuka, el) {
            const text = el.dataset.alert;
            const kegiatan_id = $('#kegiatan_id').val();
            swal.fire({
                title: 'Apakah anda yakin?',
                text: `Apakah anda yakin ${text??''}?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes'
            }).then(function(result) {
                const form = new FormData();
                form.append('kegiatan_id', kegiatan_id);
                form.append('dibuka', dibuka);
                if (result.value) {
                    $.ajax({
                        url: `{{ route(h_prefix('set_dibuka', 2)) }}`,
                        type: 'POST',
                        data: form,
                        cache: false,
                        contentType: false,
                        processData: false,
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        beforeSend: function() {
                            swal.fire({
                                title: 'Please Wait..!',
                                text: 'Is working..',
                                onOpen: function() {
                                    Swal.showLoading()
                                }
                            });
                        },
                        success: function(data) {
                            Swal.fire({
                                position: 'center',
                                icon: 'success',
                                title: 'Data berhasil disimpan',
                                showConfirmButton: false,
                                timer: 1500
                            })
                            setBtnStatus(dibuka);
                        },
                        complete: function() {
                            swal.hideLoading();
                        },
                        error: function(jqXHR, textStatus, errorThrown) {
                            swal.hideLoading();
                            const res = jqXHR.responseJSON ?? {};
                            Swal.fire({
                                position: 'center',
                                icon: 'error',
                                text: res.message ?? 'Something went wrong',
                                showConfirmButton: true,
                            })
                        }
                    });
                }
            });
        }

        function setBtnStatus(dibuka) {
            const btnBukaRuang = $('#btn-buka-ruang');
            const btnTutupRuang = $('#btn-tutup-ruang');
            const btnBukaKuis = $('#btn-buka-kuis');
            const btnTutupKuis = $('#btn-tutup-kuis');
            const btnDisplay = $('#btn-display');

            if (dibuka == 1) {
                btnBukaRuang.hide();
                btnTutupRuang.hide();
                btnBukaKuis.hide();
                btnTutupKuis.fadeIn();
                btnDisplay.fadeIn();

                // redirect ke mnitor
                setTimeout(() => {
                    window.location.href = `{{ route(h_prefix(min: 2), $kegiatan->slug) }}`;
                }, 2000);

            } else if (dibuka == 2) {
                btnBukaRuang.hide();
                btnTutupRuang.fadeIn();
                btnBukaKuis.fadeIn();
                btnTutupKuis.hide();
                btnDisplay.hide();
            } else {
                btnBukaRuang.fadeIn();
                btnTutupRuang.hide();
                btnBukaKuis.hide();
                btnTutupKuis.hide();
                btnDisplay.hide();
            }
        }
    </script>
@endsection
