<?php
// require '../vendor/autoload.php';
use Carbon\Carbon;
\Carbon\Carbon::setLocale('id');
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Rekap Presensi Harian</title>

    <!-- Normalize or reset CSS with your favorite library -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/normalize/7.0.0/normalize.min.css">

    <!-- Load paper.css for happy printing -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/paper-css/0.4.1/paper.css">

    <!-- Set page size here: A5, A4 or A3 -->
    <!-- Set also "landscape" if you need -->
    <style>
        @page {
            size: 21cm 33cm;
            margin: 1.5cm 1cm;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            display: flex;
            justify-content: center;
            background-color: #f8f8f8;
            /* Biar kelihatan tengah di web */
        }

        .page {
            width: 19.8cm;
            min-height: 33cm;
            background-color: white;
            padding: 0;
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        #title {
            font-size: 18px;
            font-weight: bold;
            text-align: center;
            margin-top: 10px;
        }

        .tabel-wrapper {
            max-width: 100%;
            overflow-x: auto;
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
            margin: auto;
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


        .txt-hadir {
            color: #28a745;
            font-weight: bold;
        }

        /* hijau */
        .txt-alfa {
            color: #dc3545;
            font-weight: bold;
        }

        /* merah */
        .txt-izin {
            color: #ffc107;
            font-weight: bold;
        }

        /* kuning */
        .txt-sakit {
            color: #0d6efd;
            font-weight: bold;
        }

        /* biru */
        .txt-terlambat {
            color: #795548;
            font-weight: bold;
        }

        /* coklat */
        .txt-bolos {
            color: #6f42c1;
            font-weight: bold;
        }

        /* ungu */



        @media print {
            body {
                background: none;
            }

            .page {
                margin: 0;
                padding: 0;
            }

            .tabelpresensi {
                page-break-inside: avoid;
            }
        }
    </style>
</head>

<!-- Set "A5", "A4" or "A3" for class name -->
<!-- Set also "landscape" if you need -->

<body class="legal potrait">
    <!-- Each sheet element should have the class "sheet" -->
    <!-- "padding-**mm" is optional: you can set 10, 15, 20 or 25 -->
    <section class="sheet padding-10mm">
        <div class="page">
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
                        <img src="{{ asset('assets/img/logo_smkn2.png') }}" width="75" height="80"
                            alt="">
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
                            REKAPITULASI ABSEN SISWA HARIAN<br>
                            TAHUN PELAJARAN<br>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td style="width: 8%; font-size: 14px; font-weight: bold;">Jurusan</td>
                    <td style="width: 2%; font-size: 14px; font-weight: bold; text-align: center;">:</td>
                    <td style="width: 40%; font-size: 14px; font-weight: bold;">{{ $nama_jurusan ?? '...' }}</td>
                </tr>
                <tr>
                    <td style="font-size: 14px; font-weight: bold;">Kelas</td>
                    <td style="font-size: 14px; font-weight: bold; text-align: center;">:</td>
                    <td style="font-size: 14px; font-weight: bold;">{{ $kelas ?? '...' }}</td>
                </tr>
            </table>

            <table class="tabelpresensi">

                <tr>
                    <th colspan="3">{{ $tanggalIndonesia }}</th>
                    <th colspan="2">Jam</th>
                    <th rowspan="2" style="vertical-align: middle;">Ket.</th>
                </tr>

                <tr>
                    <th style="width: 30px; text-align: center;">No</th>
                    <th style="width: 120px; text-align: center;">NISN</th>
                    <th style="width: 180px;">Nama Murid</th>
                    <th style="text-align: center;">
                        Masuk
                    </th>
                    <th style="text-align: center;">
                        Pulang
                    </th>
                </tr>

                @php
                    $no = 1;
                    $total_laki_laki = 0;
                    $total_perempuan = 0;
                @endphp

                @foreach ($rekapGabungan as $r)
                    {{-- Hitung total laki-perempuan --}}
                    @if ($r->jenis_kelamin == 'Laki-laki')
                        @php $total_laki_laki++; @endphp
                    @else
                        @php $total_perempuan++; @endphp
                    @endif

                    {{-- Tentukan keterangan presensi --}}
                    @php
                        $masuk = $r->jam_in;
                        $pulang = $r->jam_out;
                        $ket = $r->keterangan; // langsung dari controller
                    @endphp

                    <tr>
                        <td style="text-align:center;">{{ $no++ }}</td>
                        <td style="text-align:center;">{{ $r->nisn }}</td>

                        <td>
                            @if ($r->jenis_kelamin === 'Perempuan')
                                <b><i>{{ $r->nama_lengkap }}</i></b>
                            @else
                                {{ $r->nama_lengkap }}
                            @endif
                        </td>

                        <td style="text-align:center;">{{ $masuk ?: '-' }}</td>
                        <td style="text-align:center;">{{ $pulang ?: '-' }}</td>

                        <td style="text-align:center;">
                            <span
                                class="
                            {{ strtolower($ket) == 'hadir' ? 'txt-hadir' : '' }}
                            {{ strtolower($ket) == 'alfa' ? 'txt-alfa' : '' }}
                            {{ strtolower($ket) == 'izin' ? 'txt-izin' : '' }}
                            {{ strtolower($ket) == 'sakit' ? 'txt-sakit' : '' }}
                            {{ strtolower($ket) == 'terlambat' ? 'txt-terlambat' : '' }}
                            {{ strtolower($ket) == 'bolos' ? 'txt-bolos' : '' }}
                        ">
                                {{ $ket }}
                            </span>
                        </td>
                    </tr>
                @endforeach
            </table>

            <table width="100%" style="margin-top: 20px; font-family: Arial, Helvetica, sans-serif;">
                <tr>
                    <td style="width: 40%; vertical-align: top;">
                        <b>Keterangan :</b><br><br>
                        <table style="width: 50%;">
                            <tr>
                                <td style="width: 30%; font-size: 14px;">Laki-laki</td>
                                <td style="width: 5%; text-align: center; font-size: 14px;">:</td>
                                <td style="font-size: 14px;">{{ $total_laki_laki }}</td>
                            </tr>
                            <tr>
                                <td style="font-size: 14px;">Perempuan</td>
                                <td style="text-align: center; font-size: 14px;">:</td>
                                <td style="font-size: 14px;">{{ $total_perempuan }}</td>
                            </tr>
                            <tr>
                                <td style="font-size: 14px;">Jumlah</td>
                                <td style="text-align: center; font-size: 14px;">:</td>
                                <td style="font-size: 14px;">{{ $total_laki_laki + $total_perempuan }}</td>
                            </tr>
                        </table>
                    </td>
                    <td
                        style="width: 30%; text-align: justify; vertical-align: top; padding: 0px 5px 5px 20px; font-family: 'Times New Roman', Times, serif; font-size: 14px;">
                        Kepala Sekolah <br>
                        SMK Negeri 2 Kalianda,<br><br><br><br><br><br><br>
                        <u><b>NYOMAN MISTER, M.Pd</b></u><br>
                        Pembina<br>
                        NIP. 19680814 200012 1 002
                    </td>
                    <td
                        style="width: 30%; text-align: justify; vertical-align: top; padding: 0px 5px 5px 20px; font-family: 'Times New Roman', Times, serif; font-size: 14px;">
                        Kalianda, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}<br>
                        <!--Kalianda, {{ $tanggalFormatted }}<br>-->
                        Petugas Absensi,
                    </td>
                </tr>
            </table>

            <table style="width: 100%;">
                <tr>
                    <td style="text-align: left;">
                        <img src="{{ asset('assets/img/logo-KAN.png') }}" width="65" height="30" alt="">
                    </td>
                </tr>
            </table>
        </div>
    </section>
</body>

</html>
