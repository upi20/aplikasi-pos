<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Favicon -->
    <link rel="icon" href="{{ public_path('favicon/favicon.ico') }}">
    <link rel="apple-touch-icon" sizes="57x57" href="{{ public_path('favicon/apple-icon-57x57.png') }}">
    <link rel="apple-touch-icon" sizes="60x60" href="{{ public_path('favicon/apple-icon-60x60.png') }}">
    <link rel="apple-touch-icon" sizes="72x72" href="{{ public_path('favicon/apple-icon-72x72.png') }}">
    <link rel="apple-touch-icon" sizes="76x76" href="{{ public_path('favicon/apple-icon-76x76.png') }}">
    <link rel="apple-touch-icon" sizes="114x114" href="{{ public_path('favicon/apple-icon-114x114.png') }}">
    <link rel="apple-touch-icon" sizes="120x120" href="{{ public_path('favicon/apple-icon-120x120.png') }}">
    <link rel="apple-touch-icon" sizes="144x144" href="{{ public_path('favicon/apple-icon-144x144.png') }}">
    <link rel="apple-touch-icon" sizes="152x152" href="{{ public_path('favicon/apple-icon-152x152.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ public_path('favicon/apple-icon-180x180.png') }}">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ public_path('favicon/android-icon-192x192.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ public_path('favicon/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="96x96" href="{{ public_path('favicon/favicon-96x96.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ public_path('favicon/favicon-16x16.png') }}">
    <link rel="manifest" href="{{ public_path('favicon/manifest.json') }}">
    <meta name="msapplication-TileColor" content="#fff">
    <meta name="theme-color" content="#0191D7">
    <meta name="msapplication-TileImage" content="{{ public_path('favicon/icon-144x144.png') }}">
    <title>{{ $title }}</title>

    <style>
        body {
            font-family: 'Open Sans', sans-serif;
            background-size: cover;
            background-repeat: no-repeat;
            background-position: center;
        }


        .depan {
            background-image: url('{{ storage_path('sertifikat/bg-depan.png') }}');
            /* background-image: url('{{ storage_path('sertifikat/jadi-depan.png') }}'); */
            height: 100%;
            background-size: contain;
            background-repeat: no-repeat;
            background-position: center;
        }

        .belakang {
            background-image: url('{{ storage_path('sertifikat/bg-belakang.png') }}');
            /* background-image: url('{{ storage_path('sertifikat/jadi-belakang.png') }}'); */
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
            top: 8.6cm;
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
            top: 13.45cm;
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
            <span>100/CMP/DSP/VI/2023</span>
        </div>
        <div class="diberikan">
            <span>diberikan kepada :</span>
        </div>
        <div class="to">
            <span class="text-primary">Ahmad Fauzan Arafah</span>
        </div>
        <div class="keterangan">
            <span class="text-dark">
                Sebagai Peserta, Dalam Acara Pelatihan Dasar Animasi <br>
                Yang Dilaksanakan Pada Tanggal 24-25 Mei 2023 Oleh Dinas Pemuda dan Olahraga Kota Bandung
            </span>
        </div>
        <div class="tanggal">
            <span class="text-dark">
                Bandung, 25 Mei 2023
            </span>
        </div>
        <div class="instansi">
            <span class="text-dark">
                KEPALA DINAS PEMUDA DAN OLAHRAGA <br>
                KOTA BANDUNG
            </span>
        </div>
        <div class="ttd-container">
            <img src="{{ storage_path('sertifikat/ttd-kadis.png') }}" alt="Tanda tangan">
        </div>

        <div class="pejabat">
            <span class="text-dark">
                Drs. H. EDDY MARWOTO, M.Si
            </span>
        </div>
        <div class="jabatan">
            <span class="text-dark">
                Pembina Utama Muda
            </span>
        </div>
        <div class="nip">
            <span class="text-dark">
                NIP. 19680317 198910 1 001
            </span>
        </div>
        <div class="qr-container">
            <img src="{{ $path }}" alt="QR Code">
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
                    <tr>
                        <td colspan="3" class="hari">Hari 1</td>
                    </tr>
                    <tr>
                        <td>1.</td>
                        <td>Sejarah Animasi (2D/3D)</td>
                        <td rowspan="6" class="nilai">8</td>
                    </tr>
                    <tr>
                        <td>2.</td>
                        <td>Pengenalan Software</td>
                    </tr>
                    <tr>
                        <td>3.</td>
                        <td>Membuat Sinopsis</td>
                    </tr>
                    <tr>
                        <td>4.</td>
                        <td>Menentukan Storyline / Shot list</td>
                    </tr>
                    <tr>
                        <td>5.</td>
                        <td>Pengenalan Dubbing</td>
                    </tr>
                    <tr>
                        <td>6.</td>
                        <td>Sales & Marketing Basic Part 1</td>
                    </tr>
                    <tr>
                        <td colspan="3" class="hari">Hari 2</td>
                    </tr>
                    <tr>
                        <td>1.</td>
                        <td>Digital Marketing Basic</td>
                        <td rowspan="5" class="nilai">8</td>
                    </tr>
                    <tr>
                        <td>2.</td>
                        <td>Pengenalan AI</td>
                    </tr>
                    <tr>
                        <td>3.</td>
                        <td>Pilar Marketing</td>
                    </tr>
                    <tr>
                        <td>4.</td>
                        <td>Membuat Story Line</td>
                    </tr>
                    <tr>
                        <td>5.</td>
                        <td>Pembuatan Animasi (Penentuan Aset, Pembuatan karakter, Editing)</td>
                    </tr>
                    <tr>
                        <td colspan="3" class="hari">Hari 2</td>
                    </tr>
                    <tr>
                        <td>1.</td>
                        <td>Digital Marketing Basic</td>
                        <td rowspan="5" class="nilai">8</td>
                    </tr>
                    <tr>
                        <td>2.</td>
                        <td>Pengenalan AI</td>
                    </tr>
                    <tr>
                        <td>3.</td>
                        <td>Pilar Marketing</td>
                    </tr>
                    <tr>
                        <td>4.</td>
                        <td>Membuat Story Line</td>
                    </tr>
                    <tr>
                        <td>5.</td>
                        <td>Pembuatan Animasi (Penentuan Aset, Pembuatan karakter, Editing)</td>
                    </tr>
                    <tr>
                        <td colspan="3" class="hari">Hari 2</td>
                    </tr>
                    <tr>
                        <td>1.</td>
                        <td>Digital Marketing Basic</td>
                        <td rowspan="5" class="nilai">8</td>
                    </tr>
                    <tr>
                        <td>2.</td>
                        <td>Pengenalan AI</td>
                    </tr>
                    <tr>
                        <td>3.</td>
                        <td>Pilar Marketing</td>
                    </tr>
                    <tr>
                        <td>4.</td>
                        <td>Membuat Story Line</td>
                    </tr>
                    <tr>
                        <td>5.</td>
                        <td>Pembuatan Animasi (Penentuan Aset, Pembuatan karakter, Editing)</td>
                    </tr>
                    <tr>
                        <td colspan="3" class="hari">Hari 2</td>
                    </tr>
                    <tr>
                        <td>1.</td>
                        <td>Digital Marketing Basic</td>
                        <td rowspan="5" class="nilai">8</td>
                    </tr>
                    <tr>
                        <td>2.</td>
                        <td>Pengenalan AI</td>
                    </tr>
                    <tr>
                        <td>3.</td>
                        <td>Pilar Marketing</td>
                    </tr>
                    <tr>
                        <td>4.</td>
                        <td>Membuat Story Line</td>
                    </tr>
                    <tr>
                        <td>5.</td>
                        <td>Pembuatan Animasi (Penentuan Aset, Pembuatan karakter, Editing)</td>
                    </tr>
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="2">TOTAL</th>
                        <th>16</th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

</body>

</html>
