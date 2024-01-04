@extends('layouts.admin.master')
@section('content')
    <div class="card-body">
        <div class="card-title">
            <h5 class="mb-0">Multiple bars</h5>
        </div>
        <div id="container">
        </div>
    </div>
@endsection

@section('javascript')
    <script>
        $(document).ready(function() {
            const container = $('#container');
            let pesertas = [{
                    diisi: 0,
                    salah: 0,
                    benar: 0,
                    nama: 'Isep'
                },
                {
                    diisi: 0,
                    salah: 0,
                    benar: 0,
                    nama: 'Lutpi'
                },
                {
                    diisi: 0,
                    salah: 0,
                    benar: 0,
                    nama: 'Nur'
                },
                {
                    diisi: 0,
                    salah: 0,
                    benar: 0,
                    nama: 'Yupi'
                },
            ];

            const getRandomInt = (min, max) => {
                min = Math.ceil(min);
                max = Math.floor(max);
                return Math.floor(Math.random() * (max - min + 1)) + min;
            }

            const render = (pesertas) => {
                let str_html = '';
                pesertas.sort((a, b) => b.benar - a.benar);
                pesertas.forEach((peserta, i) => {
                    str_html += `<hr><span>${i+1}. ${peserta.nama}</span>
                    <div class="progress" style="height:100px;">
                        <div class="progress-bar bg-primary" role="progressbar" style="width: ${peserta.benar}%" aria-valuenow="${peserta.benar}" aria-valuemin="0"
                            aria-valuemax="100"></div>
                        <div class="progress-bar bg-danger" role="progressbar" style="width: ${peserta.salah}%" aria-valuenow="${peserta.salah}"
                            aria-valuemin="0" aria-valuemax="100"></div>
                    </div>`;
                });
                $('#container').html(str_html);
            }

            // const inter = setInterval(() => {
            //     let new_peserta = new Array();
            //     let stop = true;
            //     pesertas.forEach(peserta => {
            //         if (peserta.diisi <= 100) {
            //             const gap = getRandomInt(0, 4);
            //             const salah = getRandomInt(0, gap);
            //             const benar = gap - salah + 1;

            //             new_peserta.push({
            //                 diisi: (peserta.diisi + gap),
            //                 benar: (peserta.benar + benar),
            //                 salah: (peserta.salah + salah),
            //                 nama: peserta.nama,
            //             });
            //             stop = false;
            //         }
            //     });

            //     pesertas = new_peserta;
            //     render(pesertas);
            //     if (stop) clearInterval(inter);
            // }, 1000);
        });
    </script>
@endsection
