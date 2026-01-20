<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Cetak Absensi Harian - {{ $tanggal }}</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            padding: 0;
            margin: 0;
            font-size: 12px;
            line-height: 1.4;
            color: #000;
        }

        .text-center {
            text-align: center;
        }

        /* PERBAIKAN: Menggunakan Tabel untuk Kop agar layout "Terkunci" */
        .kop-table {
            width: 100%;
            border: none !important;
            border-bottom: 3px double #000 !important;
            margin-bottom: 20px;
            border-collapse: collapse;
            /* Menambahkan collapse agar border konsisten */
        }

        .kop-table td {
            border: none !important;
            padding: 10px;
            vertical-align: middle;
        }

        .logo-img {
            width: 70px;
            height: auto;
        }

        /* Tabel Utama */
        table.main-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            table-layout: fixed;
        }

        table.main-table th,
        table.main-table td {
            border: 1px solid #000;
            padding: 8px 4px;
            word-wrap: break-word;
        }

        table.main-table th {
            background-color: #f2f2f2 !important;
            -webkit-print-color-adjust: exact;
        }

        /* Layout Tanda Tangan */
        .footer-wrapper {
            margin-top: 30px;
            width: 100%;
            page-break-inside: avoid;
        }

        .sign-table {
            width: 100%;
            border: none !important;
            border-collapse: collapse;
            /* Menambahkan collapse */
        }

        .sign-table td {
            border: none !important;
            width: 50%;
            text-align: center;
            vertical-align: top;
        }

        .sign-space {
            height: 70px;
        }

        @media print {
            @page {
                /* PERBAIKAN: Menggunakan 'size: auto' agar opsi Layout muncul di browser */
                size: auto;
                margin: 1cm;
            }

            body {
                -webkit-print-color-adjust: exact;
            }

            .no-print {
                display: none;
            }
        }
    </style>
</head>

<body onload="window.print()">
    {{-- Header / Kop Surat menggunakan Tabel agar tidak bergeser --}}
    <table class="kop-table">
        <tr>
            <td width="15%" class="text-center">
                <img src="{{ asset('image/logo.png') }}" class="logo-img" alt="Logo">
            </td>
            <td width="85%" class="text-center">
                <h2 style="margin:0; font-size: 16px; letter-spacing: 1px;">PEMERINTAH PROVINSI JAWA TIMUR</h2>
                <h1 style="margin:0; font-size: 18px;">SMK NEGERI TERPADU MOJOKERTO</h1>
                <p style="margin:2px 0; font-size: 11px;">Jl. Raya Pendidikan No. 123, Kec. Magersari, Kota Mojokerto
                </p>
                <p style="margin:0; font-size: 11px;">Telp: (0321) 123456 | Email: smkn_mojokerto@sch.id</p>
            </td>
        </tr>
    </table>

    <div class="text-center" style="margin-bottom: 20px;">
        <h3 style="margin:0; text-decoration: underline; text-transform: uppercase;">DAFTAR KEHADIRAN SISWA HARIAN</h3>
        <h4 style="margin:5px 0;">TANGGAL: {{ \Carbon\Carbon::parse($tanggal)->translatedFormat('d F Y') }}</h4>
    </div>

    <table class="main-table">
        <thead>
            <tr>
                <th width="35">No</th>
                <th width="85">NIS</th>
                <th>Nama Siswa</th>
                <th width="95">Kelas</th>
                <th width="85">Status</th>
                <th width="150">Keterangan</th> {{-- Memberikan lebar pasti agar rapi --}}
            </tr>
        </thead>
        <tbody>
            @foreach ($data_absensi as $absen)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td class="text-center">{{ $absen->siswa->nis }}</td>
                    <td style="padding-left: 8px;">{{ strtoupper($absen->siswa->nama) }}</td>
                    <td class="text-center">{{ $absen->siswa->kelas->nama_kelas }}</td>
                    <td class="text-center"><strong>{{ $absen->status }}</strong></td>
                    <td>{{ $absen->keterangan ?? '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{-- Area Tanda Tangan --}}
    <div class="footer-wrapper">
        <table class="sign-table">
            <tr>
                <td>
                    <p style="margin-bottom: 0;">Mengetahui,</p>
                    <p style="margin-top: 0;">Kepala Sekolah</p>
                    <div class="sign-space"></div>
                    <p><strong>( ____________________ )</strong></p>
                    <p style="margin-top: 5px;">NIP. ...........................</p>
                </td>
                <td>
                    <p style="margin-bottom: 0;">Mojokerto, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</p>
                    <p style="margin-top: 0;">Wali Kelas,</p>
                    <div class="sign-space"></div>
                    <p><strong>( ____________________ )</strong></p>
                    <p style="margin-top: 5px;">NIP. ...........................</p>
                </td>
            </tr>
        </table>
    </div>

    <div style="margin-top: 15px; font-size: 10px; color: #666; border-top: 1px solid #eee; padding-top: 5px;">
        <p>Dicetak pada: {{ \Carbon\Carbon::now()->format('d/m/Y H:i') }} | Sistem Absensi Sekolah</p>
    </div>
</body>

</html>
