<?php
// require '../vendor/autoload.php';
use Carbon\Carbon;
\Carbon\Carbon::setLocale('id');
$conn = new mysqli('localhost', 'u859704623_fatur8', 'Presensismkn2kld123*', 'u859704623_aplikasi_absen');
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Rekap Presensi Tahun</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/normalize/7.0.0/normalize.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/paper-css/0.4.1/paper.css">

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels"></script>

    <style>
        @page {
            size: 21cm 33cm;
            margin: 1.5cm 1cm;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f8f8f8;
        }

        .page {
            width: 19.8cm;
            min-height: 30cm;
            background-color: white;
            margin: 0 auto;
            box-sizing: border-box;
            page-break-after: always;
            position: relative;
        }

        .page:last-child {
            page-break-after: auto;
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
            font-size: 8px;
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
            font-size: 8px;
            word-break: break-word;
        }

        .tabelpresensi tr td {
            border: 1px solid #131212;
            padding: 1px;
            font-size: 10px;
            word-break: break-word;
        }

        .tulisan-vertikal {
            writing-mode: vertical-lr;
            transform: rotate(180deg);
            white-space: nowrap;
        }

        @media print {
            body {
                background-color: white !important;
                display: block !important;
            }

            .page {
                page-break-after: always;
                display: block;
                width: 100%;
                margin: 0 auto;
            }

            .page:last-child {
                page-break-after: auto;
            }

            .tabelpresensi {
                page-break-inside: avoid;
            }
        }
    </style>
</head>

<body class="legal potrait">
    <div class="sheet padding-10mm">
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

            <hr style="border: 2px solid black; margin: 0;">
            <hr style="border: 1px solid black; margin-top: 1px;">

            <table style="width: 100%; font-family: Arial, Helvetica, sans-serif;">
                <tr>
                    <td colspan="4" style="text-align: center;">
                        <div style="font-size: 18px; font-weight: bold;">
                            REKAPITULASI ABSEN SISWA SATU TAHUN<br>
                            TAHUN PELAJARAN {{ $tahun - 1 }}/{{ $tahun }}<br>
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
                    <th colspan="3">TAHUN {{ $tahun - 1 }}/{{ $tahun }}</th>
                    <th colspan="10">SEMESTER</th>
                    <th rowspan="3" style="vertical-align: top; background-color: green; color: white;">
                        H<br>A<br>D<br>I<br>R</th>
                    <th rowspan="3" style="vertical-align: top; background-color: red; color: white;">
                        A<br>L<br>F<br>A
                    </th>
                    <th rowspan="3" style="vertical-align: top; background-color: yellow; color: black;">
                        I<br>Z<br>I<br>N</th>
                    <th rowspan="3" style="vertical-align: top; background-color: blue; color: white;">
                        S<br>A<br>K<br>I<br>T</th>
                    <th rowspan="3" style="vertical-align: top; background-color: purple; color: white;">
                        B<br>O<br>L<br>O<br>S</th>
                    <th rowspan="3" style="vertical-align: top;">K<br>e<br>t.</th>
                </tr>
                <tr>
                    <th rowspan="2" style="width: 30px; text-align: center;">No.</th>
                    <th rowspan="2" style="width: 60px; text-align: center;">NISN</th>
                    <th rowspan="2" style="width: 170px;">Nama Murid</th>
                    <th colspan="5">GANJIL</th>
                    <th colspan="5">GENAP</th>
                </tr>
                <tr>
                    <th style="vertical-align: top; background-color: green; color: white;">H<br>A<br>D<br>I<br>R</th>
                    <th style="vertical-align: top; background-color: red; color: white;">A<br>L<br>F<br>A</th>
                    <th style="vertical-align: top; background-color: yellow; color: black;">I<br>Z<br>I<br>N</th>
                    <th style="vertical-align: top; background-color: blue; color: white;">S<br>A<br>K<br>I<br>T</th>
                    <th style="vertical-align: top; background-color: purple; color: white;">B<br>O<br>L<br>O<br>S</th>

                    <th style="vertical-align: top; background-color: green; color: white;">H<br>A<br>D<br>I<br>R</th>
                    <th style="vertical-align: top; background-color: red; color: white;">A<br>L<br>F<br>A</th>
                    <th style="vertical-align: top; background-color: yellow; color: black;">I<br>Z<br>I<br>N</th>
                    <th style="vertical-align: top; background-color: blue; color: white;">S<br>A<br>K<br>I<br>T</th>
                    <th style="vertical-align: top; background-color: purple; color: white;">B<br>O<br>L<br>O<br>S</th>
                </tr>

                @php
                    $no = 1;
                    $total_laki_laki = 0;
                    $total_perempuan = 0;
                @endphp

                @foreach ($rekaptahunan as $d)
                    @php
                        if ($d->jenis_kelamin == 'Laki-laki') {
                            $total_laki_laki++;
                        } else {
                            $total_perempuan++;
                        }
                        $pelanggaran = $d->tahun['alfa'] + $d->tahun['bolos'];
                    @endphp
                    <tr>
                        <td style="text-align: center; width: 30px;">{{ $no++ }}</td>
                        <td style="width: 60px;">{{ $d->nisn }}</td>
                        <td style="width: 170px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                            @if ($d->jenis_kelamin === 'Perempuan')
                                <b><i>{{ $d->nama_lengkap }}</i></b>
                            @else
                                {{ $d->nama_lengkap }}
                            @endif
                        </td>

                        @foreach (['ganjil', 'genap', 'tahun'] as $k)
                            @php $s = $d->{$k}; @endphp
                            <td style="text-align: center;">{{ $s['hadir'] }}</td>
                            <td style="text-align: center;">{{ $s['alfa'] }}</td>
                            <td style="text-align: center;">{{ $s['izin'] }}</td>
                            <td style="text-align: center;">{{ $s['sakit'] }}</td>
                            <td style="text-align: center;">{{ $s['bolos'] }}</td>
                        @endforeach

                        <td style="text-align: center;">
                            @if ($pelanggaran >= 24)
                                P3
                            @elseif ($pelanggaran >= 16)
                                P2
                            @elseif ($pelanggaran >= 8)
                                P1
                            @endif
                        </td>
                    </tr>
                @endforeach
            </table>

            <table width="100%" style="margin-top: 20px; font-family: Arial, Helvetica, sans-serif; font-size: 12px;">
                <tr>
                    <td style="width: 40%; vertical-align: top;">
                        <table style="width: 50%;">
                            <tr>
                                <td style="width: 30%; font-size: 11px;">Laki-laki</td>
                                <td style="width: 5%; text-align: center; font-size: 11px;">:</td>
                                <td style="font-size: 11px;">{{ $total_laki_laki }}</td>
                            </tr>
                            <tr>
                                <td style="font-size: 11px;">Perempuan</td>
                                <td style="text-align: center; font-size: 11px;">:</td>
                                <td style="font-size: 11px;">{{ $total_perempuan }}</td>
                            </tr>
                            <tr>
                                <td style="font-size: 11px;">Jumlah</td>
                                <td style="text-align: center; font-size: 11px;">:</td>
                                <td style="font-size: 11px;">{{ $total_laki_laki + $total_perempuan }}</td>
                            </tr>
                        </table>
                    </td>
                    <td
                        style="width: 30%; text-align: justify; vertical-align: top; padding: 0px 5px 5px 20px; font-family: 'Times New Roman', Times, serif; font-size: 12px;">
                        Kepala Sekolah <br>
                        SMK Negeri 2 Kalianda,<br><br><br><br><br><br><br>
                        <u><b>NYOMAN MISTER, M.Pd</b></u><br>
                        Pembina<br>
                        NIP. 19680814 200012 1 002
                    </td>
                    <td
                        style="width: 30%; text-align: justify; vertical-align: top; padding: 0px 5px 5px 20px; font-family: 'Times New Roman', Times, serif; font-size: 12px;">
                        Kalianda, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}<br>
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
    </div>

    <div class="sheet padding-10mm">
        <div class="page">
            <table style="width: 100%;">
                <tr>
                    <td style="width: 15%; text-align: center;">
                        <img src="{{ asset('assets/img/lampung.png') }}" width="75" height="80"
                            alt="">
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
            <hr style="border: 2px solid black; margin: 0;">
            <hr style="border: 1px solid black; margin-top: 1px;">
            <table style="width: 100%; font-family: Arial, Helvetica, sans-serif;">
                <tr>
                    <td colspan="4" style="text-align: center;">
                        <div style="font-size: 18px; font-weight: bold;">
                            DIAGRAM PERSENTASE KEHADIRAN MURID<br>
                            TAHUN PELAJARAN {{ $tahun - 1 }}/{{ $tahun }}<br>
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
            <canvas id="presensiChart"></canvas>
            <script>
                Chart.register(ChartDataLabels);
                const data = {
                    labels: ['Hadir', 'Alfa', 'Izin', 'Sakit', 'Bolos'],
                    datasets: [{
                        label: 'Jumlah Presensi',
                        data: [
                            {{ $grand['hadir'] }},
                            {{ $grand['alfa'] }},
                            {{ $grand['izin'] }},
                            {{ $grand['sakit'] }},
                            {{ $grand['bolos'] }}
                        ],
                        backgroundColor: [
                            'green',
                            'red',
                            'yellow',
                            'blue',
                            'purple'
                        ],
                        borderWidth: 1
                    }]
                };

                const config = {
                    type: 'pie',
                    data: data,
                    options: {
                        responsive: true,
                        plugins: {
                            legend: {
                                position: 'bottom'
                            },
                            datalabels: {
                                formatter: (value, context) => {
                                    const total = context.chart.data.datasets[0].data.reduce((a, b) => a + b, 0);
                                    const percentage = (value / total * 100).toFixed(1);
                                    return `${context.chart.data.labels[context.dataIndex]}: ${percentage}%`;
                                },
                                color: 'black',
                                font: {
                                    weight: 'bold',
                                    size: 16
                                }
                            }
                        }
                    },
                    plugins: [ChartDataLabels]
                };

                new Chart(document.getElementById('presensiChart'), config);
            </script>
            <table style="width: 100%;">
                <tr>
                    <td style="text-align: left;">
                        <img src="{{ asset('assets/img/logo-KAN.png') }}" width="65" height="30"
                            alt="">
                    </td>
                </tr>
            </table>
        </div>
    </div>
</body>

</html>
<?php
$conn->close();
?>
