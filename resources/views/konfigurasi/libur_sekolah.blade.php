@extends('layouts.admin.tabler')
@section('content')
    <div class="page-header d-print-none">
        <div class="container-xl">
            <div class="row align-items-center justify-content-between">
                <div class="col-auto">
                    <h2 class="page-title">
                        Konfigurasi Libur Sekolah
                    </h2>
                </div>
                <div class="col-auto">
                    <a href="#" class="btn btn-primary" id="btnTambahmurid">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            class="icon icon-tabler icons-tabler-outline icon-tabler-plus">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <path d="M12 5l0 14" />
                            <path d="M5 12l14 0" />
                        </svg>
                        Tambah Data Libur
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection