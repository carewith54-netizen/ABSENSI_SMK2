<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Data Siswa - SMKN 2 Mojokerto</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            font-size: 12px;
            color: #333;
            line-height: 1.6;
        }

        /* Gaya Kop Surat */
        .kop-surat {
            display: flex;
            align-items: center;
            border-bottom: 3px solid #000;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }

        .logo {
            width: 80px;
            height: auto;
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
            font-style: italic;
        }

        /* Gaya Tabel */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
            text-transform: uppercase;
            text-align: center;
        }

        .text-center {
            text-align: center;
        }

        @media print {
            @page {
                size: auto;
                margin: 1.5cm;
            }

            .no-print {
                display: none;
            }
        }
    </style>
</head>

<body onload="window.print()">
    <div class="kop-surat">
        <img src="{{ asset('image/logo.png') }}" alt="Logo Sekolah" class="logo">

        <div class="identitas">
            <h2>Pemerintah Provinsi Jawa Timur</h2>
            <h3>SMK NEGERI 2 KOTA MOJOKERTO</h3>
            <p>Jl. Pulorejo No.1, Pulorejo, Kec. Prajurit Kulon, Kota Mojokerto, Jawa Timur 61316</p>
            <p>Email: info@smkn2mojokerto.sch.id | Website: www.smkn2mojokerto.sch.id</p>
        </div>
    </div>

    <h4 style="text-align: center; text-decoration: underline;">LAPORAN DATA SISWA</h4>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="12%">NIS</th>
                <th width="23%">Nama Lengkap</th>
                <th width="10%">L/P</th>
                <th width="15%">Kelas</th>
                <th width="35%">Alamat</th> {{-- Penambahan kolom Alamat --}}
            </tr>
        </thead>
        <tbody>
            @foreach ($data_siswa as $index => $siswa)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="text-center">{{ $siswa->nis }}</td>
                    <td>{{ $siswa->nama }}</td>
                    <td class="text-center">
                        {{ $siswa->jenis_kelamin == 'L' ? 'L' : 'P' }}
                    </td>
                    <td class="text-center">{{ $siswa->nama_kelas }}</td>
                    <td>{{ $siswa->alamat ?? '-' }}</td> {{-- Menampilkan data alamat --}}
                </tr>
            @endforeach
        </tbody>
    </table>

    <div style="margin-top: 30px; float: right; text-align: center; width: 250px;">
        <p>Mojokerto, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</p>
        <p style="margin-bottom: 80px;">Kepala Sekolah,</p>
        <p><strong>(.........................................)</strong></p>
        <p>NIP. .........................................</p>
    </div>
</body>

</html>
