<?php
use Carbon\Carbon;
\Carbon\Carbon::setLocale('id');
?>
@extends('layouts.presensi')
@section('content')
    <style>
        .logout {
            position: absolute;
            color: white;
            font-size: 30px;
            text-decoration: none;
            right: 8px;
        }

        .logout:hover {
            color: white;
        }
    </style>
    <!-- App Capsule -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <div id="appCapsule">
        <div class="section" id="user-section">
            <a href="/proseslogout" class="logout">
                <ion-icon name="exit-outline"></ion-icon>
            </a>
            <div id="user-detail" style="display: flex; align-items: center;">
                <div class="avatar" style="margin-right: 10px;">
                    @if (Auth::guard('murid')->user()->foto)
                        @php
                            $path = Storage::url('uploads/murid/' . Auth::guard('murid')->user()->foto);
                        @endphp
                        <img src="{{ url($path) }}?v={{ time() }}" alt="avatar" class="imaged"
                            style="width: 2cm; height: 2cm; object-fit: cover; border-radius: 8px;">
                    @else
                        <img src="assets/img/sample/avatar/avatar1.jpg" alt="avatar" class="imaged w64 rounded">
                    @endif
                </div>
                <div id="user-info"
                    style="display: flex; flex-direction: column; justify-content: center; line-height: 1.3;">
                    <h3 id="user-name" style="margin: 0; font-size: 1rem;">{{ $murid->nama_lengkap }}</h3>
                    <h4 id="user-class" style="margin: 0; font-size: 1rem; color: #f0f0f0;">{{ $murid->kelas }}</h4>
                    <span id="user-role"
                        style="font-size: 0.85rem; color: #f0f0f0;">{{ $murid->nama_jurusan ?? 'Jurusan Tidak Ditemukan' }}</span>
                </div>
            </div>
        </div>
        <div class="section" id="menu-section">
            <div class="card">
                <div class="card-body text-center">
                    <div class="list-menu">
                        <div class="item-menu text-center">
                            <div class="menu-icon">
                                <a href="/editprofile" class="green" style="font-size: 40px;">
                                    <ion-icon name="person-sharp"></ion-icon>
                                </a>
                            </div>
                            <div class="menu-name">
                                <span class="text-center">Profil</span>
                            </div>
                        </div>
                        <div class="item-menu text-center">
                            <div class="menu-icon">
                                <a href="/presensi/izin" class="danger" style="font-size: 40px;">
                                    <ion-icon name="calendar-number"></ion-icon>
                                </a>
                            </div>
                            <div class="menu-name">
                                <span class="text-center">Izin</span>
                            </div>
                        </div>
                        <div class="item-menu text-center">
                            <div class="menu-icon">
                                <a href="/presensi/histori" class="warning" style="font-size: 40px;">
                                    <ion-icon name="document-text"></ion-icon>
                                </a>
                            </div>
                            <div class="menu-name">
                                <span class="text-center">Histori</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="section mt-2" id="presence-section">
            <div class="todaypresence">
                <div class="row">
                    <div class="col-6">
                        <div class="card gradasigreen">
                            <div class="card-body">
                                <div class="presencecontent">
                                    <div class="presencedetail">
                                        <h4 class="presencetitle">Absen Masuk</h4>
                                        <span>{{ $presensihariini != null ? $presensihariini->jam_in : 'Belum Absen' }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="card gradasired">
                            <div class="card-body">
                                <div class="presencecontent">
                                    <div class="presencedetail">
                                        <h4 class="presencetitle">Absen Pulang</h4>
                                        <span>{{ $presensihariini != null && $presensihariini->jam_out != null ? $presensihariini->jam_out : 'Belum Absen' }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div id="rekappresensi" style="margin-bottom: 100px;">
                <h3>Rekap Presensi {{ $namabulan[$bulanini] }} {{ $tahunini }}</h3>

                @php
                    $kotakRekap = [
                        [
                            'label' => 'Hadir',
                            'jumlah' => $rekappresensi->jmlhadir,
                            'ikon' => 'accessibility-outline',
                            'warna' => '#1e6fff',
                        ],
                        [
                            'label' => 'Izin',
                            'jumlah' => $rekapizin->jmlizin,
                            'ikon' => 'newspaper-outline',
                            'warna' => '#1fa75a',
                        ],
                        [
                            'label' => 'Sakit',
                            'jumlah' => $rekapizin->jmlsakit,
                            'ikon' => 'medkit-outline',
                            'warna' => '#f59e0b',
                        ],
                        [
                            'label' => 'Terlambat',
                            'jumlah' => $rekappresensi->jmlterlambat,
                            'ikon' => 'alarm-outline',
                            'warna' => '#e5383b',
                        ],
                    ];
                @endphp

                <div class="row">
                    @foreach ($kotakRekap as $k)
                        <div class="col-6 mb-2">
                            <div class="card" style="border-radius: 14px; border-left: 5px solid {{ $k['warna'] }};">
                                <div class="card-body d-flex align-items-center"
                                    style="padding: 18px 16px; min-height: 120px;">
                                    <ion-icon name="{{ $k['ikon'] }}"
                                        style="font-size: 2.4rem; color: {{ $k['warna'] }}; flex-shrink: 0;"></ion-icon>
                                    <div style="margin-left: 14px; line-height: 1.2;">
                                        <div style="font-size: 2rem; font-weight: 700; color: #141515;">
                                            {{ $k['jumlah'] }}
                                        </div>
                                        <div style="font-size: 0.95rem; font-weight: 500; white-space: nowrap;">
                                            {{ $k['label'] }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    <!-- * App Capsule -->
@endsection
