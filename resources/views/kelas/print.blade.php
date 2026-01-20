<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Cetak Data Kelas - SMKN 2 Mojokerto</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #333;
        }

        .kop-surat {
            display: flex;
            align-items: center;
            border-bottom: 3px solid #000;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }

        .logo {
            width: 80px;
            margin-right: 20px;
        }

        .identitas {
            text-align: center;
            flex-grow: 1;
        }

        .identitas h2 {
            margin: 0;
            font-size: 18px;
            text-transform: uppercase;
        }

        .identitas h3 {
            margin: 5px 0;
            font-size: 16px;
        }

        .identitas p {
            margin: 0;
            font-size: 11px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
            text-align: center;
            text-transform: uppercase;
        }

        .text-center {
            text-align: center;
        }

        /* Perbaikan agar opsi Layout (Portrait/Landscape) muncul di browser */
        @media print {
            @page {
                size: auto;
                margin: 1.5cm;
            }
        }
    </style>
</head>

<body onload="window.print()">
    <div class="kop-surat">
        {{-- Perbaikan path: Pastikan folder adalah 'img' atau 'image' sesuai project Anda --}}
        <img src="{{ asset('image/logo.png') }}" class="logo">
        <div class="identitas">
            <h2>Pemerintah Provinsi Jawa Timur</h2>
            <h3>SMK NEGERI 2 KOTA MOJOKERTO</h3>
            <p>Jl. Pulorejo No.1, Pulorejo, Kec. Prajurit Kulon, Kota Mojokerto, Jawa Timur 61316</p>
            <p>Email: info@smkn2mojokerto.sch.id | Website: www.smkn2mojokerto.sch.id</p>
        </div>
    </div>

    <h4 style="text-align: center; text-decoration: underline;">LAPORAN DATA KELAS</h4>

    <table>
        <thead>
            <tr>
                <th width="10%">No</th>
                <th width="30%">Nama Kelas</th>
                <th width="40%">Wali Kelas</th>
                <th width="20%">Jumlah Siswa</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($data_kelas as $index => $k)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $k->nama_kelas }}</td>
                    {{-- Menggunakan relasi guruWali agar nama muncul --}}
                    <td>{{ $k->guruWali->nama ?? 'Belum Ditentukan' }}</td>
                    <td class="text-center">{{ $k->siswa_count }} Siswa</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div style="margin-top: 40px; float: right; text-align: center; width: 250px;">
        <p>Mojokerto, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</p>
        <p style="margin-bottom: 80px;">Kepala Sekolah,</p>
        <p><strong>(.........................................)</strong></p>
        <p>NIP. .........................................</p>
    </div>
</body>

</html>
