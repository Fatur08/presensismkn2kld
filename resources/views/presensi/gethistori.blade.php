<?php
// require '../vendor/autoload.php';
use Carbon\Carbon;
\Carbon\Carbon::setLocale('id');
?>
@if ($histori->isEmpty())
    <div class="alert alert-outline-warning">
        <p>Data Belum Ada</p>
    </div>
@endif
<ul class="listview image-listview">
    @php
        $no = 1;
    @endphp
    <style>
        th {
            font-size: 13px;
            text-align: center;
        }

        td {
            font-size: 13px;
            text-align: center;
        }
    </style>
    <table style="width: 100%;">
        <tr>
            <th>No.</th>
            <th>Hari / Tgl</th>
            <th>Jam Masuk</th>
            <th>Jam Pulang</th>
            <th>Keterangan</th>
        </tr>
        @foreach ($histori as $d)
            <tr>
                <td>{{ $no++ }}</td>
                <td>
                    <div>{{ \Carbon\Carbon::parse($d->tgl_presensi)->translatedFormat('l') }}</div>
                    <div>{{ date('d-m-Y', strtotime($d->tgl_presensi)) }}</div>
                </td>
                <td>
                    <span class="{{ $d->status === 'hadir' ? 'bg-success' : 'bg-danger' }}"
                        style="color:#fff; padding:2px 8px; border-radius:6px; font-size:12px;">
                        {{ $d->jam_in }}
                    </span>
                </td>
                <td>
                    <span class="{{ $d->jam_out != null ? 'bg-success' : 'bg-danger' }}"
                        style="color:#fff; padding:2px 8px; border-radius:6px; font-size:12px;">
                        {{ $d->jam_out != null ? $d->jam_out : 'Belum Absen' }}
                    </span>
                </td>
                @php
                    $isBolos = $d->jam_in && !$d->jam_out && ($d->tgl_presensi < $hariini || $sudahTutup);
                @endphp
                <td>
                    @if ($isBolos)
                        <span class="bg-danger"
                            style="color:#fff; padding:2px 8px; border-radius:6px; font-size:12px;">Bolos</span>
                    @elseif ($d->jam_in && $d->jam_out)
                        @if ($d->status === 'terlambat')
                            <span class="bg-primary"
                                style="color:#fff; padding:2px 8px; border-radius:6px; font-size:12px;">Terlambat</span>
                        @else
                            <span class="bg-success"
                                style="color:#fff; padding:2px 8px; border-radius:6px; font-size:12px;">Hadir</span>
                        @endif
                    @endif
                </td>
            </tr>
        @endforeach
        <tr>
            <td colspan="5">-</td>
        </tr>
        <tr>
            <td colspan="5">-</td>
        </tr>
        <tr>
            <td colspan="5">-</td>
        </tr>
    </table>
</ul>
