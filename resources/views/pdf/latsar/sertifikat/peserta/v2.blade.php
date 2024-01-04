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
            size: A4;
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
            top: 4.4cm;
            position: fixed;
        }

        .title span {
            font-size: 3.75em;
            font-weight: 700;
            font-family: 'Merriweather', serif;
        }

        .no-sertifikat {
            text-align: center;
            width: 100%;
            top: 6.85cm;
            position: fixed;
        }

        .no-sertifikat span {
            font-size: 1.1em;
            font-weight: 400;
            /* letter-spacing: 0.15em; */
            font-family: 'Open Sans', sans-serif;
            border-bottom: solid 2px black;
            padding-bottom: 0px;
            margin-bottom: 0px;
        }

        .diberikan {
            text-align: center;
            width: 100%;
            top: 9cm;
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
            top: 10.6cm;
            position: fixed;
        }

        .to span {
            font-size: 2.55em;
            font-weight: 400;
            letter-spacing: 0.025em;
            font-family: 'Merriweather', serif;
            color: #1E3653;
        }

        .keterangan {
            text-align: center;
            width: 100%;
            top: 12.6cm;
            position: fixed;
        }

        .keterangan span {
            font-size: 1em;
            font-weight: 400;
            line-height: 1.35em;
            font-family: 'Open Sans', sans-serif;
            color: #1E3653;
        }

        .tanggal {
            text-align: center;
            width: 100%;
            top: 16.85cm;
            position: fixed;
        }

        .tanggal span {
            font-size: 1.2em;
            font-weight: 400;
            line-height: 1.3em;
            font-family: 'Open Sans', sans-serif;
            color: #1E3653;
        }

        .instansi {
            text-align: center;
            width: 100%;
            top: 17.5cm;
            position: fixed;
        }

        .instansi span {
            font-size: 1.2em;
            font-weight: 400;
            /* line-height: 1.3em; */
            letter-spacing: -0.045em;
            font-family: 'Open Sans', sans-serif;
            color: #1E3653;
        }

        .ttd-container {
            position: fixed;
            top: 17cm;
            width: 100%;
            text-align: center;
        }

        .ttd-container img {
            height: 6.5cm
        }

        .pejabat {
            text-align: center;
            width: 100%;
            top: 21.5cm;
            position: fixed;
        }

        .pejabat span {
            font-size: 1.2em;
            font-weight: 700;
            font-family: 'Open Sans', sans-serif;
            letter-spacing: -0.03em;
            color: #1E3653;
        }

        .jabatan {
            text-align: center;
            width: 100%;
            top: 22.2cm;
            position: fixed;
        }

        .jabatan span {
            font-size: .95em;
            font-weight: 400;
            font-family: 'Open Sans', sans-serif;
            color: #1E3653;
        }

        .nip {
            text-align: center;
            width: 100%;
            top: 22.75cm;
            position: fixed;
        }

        .nip span {
            font-size: 1.15em;
            font-weight: 400;
            font-family: 'Open Sans', sans-serif;
            color: #1E3653;
        }

        .qr-container {
            position: fixed;
            top: 26.55cm;
            left: 1.2cm;
        }

        .qr-container img {
            height: 2.2cm
        }
    </style>

    <style>
        #tbl-nilai {
            font-family: 'Open Sans', sans-serif;
            border-collapse: collapse;
            width: 100%;
        }

        #tbl-nilai th {
            padding-top: 10x;
            padding-bottom: 7px;
            background-color: #1D3654;
            color: white;
            font-size: 1.15em;
            border-left: 2px solid #1D3654;
            border-right: 2px solid #1D3654;
        }

        #tbl-nilai .sub-modul {
            font-size: .75em;
            padding-top: 0px;
            padding-bottom: 0px;
        }

        #tbl-nilai .first-detail {
            padding-top: 10px;
        }

        #tbl-nilai .last-detail {
            padding-bottom: 10px;
        }

        .contanier {
            width: 14.4cm;
            padding-top: 4cm;
            padding-left: 3.3cm;
            font-family: 'Merriweather', serif;
        }

        .nilai {
            font-size: 1.5em;
            text-align: center;
        }

        .hari {
            text-align: center;
            background-color: #A7812C;
            color: white;
            padding-top: 1px;
            padding-bottom: 3px;
            font-weight: bold;
            font-size: 0.75em;
        }

        #tbl-nilai tr td:first-child {
            text-align: center;
            border-left: 2px solid #1D3654;
            border-right: 2px solid #1D3654;
            vertical-align: top;
        }

        #tbl-nilai tr td:nth-child(2) {
            padding-left: 10px;
            padding-right: 10px;
        }

        #tbl-nilai tr td:nth-child(3) {
            border-left: 2px solid #1D3654;
            border-right: 2px solid #1D3654;
        }
    </style>
</head>

<body>
    <div class="depan">
        <div class="title">
            <span>SERTIFIKAT</span>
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
                {{ $sertifikat->tempat }}, {{ carbon_parse($sertifikat->tanggal, 'd F Y') }}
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
                        <th style="width: 1.65cm">No.</th>
                        <th style="width: 10.3cm">Materi</th>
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
                                <td
                                    class="sub-modul {{ $k == 0 ? 'first-detail' : ($k == count($nilai->details) - 1 ? 'last-detail' : '') }} ">
                                    {{ $detail->no }}.
                                </td>
                                <td
                                    class="sub-modul {{ $k == 0 ? 'first-detail' : ($k == count($nilai->details) - 1 ? 'last-detail' : '') }} ">
                                    {!! $detail->nama !!}
                                </td>
                                @if ($k == 0)
                                    <td rowspan="{{ count($nilai->details) }}" class="nilai">
                                        {{ $nilai->nilai ? $nilai->nilai->nilai : '#' }}
                                    </td>
                                @endif
                            </tr>
                        @endforeach
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="2">TOTAL</th>
                        <th>{{ $total }}</th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

</body>

</html>
