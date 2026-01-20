<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Data Guru - SMKN 2 Mojokerto</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            font-size: 12px;
            color: #333;
            line-height: 1.6;
        }

        /* Perbaikan Gaya Kop Surat menggunakan Tabel agar stabil */
        .kop-surat-table {
            width: 100%;
            border-bottom: 3px solid #000;
            padding-bottom: 10px;
            margin-bottom: 20px;
            border-collapse: collapse;
        }

        .kop-surat-table td {
            border: none !important;
            vertical-align: middle;
        }

        .logo {
            width: 80px;
            height: auto;
        }

        .identitas {
            text-align: center;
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

        /* Perbaikan agar opsi Layout muncul kembali di panel print browser */
        @media print {
            @page {
                /* Perubahan: Menggunakan auto agar browser mengizinkan user memilih layout sendiri */
                size: auto;
                margin: 1.5cm;
            }

            body {
                -webkit-print-color-adjust: exact;
            }
        }
    </style>
</head>

<body onload="window.print()">
    <table class="kop-surat-table">
        <tr>
            <td width="15%" class="text-center">
                <img src="{{ asset('image/logo.png') }}" alt="Logo Sekolah" class="logo">
            </td>
            <td width="85%" class="identitas">
                <h2>Pemerintah Provinsi Jawa Timur</h2>
                <h3>SMK NEGERI 2 KOTA MOJOKERTO</h3>
                <p>Jl. Pulorejo No.1, Pulorejo, Kec. Prajurit Kulon, Kota Mojokerto, Jawa Timur 61316</p>
                <p>Email: info@smkn2mojokerto.sch.id | Website: www.smkn2mojokerto.sch.id</p>
            </td>
        </tr>
    </table>

    <h4 style="text-align: center; text-decoration: underline;">LAPORAN DATA GURU</h4>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="15%">NIP</th>
                <th width="20%">Nama Lengkap</th>
                <th width="5%">L/P</th>
                <th width="15%">No. Telepon</th>
                <th width="40%">Alamat</th> {{-- Memberi porsi lebar lebih besar untuk alamat --}}
            </tr>
        </thead>
        <tbody>
            @foreach ($data_guru as $index => $guru)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="text-center">{{ $guru->nip }}</td>
                    <td>{{ $guru->nama }}</td>
                    <td class="text-center">{{ $guru->jenis_kelamin }}</td>
                    <td class="text-center">{{ $guru->no_telp }}</td>
                    <td>{{ $guru->alamat ?? '-' }}</td>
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
