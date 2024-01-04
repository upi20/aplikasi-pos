<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <!-- Favicon -->
    <link rel="icon" href="{{ public_path('favicon/favicon.ico') }}">
    <title>{{ $title }}</title>

    <style>
        body {
            font-family: 'Open Sans', sans-serif;
            background-size: cover;
            background-repeat: no-repeat;
            background-position: center;
        }


        .depan {
            background-image: url('{{ $sertifikat->getFile('bg_depan') }}');
            height: 100%;
            background-size: contain;
            background-repeat: no-repeat;
            background-position: center;
        }

        .belakang {
            background-image: url('{{ $sertifikat->getFile('bg_belakang') }}');
            height: 100%;
            background-size: contain;
            background-repeat: no-repeat;
            background-position: center;
        }
    </style>
    <style>
        @page {
            margin: 0cm;
        }

        * {
            box-sizing: border-box;
            -moz-box-sizing: border-box;
        }

        body {
            font-family: 'Open Sans', sans-serif;
        }

        .page-break {
            page-break-after: always;
        }

        .text-primary {
            color: #034F8B;
        }

        .text-dark {
            color: #294566;
        }
    </style>

    {{-- my style --}}
    <style>
        .title {
            text-align: center;
            width: 100%;
            top: 3.24cm;
            position: fixed;
        }

        .title span {
            font-size: 3em;
            font-weight: 700;
            font-family: 'Merriweather', serif;
        }

        .no-sertifikat {
            text-align: center;
            width: 100%;
            top: 5.1cm;
            position: fixed;
        }

        .no-sertifikat span {
            font-size: 1em;
            font-weight: 400;
            letter-spacing: 0.15em;
            font-family: 'Merriweather', serif;
        }

        .diberikan {
            text-align: center;
            width: 100%;
            top: 7cm;
            position: fixed;
        }

        .diberikan span {
            font-size: 1.8em;
            font-weight: 400;
            /* letter-spacing: 0.15em; */
            font-family: 'Merriweather', serif;
        }

        .to {
            text-align: center;
            width: 100%;
            top: 8.4cm;
            position: fixed;
        }

        .to span {
            font-size: 2.75em;
            font-weight: 400;
            letter-spacing: 0.025em;
            font-family: 'Merriweather', serif;
        }

        .keterangan {
            text-align: center;
            width: 100%;
            top: 11.1cm;
            position: fixed;
        }

        .keterangan span {
            font-size: 1.2em;
            font-weight: 400;
            line-height: 1.3em;
            font-family: 'Open Sans', sans-serif;
        }

        .tanggal {
            text-align: center;
            width: 100%;
            top: 13.43cm;
            position: fixed;
        }

        .tanggal span {
            font-size: 1.2em;
            font-weight: 400;
            line-height: 1.3em;
            font-family: 'Open Sans', sans-serif;
        }

        .instansi {
            text-align: center;
            width: 100%;
            top: 14cm;
            position: fixed;
        }

        .instansi span {
            font-size: 1.2em;
            font-weight: 400;
            /* line-height: 1.3em; */
            font-family: 'Open Sans', sans-serif;
        }

        .ttd-container {
            position: fixed;
            top: 12.19cm;
            width: 100%;
            text-align: center;
        }

        .ttd-container img {
            height: 9.5cm
        }

        .pejabat {
            text-align: center;
            width: 100%;
            top: 18.25cm;
            position: fixed;
        }

        .pejabat span {
            font-size: 1.2em;
            font-weight: 700;
            font-family: 'Open Sans', sans-serif;
            text-decoration: underline;
            text-decoration-line: underline;
            text-decoration-thickness: 5px;
        }

        .jabatan {
            text-align: center;
            width: 100%;
            top: 18.9cm;
            position: fixed;
        }

        .jabatan span {
            font-size: 0.9em;
            font-weight: 400;
            font-family: 'Open Sans', sans-serif;
        }

        .nip {
            text-align: center;
            width: 100%;
            top: 19.51cm;
            position: fixed;
        }

        .nip span {
            font-size: 1em;
            font-weight: 400;
            font-family: 'Open Sans', sans-serif;
        }

        .qr-container {
            position: fixed;
            top: 17cm;
            left: 1.7cm;
        }

        .qr-container img {
            height: 2.5cm
        }
    </style>

    <style>
        #tbl-nilai {
            font-family: 'Open Sans', sans-serif;
            border-collapse: collapse;
            width: 100%;
        }

        #tbl-nilai th {
            padding-top: 12px;
            padding-bottom: 12px;
            background-color: #034F8B;
            color: white;
            font-size: 1.3em;
            border-left: 2px solid #034F8B;
            border-right: 2px solid #034F8B;
        }

        .contanier {
            width: 21.05cm;
            padding-top: 4cm;
            padding-left: 4.4cm;
            font-family: 'Merriweather', serif;
        }

        .nilai {
            font-size: 2.5em;
            text-align: center;
        }

        .hari {
            text-align: center;
            background-color: #F99D1D;
            color: white;
            padding-top: 12px;
            padding-bottom: 12px;
            font-weight: bold;
        }

        #tbl-nilai tr td:first-child {
            text-align: center;
            border-left: 2px solid #034F8B;
            border-right: 2px solid #034F8B;
        }

        #tbl-nilai tr td:nth-child(2) {
            padding-left: 16px;
        }

        #tbl-nilai tr td:nth-child(3) {
            border-left: 2px solid #034F8B;
            border-right: 2px solid #034F8B;
        }
    </style>
</head>

<body>
    <div class="depan">
        <div class="title">
            <span class="text-primary">SERTIFIKAT</span>
        </div>
        <div class="no-sertifikat">
            <span>{{ $sertifikat->no_sertifikat }}</span>
        </div>
        <div class="diberikan">
            <span>{{ $sertifikat->diberikan }}</span>
        </div>
        <div class="to">
            <span class="text-primary">{{ $peserta->nama }}</span>
        </div>
        <div class="keterangan">
            <span class="text-dark">
                {!! $sertifikat->keterangan !!}
            </span>
        </div>
        <div class="tanggal">
            <span class="text-dark">
                {{ $sertifikat->tempat }}, {{ $sertifikat->tanggal_str }}
            </span>
        </div>
        <div class="instansi">
            <span class="text-dark">
                {!! $sertifikat->instansi !!}
            </span>
        </div>
        <div class="ttd-container">
            <img src="{{ $sertifikat->getFile('ttd') }}" alt="Tanda tangan">
        </div>

        <div class="pejabat">
            <span class="text-dark">
                {{ $sertifikat->pejabat }}
            </span>
        </div>
        <div class="jabatan">
            <span class="text-dark">
                {{ $sertifikat->jabatan }}
            </span>
        </div>
        <div class="nip">
            <span class="text-dark">
                {{ $sertifikat->nip }}
            </span>
        </div>
        <div class="qr-container">
            <img src="{{ $qr_path }}" alt="QR Code">
        </div>
    </div>
    <div class="page-break"></div>
    <div class="belakang">
        <div class="contanier">
            <table id="tbl-nilai">
                <thead>
                    <tr>
                        <th style="width: 2.45cm">No.</th>
                        <th style="width: 15cm">Materi</th>
                        <th>JPL</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($nilais as $nilai)
                        <tr>
                            <td colspan="3" class="hari">{{ $nilai->nama }}</td>
                        </tr>
                        @foreach ($nilai->details ?? [] as $k => $detail)
                            <tr>
                                <td>{{ $detail->no }}.</td>
                                <td>{{ $detail->nama }}</td>
                                @if ($k == 0)
                                    <td rowspan="{{ count($nilai->details) }}" class="nilai">
                                        {{ $nilai->hadir ? $nilai->nilai_jpl : '#' }}
                                    </td>
                                @endif
                            </tr>
                        @endforeach
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="2">TOTAL</th>
                        <th>{{ $total_jpl }}</th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

</body>

</html>
