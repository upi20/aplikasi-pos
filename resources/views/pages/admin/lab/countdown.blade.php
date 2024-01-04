@extends('layouts.admin.master')

@section('content')
    <div class="row">
        {{-- buat soal --}}
        <div class="col-lg-6">
            <div class="card">
                <div class="card-body">
                    <div class="card-title d-flex flex-row justify-content-between">
                        <div>
                            <h6 class="mt-2">Soal:</h6>
                        </div>
                        <div>
                            <h3 id="countdown" class="text-success">
                                {{ $soal->durasi }}
                            </h3>
                        </div>
                    </div>
                    @if ($soal->foto != null)
                        <img src="{{ $soal->fotoUrl() }}" alt="{{ $soal->foto }}" style="max-width: 100%">
                        <br>
                    @endif
                    <h6>{{ $soal->soal }}</h6>
                    <div class="text-end w-100">
                        <small>
                            <span class="text-primary">{{ $soal->nomor }}</span>/12
                        </small>
                    </div>
                </div>
            </div>
        </div>

        {{-- buat jawaban --}}
        <div class="col-lg-6">
            <div class="card">
                <div class="card-body">
                    <h6 class="mt-2">Jawaban: </h6>
                    <div class="list-group">
                        @if ($soal->pilihan_a != null)
                            <a href="javascript:void(0);" onclick="jawab('A')"
                                class="list-group-item list-group-item-action {{ $soal->jawaban == 'A' && $key ? 'bg-primary' : '' }}">
                                <div class="d-flex w-100">
                                    <div>
                                        <h3 class="me-3">A</h3>
                                    </div>
                                    <div>
                                        <h6 class="mb-1"> {{ $soal->pilihan_a }} </h6>
                                    </div>
                                </div>
                            </a>
                        @endif
                        @if ($soal->pilihan_b != null)
                            <a href="javascript:void(0);" onclick="jawab('B')"
                                class="list-group-item list-group-item-action {{ $soal->jawaban == 'B' && $key ? 'bg-primary' : '' }}">
                                <div class="d-flex w-100">
                                    <div>
                                        <h3 class="me-3">B</h3>
                                    </div>
                                    <div>
                                        <h6 class="mb-1"> {{ $soal->pilihan_b }} </h6>
                                    </div>
                                </div>
                            </a>
                        @endif
                        @if ($soal->pilihan_c != null)
                            <a href="javascript:void(0);" onclick="jawab('C')"
                                class="list-group-item list-group-item-action {{ $soal->jawaban == 'C' && $key ? 'bg-primary' : '' }}">
                                <div class="d-flex w-100">
                                    <div>
                                        <h3 class="me-3">C</h3>
                                    </div>
                                    <div>
                                        <h6 class="mb-1"> {{ $soal->pilihan_c }} </h6>
                                    </div>
                                </div>
                            </a>
                        @endif
                        @if ($soal->pilihan_d != null)
                            <a href="javascript:void(0);" onclick="jawab('D')"
                                class="list-group-item list-group-item-action {{ $soal->jawaban == 'D' && $key ? 'bg-primary' : '' }}">
                                <div class="d-flex w-100">
                                    <div>
                                        <h3 class="me-3">D</h3>
                                    </div>
                                    <div>
                                        <h6 class="mb-1"> {{ $soal->pilihan_d }} </h6>
                                    </div>
                                </div>
                            </a>
                        @endif
                        @if ($soal->pilihan_e != null)
                            <a href="javascript:void(0);" onclick="jawab('E')"
                                class="list-group-item list-group-item-action {{ $soal->jawaban == 'E' && $key ? 'bg-primary' : '' }}">
                                <div class="d-flex w-100">
                                    <div>
                                        <h3 class="me-3">E</h3>
                                    </div>
                                    <div>
                                        <h6 class="mb-1"> {{ $soal->pilihan_e }} </h6>
                                    </div>
                                </div>
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('stylesheet')
@endsection

@section('javascript')
    <script>
        let durasi = Number('{{ $soal->durasi }}');
        let durasi_full = Number('{{ $soal->durasi }}');
        const soal_kode = '{{ $soal->id }}';
        const container = $('#countdown');
        let countdownInterval = null;
        let targetTime = null;
        let milliseconds = 0;
        let seconds = durasi;
        let minutes = 0;
        let hours = 0;
        let days = 0;

        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(() => {
                targetTime = Date.now() + (durasi * 1000);
                countdownInterval = setInterval(countDown, 1);
            }, 1100);
        });

        function zero(number) {
            return Number(number) < 10 ? '0' + number : number;
        }

        function countDown() {
            let currentTime = Date.now();
            let timeDifference = targetTime - currentTime;
            if (timeDifference <= 0) {
                return;
            } else {
                milliseconds = timeDifference % 1000;
                seconds = Math.floor(timeDifference / 1000) % 60;
                if (seconds >= ((durasi_full / 3) * 2)) {
                    container.attr('class', 'text-success');
                } else if (seconds > (durasi_full / 3)) {
                    container.attr('class', 'text-warning');
                } else {
                    container.attr('class', 'text-danger');
                }
                container.html(zero(seconds));
            }

        }

        function jawab(pilihan) {
            console.log(pilihan, `${seconds}.${milliseconds}`);
        }
    </script>
@endsection
