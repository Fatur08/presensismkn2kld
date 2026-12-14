<?php
// require '../vendor/autoload.php';
use Carbon\Carbon;
\Carbon\Carbon::setLocale('id');
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Laporan Presensi</title>

    <!-- Normalize or reset CSS with your favorite library -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/normalize/7.0.0/normalize.min.css">

    <!-- Load paper.css for happy printing -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/paper-css/0.4.1/paper.css">

    <!-- Set page size here: A5, A4 or A3 -->
    <!-- Set also "landscape" if you need -->
    <style>
        /* Ukuran F4 Portrait: 21.0 x 33.0 cm */
        @page {
            size: 21cm 33cm;
            margin: 1cm;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            width: 21cm;
            min-height: 33cm;
            margin: 0 auto;
            padding: 1cm;
            box-sizing: border-box;
        }

        #title {
            font-size: 18px;
            font-weight: bold;
        }

        .tabeldatamurid {
            margin-top: 40px;
        }

        .tabeldatamurid tr td {
            padding: 5px;
            font-size: 12px;
            word-break: break-word;
        }

        .tabelpresensi {
            width: 100%;
            margin-top: 20px;
            border-collapse: collapse;
            table-layout: auto;
            word-wrap: break-word;
        }

        .tabelpresensi tr th {
            border: 1px solid #131212;
            padding: 3px;
            background-color: #dbdbdb;
            font-size: 12px;
            word-break: break-word;
        }

        .tabelpresensi tr td {
            border: 1px solid #131212;
            padding: 1px;
            font-size: 12px;
            word-break: break-word;
        }

        .tulisan-vertikal {
            writing-mode: vertical-lr;
            transform: rotate(180deg);
            white-space: nowrap;
        }

        @media print {
            .tabelpresensi {
                page-break-inside: avoid;
            }
        }
    </style>
</head>

<!-- Set "A5", "A4" or "A3" for class name -->
<!-- Set also "landscape" if you need -->

<body class="legal potrait">
    <?php
    function selisih($jam_masuk, $jam_keluar)
    {
        [$h, $m, $s] = explode(':', $jam_masuk);
        $dtAwal = mktime($h, $m, $s, '1', '1', '1');
        [$h, $m, $s] = explode(':', $jam_keluar);
        $dtAkhir = mktime($h, $m, $s, '1', '1', '1');
        $dtSelisih = $dtAkhir - $dtAwal;
        $totalmenit = $dtSelisih / 60;
        $jam = explode('.', $totalmenit / 60);
        $sisamenit = $totalmenit / 60 - $jam[0];
        $sisamenit2 = $sisamenit * 60;
        $jml_jam = $jam[0];
        return $jml_jam . ':' . round($sisamenit2);
    }
    ?>

    <!-- Each sheet element should have the class "sheet" -->
    <!-- "padding-**mm" is optional: you can set 10, 15, 20 or 25 -->
    <section class="sheet padding-10mm">

        <table style="width: 100%;">
            <tr>
                <td style="width: 15%; text-align: center;">
                    <img src="{{ asset('assets/img/lampung.png') }}" width="75" height="80" alt="">
                </td>
                <td style="width: 70%; text-align: center;">
                    <div style="font-family: Arial, Helvetica, sans-serif; font-size: 18px; font-weight: bold;">
                        PEMERINTAH PROVINSI LAMPUNG<br>
                        DINAS PENDIDIKAN<br>
                        SMK NEGERI 2 KALIANDA
                    </div>
                    <div
                        style="font-family: Arial, Helvetica, sans-serif; font-size: 12px; font-style: italic; margin-top: 5px;">
                        Alamat : Jl. Soekarno-Hatta KM 52 Kalianda 35513 Telp. 0727-322282 Fax. 0727-322282
                    </div>
                </td>
                <td style="width: 15%; text-align: center;">
                    <img src="{{ asset('assets/img/logo_smkn2.png') }}" width="75" height="80" alt="">
                </td>
            </tr>
        </table>

        <!-- Garis dua -->
        <hr style="border: 2px solid black; margin: 0;">
        <hr style="border: 1px solid black; margin-top: 1px;">

        <table style="width: 100%; font-family: Arial, Helvetica, sans-serif;">
            <tr>
                <td colspan="4" style="text-align: center;">
                    <div style="font-size: 18px; font-weight: bold;">
                        REKAPITULASI ABSENSI KEHADIRAN SISWA<br>
                        TAHUN PELAJARAN {{ $tahun - 1 }} / {{ $tahun }}<br>
                    </div>
                </td>
            </tr>
        </table>

        <table class="tabeldatamurid">
            <tr>
                <td rowspan="7">
                    @php
                        $path = Storage::url('uploads/murid/' . $murid->foto);
                    @endphp
                    <img src="{{ url($path) }}" alt="" width="150" height="150">
                </td>
            </tr>
            <tr>
                <td>NISN</td>
                <td>:</td>
                <td>{{ $murid->nisn }}</td>
            </tr>
            <tr>
                <td>Nama Murid</td>
                <td>:</td>
                <td>{{ $murid->nama_lengkap }}</td>
            </tr>
            <tr>
                <td>Kelas</td>
                <td>:</td>
                <td>{{ $murid->kelas }}</td>
            </tr>
            <tr>
                <td>Jurusan</td>
                <td>:</td>
                <td>{{ $murid->nama_jurusan }}</td>
            </tr>
            <tr>
                <td>Jenis Kelamin</td>
                <td>:</td>
                <td>{{ $murid->jenis_kelamin }}</td>
            </tr>
            <tr>
                <td>No. HP</td>
                <td>:</td>
                <td>{{ $murid->no_hp }}</td>
            </tr>
        </table>

        <table class="tabelpresensi">
            <tr>
                <th>SEMESTER</th>
                <th>BULAN</th>
                <th>SAKIT</th>
                <th>IZIN</th>
                <th>ALPA</th>
                <th>BOLOS</th>
            </tr>

            @php
                $semesterTabel = [
                    'GANJIL' => [
                        'data' => $rekapGanjil,
                        'total' => $totalGanjil,
                        'nama' => [
                            7 => 'JULI',
                            8 => 'AGUSTUS',
                            9 => 'SEPTEMBER',
                            10 => 'OKTOBER',
                            11 => 'NOVEMBER',
                            12 => 'DESEMBER',
                        ],
                    ],
                    'GENAP' => [
                        'data' => $rekapGenap,
                        'total' => $totalGenap,
                        'nama' => [
                            1 => 'JANUARI',
                            2 => 'FEBRUARI',
                            3 => 'MARET',
                            4 => 'APRIL',
                            5 => 'MEI',
                            6 => 'JUNI',
                        ],
                    ],
                ];
            @endphp

            @foreach ($semesterTabel as $labelSemester => $s)
                @foreach ($s['nama'] as $angka => $namaBulan)
                    <tr>
                        @if ($loop->first)
                            <td rowspan="6">{{ $labelSemester }}</td>
                        @endif
                        <td>{{ $namaBulan }}</td>
                        <td style="text-align: center;">{{ $s['data'][$angka]['sakit'] }}</td>
                        <td style="text-align: center;">{{ $s['data'][$angka]['izin'] }}</td>
                        <td style="text-align: center;">{{ $s['data'][$angka]['alfa'] }}</td>
                        <td style="text-align: center;">{{ $s['data'][$angka]['bolos'] }}</td>
                    </tr>
                @endforeach
                <tr>
                    <td colspan="2">JUMLAH</td>
                    <td style="text-align: center;">{{ $s['total']['sakit'] }}</td>
                    <td style="text-align: center;">{{ $s['total']['izin'] }}</td>
                    <td style="text-align: center;">{{ $s['total']['alfa'] }}</td>
                    <td style="text-align: center;">{{ $s['total']['bolos'] }}</td>
                </tr>
            @endforeach
        </table>

        <table width="100%" style="margin-top: 50px; font-family: Arial, Helvetica, sans-serif; font-size: 12px;">
            <tr>
                <td
                    style="width: 30%; text-align: justify; vertical-align: top; padding: 0px 0px 0px 100px; font-family: 'Times New Roman', Times, serif; font-size: 12px;">
                    Kepala Sekolah <br>
                    SMK Negeri 2 Kalianda,<br><br><br><br><br><br><br>
                    <u><b>NYOMAN MISTER, M.Pd</b></u><br>
                    Pembina<br>
                    NIP. 19680814 200012 1 002
                </td>
                <td
                    style="width: 30%; text-align: justify; vertical-align: top; padding: 0px 0px 0px 100px; font-family: 'Times New Roman', Times, serif; font-size: 12px;">
                    Kalianda, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}<br>
                    Petugas Absensi,
                </td>
            </tr>
        </table>
    </section>

</body>

</html>
