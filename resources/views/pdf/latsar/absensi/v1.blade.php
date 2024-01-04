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
            background-image: url('{{ storage_path('absensi/bg-a.png') }}');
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

        .text-white {
            color: white;
        }
    </style>

    {{-- my style --}}
    <style>
        .keterangan {
            top: 4.5cm;
            width: 50%;
            position: fixed;
            text-align: center;
        }

        .title {
            width: 100%;
            position: relative;
        }

        .title span {
            font-size: 1.8em;
            font-weight: 700;
            font-family: 'Open Sans', sans-serif;
        }

        .name {
            text-align: center;
            margin-top: 15px;
        }

        .name span {
            font-size: 3.2em;
            font-weight: bold;
            /* letter-spacing: 0.15em; */
            line-height: 135px;
            text-transform: uppercase;
            font-family: 'Open Sans', sans-serif;
        }

        .tanggal {
            text-align: center;
            margin-top: 13px;
        }

        .tanggal span {
            font-size: 1.4em;
            font-weight: bold;
            font-family: 'Open Sans', sans-serif;
            background-color: #FFAB1D;
            padding: 4px 16px;
            border-radius: 4px;
        }

        .qr-container {
            position: fixed;
            top: 5cm;
            left: 18.5cm;
        }

        .qr-container img {
            height: 8cm
        }
    </style>
</head>

<body>
    <div class="depan">
        <div class="keterangan">
            <div class="title">
                <span class="text-white">ABSENSI ONLINE</span>
            </div>
            <div class="name">
                <span class="text-white">{!! $absensi->nama !!}<br>{!! $absensi->latsar->nama !!}</span>
            </div>
            <div class="tanggal">
                <span class="text-dark">{{ carbon_parse($absensi->tanggal, 'l, d F Y') }}</span>
            </div>
        </div>
        <div class="qr-container">
            <img src="{{ $qr_path }}" alt="QR Code">
        </div>
    </div>
</body>

</html>
