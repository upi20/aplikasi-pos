@extends('layouts.admin.master')

@section('content')
    <div class="row">
        <div class="col-lg-4">
            <div class="card mt-3">
                <div class="card-header">
                    <div class="d-lg-flex flex-row justify-content-between">
                        <h4 class="mt-2">
                            <i class="fas fa-clipboard-list me-2"></i>
                            {{ $tugas->nama }}
                        </h4>
                        <h6 class="mt-2">
                            (<span class="text-{{ $tugas->dibukaClass() }}">{{ $tugas->dibukaText() }}</span>)
                        </h6>
                    </div>
                    <p class="text-secondary">
                        {{ carbon_parse($tugas->tanggal, 'd F Y') }}
                        @if ($tugas->nilai_pertama)
                            <b>(Pengumpulan {{ $tugas->nilai_pertama }} Poin)</b>
                        @endif
                    </p>
                </div>
                <div class="card-body">
                    {!! $tugas->deskripsi !!}

                    @if ($tugas->lampiran)
                        @if (str_contains($tugas->lampiran, '.pdf'))
                            <iframe src="{{ $tugas->lampiranUrl() }}" style="width: 100%; min-height: 600px"></iframe>
                            <br>
                        @endif
                        <a href="{{ $tugas->lampiranUrl() }}">Download Lampiran</a>
                    @endif
                </div>
            </div>
            @if ($bisaKirimTugas)
                <div class="card">
                    <div class="card-header">
                        <h6>Form Pemeriksa Tugas</h6>
                    </div>
                    <div class="card-body">
                        <form action="javascript:void(0)" id="MainForm" name="MainForm" method="POST"
                            enctype="multipart/form-data">

                            <input type="hidden" name="tugas_id" id="tugas_id" value="{{ $pesertaTugas->id }}">

                            <div class="form-group">
                                <label class="form-label fw-bold mb-1" for="status">Hasil Pemeriksaan</label>
                                <select id="status" name="status" class="form-control">
                                    <option value="1">
                                        Revisi/Perbaikan
                                    </option>
                                    <option value="2">
                                        Diterima
                                    </option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="catatan" class="form-label fw-bold mb-1">Catatan</label>
                                <textarea class="form-control" id="catatan" name="catatan" rows="3"
                                    placeholder="Silahkan berikan catatan bila diperlukan."></textarea>
                            </div>
                            <div class="form-group" id="nilai-container" style="display: none">
                                <label for="catatan" class="form-label fw-bold mb-1">Nilai</label>
                                <input type="number" class="form-control" id="nilai" name="nilai" value="0">
                            </div>

                            <br>
                            <button type="submit" class="btn btn-primary" id="btn-save" form="MainForm">
                                <li class="fas fa-save mr-1"></li> Kirim
                            </button>
                        </form>
                    </div>
                </div>
            @endif
        </div>

        @if (count($submits))
            <div class="col-lg-8">
                <h5 class="font-weight-light text-center text-muted py-3">Riwayat Submit Tugas</h5>
                @foreach ($submits as $k => $submit)
                    {{-- awal --}}
                    @if ($k == 0)
                        <div class="row">
                            <!-- timeline item 1 left dot -->
                            <div class="col-auto text-center flex-column d-sm-flex">
                                <div class="row h-50">
                                    <div class="col">&nbsp;</div>
                                    <div class="col">&nbsp;</div>
                                </div>
                                <h5 class="m-2">
                                    <span class="badge rounded-pill bg-primary border">&nbsp;</span>
                                </h5>
                                <div class="row h-50">
                                    <div class="col border-end">&nbsp;</div>
                                    <div class="col">&nbsp;</div>
                                </div>
                            </div>
                            <!-- timeline item 1 event content -->
                            <div class="col py-2">
                                <div class="card radius-15 shadow">
                                    <div class="card-body">
                                        <div class="float-end">
                                            <span class="mb-1">
                                                <i class="fas fa-circle text-{{ $submit->statusClass() }}"></i>
                                                {{ $submit->statusText() }}
                                            </span>
                                            @if ($submit->status != 0 && $tugas->dibuka == 1)
                                                <div class="text-end">
                                                    <button type="button" class="btn btn-danger btn-sm my-1"
                                                        onclick="pembatalanFunc({{ $submit->id }})">
                                                        <i class="fas fa-times"></i> Batalkan Review
                                                    </button>
                                                </div>
                                            @endif
                                        </div>
                                        <h5 class="card-title text-primary">
                                            {{ carbon_parse($submit->waktu, 'd F Y H:i:s') }}
                                        </h5>

                                        @if ($submit->catatan)
                                            <small data-toggle="tooltip" title="Catatan">
                                                <i class="fas fa-user-edit me-1"></i>
                                                {!! findUrl($submit->catatan) !!}
                                            </small>
                                            <br>
                                        @endif

                                        @if ($submit->nilai_khusus)
                                            <small data-toggle="tooltip" title="{{ $tugas->nilai_khusus_title }}">
                                                <i class="far fa-file me-2"></i>{{ $tugas->nilai_khusus_title }}:
                                                {{ $submit->nilai_khusus }}
                                            </small>
                                            <br>
                                        @endif

                                        @if ($submit->lampiran)
                                            @if (str_contains($submit->lampiran, '.pdf'))
                                                <iframe src="{{ $submit->lampiranUrl() }}"
                                                    style="width: 100%; min-height: 600px"></iframe>
                                                <br>
                                            @endif
                                            <a href="{{ $submit->lampiranUrl() }}">Download Lampiran</a>
                                        @endif

                                        @if ($submit->status_catatan || $submit->status_oleh || $submit->status_waktu)
                                            <div class="ms-2">
                                                <hr class="mb-0 mt-1">
                                                {{ carbon_parse($submit->status_waktu, 'd F Y H:i:s') }}
                                                <div>
                                                    @if ($submit->status_oleh)
                                                        <span><b>Reviewer</b>:
                                                            {{ $submit->reviewer ? $submit->reviewer->name : '' }}
                                                        </span>
                                                    @endif

                                                    @if ($submit->status_catatan !== null)
                                                        <p class="mb-1"><b>Catatan</b>: {!! findUrl($submit->status_catatan) !!}</p>
                                                    @endif
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                        @continue
                    @endif

                    {{-- tengah --}}
                    @if ($k != $submits->count() - 1)
                        <div class="row">
                            <div class="col-auto text-center flex-column d-sm-flex">
                                <div class="row h-50">
                                    <div class="col border-end">&nbsp;</div>
                                    <div class="col">&nbsp;</div>
                                </div>
                                <h5 class="m-2">
                                    <span class="badge rounded-pill bg-light border">&nbsp;</span>
                                </h5>
                                <div class="row h-50">
                                    <div class="col border-end">&nbsp;</div>
                                    <div class="col">&nbsp;</div>
                                </div>
                            </div>
                            <div class="col py-2">
                                <div class="card radius-15">
                                    <div class="card-body">
                                        <div class="float-end">
                                            <span class="mb-1">
                                                <i class="fas fa-circle text-{{ $submit->statusClass() }}"></i>
                                                {{ $submit->statusText() }}
                                            </span>
                                        </div>
                                        <h5 class="card-title">
                                            {{ carbon_parse($submit->waktu, 'd F Y H:i:s') }}
                                        </h5>

                                        @if ($submit->catatan)
                                            <small data-toggle="tooltip" title="Catatan">
                                                <i class="fas fa-user-edit me-1"></i>
                                                {!! findUrl($submit->catatan) !!}
                                            </small>
                                            <br>
                                        @endif

                                        @if ($submit->nilai_khusus)
                                            <small data-toggle="tooltip" title="{{ $tugas->nilai_khusus_title }}">
                                                <i class="far fa-file me-2"></i>{{ $tugas->nilai_khusus_title }}:
                                                {{ $submit->nilai_khusus }}
                                            </small>
                                            <br>
                                        @endif

                                        @if ($submit->lampiran)
                                            <a href="{{ $submit->lampiranUrl() }}">Download Lampiran</a>
                                        @endif

                                        @if ($submit->status_catatan || $submit->status_oleh || $submit->status_waktu)
                                            <div class="ms-2">
                                                <hr class="mb-0 mt-1">
                                                {{ carbon_parse($submit->status_waktu, 'd F Y H:i:s') }}
                                                <div>
                                                    @if ($submit->status_oleh)
                                                        <span><b>Reviewer</b>:
                                                            {{ $submit->reviewer ? $submit->reviewer->name : '' }}
                                                        </span>
                                                    @endif

                                                    @if ($submit->status_catatan !== null)
                                                        <p class="mb-1"><b>Catatan</b>: {!! findUrl($submit->status_catatan) !!}</p>
                                                    @endif
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                        @continue
                    @endif

                    {{-- akhir --}}
                    <div class="row">
                        <div class="col-auto text-center flex-column d-sm-flex">
                            <div class="row h-50">
                                <div class="col border-end">&nbsp;</div>
                                <div class="col">&nbsp;</div>
                            </div>
                            <h5 class="m-2">
                                <span class="badge rounded-pill bg-light border">&nbsp;</span>
                            </h5>
                            <div class="row h-50">
                                <div class="col">&nbsp;</div>
                                <div class="col">&nbsp;</div>
                            </div>
                        </div>
                        <div class="col py-2">
                            <div class="card radius-15">
                                <div class="card-body">
                                    <div class="float-end">
                                        <span class="mb-1">
                                            <i class="fas fa-circle text-{{ $submit->statusClass() }}"></i>
                                            {{ $submit->statusText() }}
                                        </span>
                                    </div>
                                    <h5 class="card-title">
                                        {{ carbon_parse($submit->waktu, 'd F Y H:i:s') }}
                                    </h5>


                                    @if ($submit->catatan)
                                        <small data-toggle="tooltip" title="Catatan">
                                            <i class="fas fa-user-edit me-1"></i>
                                            {!! findUrl($submit->catatan) !!}
                                        </small>
                                        <br>
                                    @endif

                                    @if ($submit->nilai_khusus)
                                        <small data-toggle="tooltip" title="{{ $tugas->nilai_khusus_title }}">
                                            <i class="far fa-file me-2"></i>{{ $tugas->nilai_khusus_title }}:
                                            {{ $submit->nilai_khusus }}
                                        </small>
                                        <br>
                                    @endif

                                    @if ($submit->lampiran)
                                        <a href="{{ $submit->lampiranUrl() }}">Download Lampiran</a>
                                    @endif

                                    @if ($submit->status_catatan || $submit->status_oleh || $submit->status_waktu)
                                        <div class="ms-2">
                                            <hr class="mb-0 mt-1">
                                            {{ carbon_parse($submit->status_waktu, 'd F Y H:i:s') }}
                                            <div>
                                                @if ($submit->status_oleh)
                                                    <span><b>Reviewer</b>:
                                                        {{ $submit->reviewer ? $submit->reviewer->name : '' }}
                                                    </span>
                                                @endif

                                                @if ($submit->status_catatan !== null)
                                                    <p class="mb-1"><b>Catatan</b>: {!! findUrl($submit->status_catatan) !!}</p>
                                                @endif
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endsection

@section('javascript')
    <script src="{{ asset_admin('plugins/sweet-alert/sweetalert2.all.js', name: 'sash') }}"></script>
    <script>
        $(document).ready(() => {
            $('#status').change(handleChangeStatus);

            $('#MainForm').submit(function(e) {
                e.preventDefault();

                if ($('#catatan').val() == '' && $('#lampiran').val() == '') {
                    Swal.fire({
                        position: 'center',
                        icon: 'info',
                        title: 'Salah satu Catatan atau lampiran harus di isi.',
                        showConfirmButton: true,
                        dangerMode: true,
                    });
                    return false;
                }


                const formData = new FormData(this);
                setBtnLoading('#btn-save', 'Serahkan');
                $.ajax({
                    type: "POST",
                    url: "{{ route(h_prefix('submit', 3)) }}",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: formData,
                    cache: false,
                    contentType: false,
                    processData: false,
                    success: (data) => {
                        Swal.fire({
                            position: 'center',
                            icon: 'success',
                            title: 'Pemeriksaan Tugas berhasil dikirim',
                            showConfirmButton: true,
                            dangerMode: true,
                        }).then((willRedirect) => {
                            window.location.reload();
                        });
                    },
                    error: function(data) {
                        const res = data.responseJSON ?? {};
                        errorAfterInput = [];
                        for (const property in res.errors) {
                            errorAfterInput.push(property);
                            setErrorAfterInput(res.errors[property], `#${property}`);
                        }
                        Swal.fire({
                            position: 'center',
                            icon: 'error',
                            title: res.message ?? 'Something went wrong',
                            showConfirmButton: false,
                            timer: 1500
                        })
                    },
                    complete: function() {
                        setBtnLoading('#btn-save',
                            '<li class="fas fa-save mr-1"></li> Serahkan',
                            false);
                    }
                });

            });
        });

        function handleChangeStatus() {
            const status = $('#status').val();
            if (status == 1) {
                $('#nilai-container').fadeOut();
            } else if (status == 2) {
                $('#nilai-container').fadeIn();
            }
        }

        function pembatalanFunc(submit_id) {
            swal.fire({
                title: 'Apakah anda yakin?',
                text: "Ingin membatalkan atau hapus review tugas ini.?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes'
            }).then(function(result) {
                if (result.value) {
                    $.ajax({
                        url: `{{ route(h_prefix('batal', min: 3)) }}`,
                        type: 'POST',
                        dataType: 'json',
                        data: {
                            submit_id
                        },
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
                                title: 'Pembatalan berhasil',
                                showConfirmButton: true,
                                dangerMode: true,
                            }).then((willRedirect) => {
                                window.location.reload();
                            });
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
    </script>
@endsection
