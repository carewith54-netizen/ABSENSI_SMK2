<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Rekap Bulanan - {{ $kelas->nama_kelas }}</title>
    <style>
        /* CSS Dasar untuk Tampilan Layar & Cetak */
        body {
            font-family: 'Arial', sans-serif;
            font-size: 12px;
            line-height: 1.4;
            margin: 0;
            padding: 0;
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
        }

        .kop-table td {
            border: none !important;
            padding: 10px;
            vertical-align: middle;
        }

        .logo-img {
            width: 80px;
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
            padding: 6px 4px;
            word-wrap: break-word;
        }

        table.main-table th {
            background-color: #f2f2f2 !important;
            -webkit-print-color-adjust: exact;
        }

        /* Layout Tanda Tangan Tetap Berdampingan */
        .footer-wrapper {
            margin-top: 30px;
            width: 100%;
            page-break-inside: avoid;
        }

        .sign-table {
            width: 100%;
            border: none !important;
            border-collapse: collapse;
        }

        .sign-table td {
            border: none !important;
            width: 50%;
            text-align: center;
            vertical-align: top;
            padding-top: 10px;
        }

        .sign-space {
            height: 70px;
        }

        /* Pengaturan Khusus Media Cetak */
        @media print {
            @page {
                /* PERBAIKAN: Menggunakan 'auto' agar opsi Layout muncul di panel print browser */
                size: auto;
                margin: 1cm;
            }

            body {
                margin: 0;
                -webkit-print-color-adjust: exact;
            }

            .no-print {
                display: none;
            }

            table {
                page-break-inside: auto;
            }

            tr {
                page-break-inside: avoid;
                page-break-after: auto;
            }
        }
    </style>
</head>

<body onload="window.print()">
    <table class="kop-table">
        <tr>
            <td width="15%" class="text-center">
                <img src="{{ asset('image/logo.png') }}" class="logo-img" alt="Logo">
            </td>
            <td width="85%" class="text-center">
                <h2 style="margin:0; letter-spacing: 1px; font-size: 16px;">PEMERINTAH PROVINSI JAWA TIMUR</h2>
                <h1 style="margin:0; font-size: 20px;">SMK NEGERI TERPADU MOJOKERTO</h1>
                <p style="margin:2px 0; font-size: 11px;">Jl. Raya Pendidikan No. 123, Kec. Magersari, Kota Mojokerto
                </p>
                <p style="margin:0; font-size: 11px;">Telp: (0321) 123456 | Email: smkn_mojokerto@sch.id</p>
            </td>
        </tr>
    </table>

    <div class="text-center" style="margin-bottom: 20px;">
        <h3 style="margin:0; text-decoration: underline; text-transform: uppercase;">Rekapitulasi Absensi Siswa</h3>
        <h4 style="margin:5px 0;">
            BULAN: {{ strtoupper(\Carbon\Carbon::create()->month((int) $selectedBulan)->translatedFormat('F')) }}
            {{ $selectedTahun }}
        </h4>
        <p style="margin:0; font-weight: bold;">Kelas: {{ $kelas->nama_kelas }}</p>
    </div>

    <table class="main-table">
        <thead>
            <tr>
                <th rowspan="2" width="5%">No</th>
                <th rowspan="2" width="65%">Nama Siswa</th> {{-- Nama Siswa diberi ruang lebih luas --}}
                <th colspan="4" width="30%">Keterangan Total</th>
            </tr>
            <tr>
                <th>H</th>
                <th>S</th>
                <th>I</th>
                <th>A</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($dataAbsensi as $siswa)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td style="padding-left: 10px;">{{ strtoupper($siswa->nama) }}</td>
                    <td class="text-center">{{ $siswa->absensi->where('status', 'Hadir')->count() }}</td>
                    <td class="text-center">{{ $siswa->absensi->where('status', 'Sakit')->count() }}</td>
                    <td class="text-center">{{ $siswa->absensi->where('status', 'Izin')->count() }}</td>
                    <td class="text-center">{{ $siswa->absensi->where('status', 'Alpha')->count() }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer-wrapper">
        <table class="sign-table">
            <tr>
                <td>
                    <p>Mengetahui,</p>
                    <p style="margin-top: 0;">Kepala Sekolah</p>
                    <div class="sign-space"></div>
                    <p><strong>( ____________________ )</strong></p>
                    <p style="margin-top: 5px;">NIP. ...........................</p>
                </td>
                <td>
                    <p>Mojokerto, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</p>
                    <p style="margin-top: 0;">Wali Kelas,</p>
                    <div class="sign-space"></div>
                    <p><strong>( ____________________ )</strong></p>
                    <p style="margin-top: 5px;">NIP. ...........................</p>
                </td>
            </tr>
        </table>
    </div>
</body>

</html>
