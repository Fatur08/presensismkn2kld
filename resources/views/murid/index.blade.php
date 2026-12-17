@extends('layouts.admin.tabler')
@section('content')
    <div class="page-header d-print-none">
        <div class="container-xl">
            <div class="row align-items-center justify-content-between">
                <div class="col-auto">
                    <h2 class="page-title">
                        Data Murid
                    </h2>
                </div>
                <div class="col-auto">
                    <a href="#" class="btn btn-primary" id="btnTambahmurid">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-plus">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <path d="M12 5l0 14" />
                            <path d="M5 12l14 0" />
                        </svg>
                        Tambah Data
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="page-body">
        <div class="container-xl">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-12">
                                    @if (Session::get('success'))
                                        <div class="alert alert-success">
                                            {{ Session::get('success') }}
                                        </div>
                                    @endif
                                    @if (Session::get('error'))
                                        <div class="alert alert-warning">
                                            {{ Session::get('error') }}
                                        </div>
                                    @endif
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12">
                                    <form action="/murid" method="GET">
                                        <div class="row">
                                            <div class="col-4">
                                                <div class="form-group">
                                                    <input type="text" class="form-control" name="nama_murid"
                                                        id="nama_murid" placeholder="Nama Murid"
                                                        value="{{ Request('nama_murid') }}">
                                                </div>
                                            </div>
                                            <div class="col-2">
                                                <div class="form-group">
                                                    <select name="pilih_kelas" id="pilih_kelas" class="form-select">
                                                        <option value="">Kelas</option>
                                                        <option value="X"
                                                            {{ request('pilih_kelas') == 'X' ? 'selected' : '' }}>Kelas X
                                                        </option>
                                                        <option value="XI"
                                                            {{ request('pilih_kelas') == 'XI' ? 'selected' : '' }}>Kelas XI
                                                        </option>
                                                        <option value="XII"
                                                            {{ request('pilih_kelas') == 'XII' ? 'selected' : '' }}>Kelas
                                                            XII</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-4">
                                                <div class="form-group">
                                                    <select name="pilih_kode_jurusan" id="pilih_kode_jurusan"
                                                        class="form-select">
                                                        <option value="">Jurusan</option>
                                                        @foreach ($jurusan as $d)
                                                            <option
                                                                {{ Request('kode_jurusan') == $d->kode_jurusan ? 'selected' : '' }}
                                                                value="{{ $d->kode_jurusan }}">{{ $d->nama_jurusan }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-2">
                                                <div class="form-group">
                                                    <button class="btn btn-primary w-100" type="submit">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                            height="24" viewBox="0 0 24 24" fill="none"
                                                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                            stroke-linejoin="round"
                                                            class="icon icon-tabler icons-tabler-outline icon-tabler-search">
                                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                            <path d="M10 10m-7 0a7 7 0 1 0 14 0a7 7 0 1 0 -14 0" />
                                                            <path d="M21 21l-6 -6" />
                                                        </svg>
                                                        Cari Data
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-12">
                                    @if (!$sudahCari)
                                        <div class="alert alert-info text-center">
                                            Silakan lakukan pencarian terlebih dahulu
                                        </div>
                                    @elseif($dataKosong)
                                        <div class="alert alert-warning text-center">
                                            Data tidak ditemukan
                                        </div>
                                    @else
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr>
                                                    <th style='text-align: center;'>No.</th>
                                                    <th style='text-align: center;'>NISN</th>
                                                    <th style='text-align: center;'>Nama</th>
                                                    <th style='text-align: center;'>Kelas</th>
                                                    <th style='text-align: center;'>Jenis Kelamin</th>
                                                    <th style='text-align: center;'>No. HP</th>
                                                    <th style='text-align: center;'>Foto</th>
                                                    <th style='text-align: center;'>Jurusan</th>
                                                    <th style='text-align: center;'>Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($murid as $d)
                                                    @php
                                                        $path = Storage::url('uploads/murid/' . $d->foto);
                                                    @endphp
                                                    <tr>
                                                        <td style='text-align: center;'>
                                                            {{ $loop->iteration + $murid->firstItem() - 1 }}</td>
                                                        <td>{{ str_pad($d->nisn, 10, '0', STR_PAD_LEFT) }}</td>
                                                        <td>{{ $d->nama_lengkap }}</td>
                                                        <td style='text-align: center;'>{{ $d->kelas }}</td>
                                                        <td style='text-align: center;'>{{ $d->jenis_kelamin }}</td>
                                                        <td style='text-align: center;'>{{ $d->no_hp }}</td>
                                                        <td style='text-align: center;'>
                                                            @if (empty($d->foto))
                                                                <img src="{{ asset('assets/img/nophoto.jpg') }}"
                                                                    class="avatar" alt="">
                                                            @else
                                                                <img src="{{ url($path) }}?v={{ time() }}"
                                                                    class="avatar" alt="">
                                                            @endif
                                                        </td>
                                                        <td style='text-align: center;'>{{ $d->kode_jurusan }}</td>
                                                        <td style='text-align: center;'>
                                                            <div class="d-flex flex-column gap-1"
                                                                style="min-width: 150px;">
                                                                <a href="#" class="edit btn btn-info btn-sm"
                                                                    data-nisn="{{ str_pad($d->nisn, 10, '0', STR_PAD_LEFT) }}">
                                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                                        stroke="currentColor" stroke-width="2"
                                                                        stroke-linecap="round" stroke-linejoin="round"
                                                                        class="icon icon-tabler icon-tabler-edit">
                                                                        <path stroke="none" d="M0 0h24v24H0z"
                                                                            fill="none" />
                                                                        <path
                                                                            d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1" />
                                                                        <path
                                                                            d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z" />
                                                                        <path d="M16 5l3 3" />
                                                                    </svg>
                                                                    Edit Data
                                                                </a>
                                                                <form
                                                                    action="/murid/{{ str_pad($d->nisn, 10, '0', STR_PAD_LEFT) }}/resetpassword"
                                                                    method="POST" style="margin:0;">
                                                                    @csrf
                                                                    <a class="btn btn-warning btn-sm reset-confirm w-100">
                                                                        <svg xmlns="http://www.w3.org/2000/svg"
                                                                            width="24" height="24"
                                                                            viewBox="0 0 24 24" fill="none"
                                                                            stroke="currentColor" stroke-width="2"
                                                                            stroke-linecap="round" stroke-linejoin="round"
                                                                            class="icon icon-tabler icon-tabler-key">
                                                                            <path stroke="none" d="M0 0h24v24H0z"
                                                                                fill="none" />
                                                                            <path
                                                                                d="M16.555 3.843l3.602 3.602a2.877 2.877 0 0 1 0 4.069l-2.643 2.643a2.877 2.877 0 0 1 -4.069 0l-.301 -.301l-6.558 6.558a2 2 0 0 1 -1.239 .578l-.175 .008h-1.172a1 1 0 0 1 -.993 -.883l-.007 -.117v-1.172a2 2 0 0 1 .467 -1.284l.119 -.13l.414 -.414h2v-2h2v-2l2.144 -2.144l-.301 -.301a2.877 2.877 0 0 1 0 -4.069l2.643 -2.643a2.877 2.877 0 0 1 4.069 0z" />
                                                                            <path d="M15 9h.01" />
                                                                        </svg>
                                                                        Reset Password
                                                                    </a>
                                                                </form>
                                                                <form
                                                                    action="/murid/{{ str_pad($d->nisn, 10, '0', STR_PAD_LEFT) }}/delete"
                                                                    method="POST" style="margin:0;">
                                                                    @csrf
                                                                    <a class="btn btn-danger btn-sm delete-confirm w-100">
                                                                        <svg xmlns="http://www.w3.org/2000/svg"
                                                                            width="24" height="24"
                                                                            viewBox="0 0 24 24" fill="currentColor"
                                                                            class="icon icon-tabler icons-tabler-filled icon-tabler-trash">
                                                                            <path stroke="none" d="M0 0h24v24H0z"
                                                                                fill="none" />
                                                                            <path
                                                                                d="M20 6a1 1 0 0 1 .117 1.993l-.117 .007h-.081l-.919 11a3 3 0 0 1 -2.824 2.995l-.176 .005h-8c-1.598 0 -2.904 -1.249 -2.992 -2.75l-.005 -.167l-.923 -11.083h-.08a1 1 0 0 1 -.117 -1.993l.117 -.007h16z" />
                                                                            <path
                                                                                d="M14 2a2 2 0 0 1 2 2a1 1 0 0 1 -1.993 .117l-.007 -.117h-4l-.007 .117a1 1 0 0 1 -1.993 -.117a2 2 0 0 1 1.85 -1.995l.15 -.005h4z" />
                                                                        </svg>
                                                                        Hapus
                                                                    </a>
                                                                </form>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    @endif
                                </div>
                            </div>
                            <!--{{ $murid->links('vendor.pagination.bootstrap-5') }}-->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal Input Murid --}}
    <div class="modal modal-blur fade" id="modal-inputmurid" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Data Murid</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="/murid/store" method="POST" id="FormTambahMurid" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-12">
                                <div class="input-icon mb-3">
                                    <span class="input-icon-addon">
                                        <!-- Download SVG icon from http://tabler-icons.io/i/user -->
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round"
                                            class="icon icon-tabler icons-tabler-outline icon-tabler-barcode">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path d="M4 7v-1a2 2 0 0 1 2 -2h2" />
                                            <path d="M4 17v1a2 2 0 0 0 2 2h2" />
                                            <path d="M16 4h2a2 2 0 0 1 2 2v1" />
                                            <path d="M16 20h2a2 2 0 0 0 2 -2v-1" />
                                            <path d="M5 11h1v2h-1z" />
                                            <path d="M10 11l0 2" />
                                            <path d="M14 11h1v2h-1z" />
                                            <path d="M19 11l0 2" />
                                        </svg>
                                    </span>
                                    <input type="text" id="nisn" name="nisn" class="form-control"
                                        placeholder="Masukkan NISN" inputmode="numeric" pattern="[0-9]+" minlength="10"
                                        maxlength="10" oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12">
                                <div class="input-icon mb-3">
                                    <span class="input-icon-addon">
                                        <!-- Download SVG icon from http://tabler-icons.io/i/user -->
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round"
                                            class="icon icon-tabler icons-tabler-outline icon-tabler-user">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0" />
                                            <path d="M6 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" />
                                        </svg>
                                    </span>
                                    <input type="text" value="" id="nama_lengkap" class="form-control"
                                        name="nama_lengkap" placeholder="Nama Lengkap">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12">
                                <div class="input-icon mb-3">
                                    <select name="jenis_kelamin" id="jenis_kelamin" class="form-select">
                                        <option value="">Pilih Jenis Kelamin</option>
                                        <option value="Laki-laki">Laki-laki</option>
                                        <option value="Perempuan">Perempuan</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12">
                                <div class="input-icon mb-3">
                                    <select name="kelas" id="kelas" class="form-select">
                                        <option value="">Pilih Kelas</option>
                                        <option value="X">Kelas X</option>
                                        <option value="XI">Kelas XI</option>
                                        <option value="XII">Kelas XII</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12">
                                <select name="kode_jurusan" id="kode_jurusan" class="form-select">
                                    <option value="">Pilih Jurusan</option>
                                    @foreach ($jurusan as $d)
                                        <option {{ Request('kode_jurusan') == $d->kode_jurusan ? 'selected' : '' }}
                                            value="{{ $d->kode_jurusan }}">{{ $d->nama_jurusan }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-12">
                                <div class="input-icon">
                                    <span class="input-icon-addon">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round"
                                            class="icon icon-tabler icon-tabler-phone">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path d="M5 4h4l2 5l-2.5 1.5a11 11 0 0 0 5 5l1.5 -2.5l5 2v4
                                                         a2 2 0 0 1 -2 2a16 16 0 0 1 -15 -15a2 2 0 0 1 2 -2" />
                                        </svg>
                                    </span>

                                    <input type="text" id="no_hp" name="no_hp" class="form-control"
                                        placeholder="Masukkan Nomor HP" inputmode="numeric" pattern="[0-9]+"
                                        minlength="10" maxlength="15"
                                        oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                                </div>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-12">
                                <small class="text-muted">
                                    Nomor HP hanya boleh angka (contoh: 08xxxxxxxxxx)
                                </small>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-6">
                                <input type="file" id="foto" name="foto" class="form-control">
                            </div>
                            <div class="col-6 mt-2">
                                <label>Masukkan Foto Murid</label>
                            </div>
                        </div>
                        <div class="row mt-2">
                            <div class="col-12">
                                <div class="form-group">
                                    <button class="btn btn-primary w-100">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round"
                                            class="icon icon-tabler icons-tabler-outline icon-tabler-send">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path d="M10 14l11 -11" />
                                            <path
                                                d="M21 3l-6.5 18a.55 .55 0 0 1 -1 0l-3.5 -7l-7 -3.5a.55 .55 0 0 1 0 -1l18 -6.5" />
                                        </svg>
                                        Simpan
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal Edit --}}
    <div class="modal modal-blur fade" id="modal-editmurid" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Data Murid</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="loadeditform">

                </div>
            </div>
        </div>
    </div>
@endsection
@push('myscript')
    <script>
        $(function() {
            $("#btnTambahmurid").click(function() {
                $("#modal-inputmurid").modal("show");
            });

            $(".edit").click(function() {
                var nisn = $(this).data('nisn');
                console.log("NISN yang dikirim : ", nisn);
                $.ajax({
                    type: 'POST',
                    url: '/murid/edit',
                    cache: false,
                    data: {
                        _token: "{{ csrf_token() }}",
                        nisn: nisn
                    },
                    success: function(respond) {
                        $("#loadeditform").html(respond);
                    }
                });
                $("#modal-editmurid").modal("show");
            });

            $(".delete-confirm").click(function(e) {
                var form = $(this).closest('form');
                e.preventDefault();
                Swal.fire({
                    title: "Apakah Anda Yakin Data ini Ingin Di Hapus?",
                    text: "Jika Ya Maka Data Akan Terhapus Permanen",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "Ya, Hapus Saja",
                    cancelButtonText: "Batalkan"
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                        Swal.fire({
                            title: "Deleted!",
                            text: "Data Berhasil Di Hapus",
                            icon: "success"
                        });
                    }
                });
            });

            $(".reset-confirm").click(function(e) {
                var form = $(this).closest('form');
                e.preventDefault();
                Swal.fire({
                    title: "Reset password murid ini?",
                    text: "Password akan dikembalikan menjadi 12345",
                    icon: "question",
                    showCancelButton: true,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "Ya, Reset",
                    cancelButtonText: "Batalkan"
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });

            $("#FormTambahMurid").submit(function() {
                var nisn = $("#nisn").val();
                var nama_lengkap = $("#nama_lengkap").val();
                var jenis_kelamin = $("#jenis_kelamin").val();
                var kelas = $("#kelas").val();
                var kode_jurusan = $("#kode_jurusan").val();
                var no_hp = $("#no_hp").val();
                var foto = $("#foto").val();
                if (nisn == "") {
                    Swal.fire({
                        title: 'Warning!',
                        text: 'NISN Harus Diisi',
                        icon: 'warning',
                        confirmButtonText: 'OK'
                    }).then(() => {
                        $("#nisn").focus();
                    });
                    return false;
                } else if (nisn.length !== 10) {
                    Swal.fire({
                        title: 'Warning!',
                        text: 'NISN harus tepat 10 digit angka',
                        icon: 'warning',
                        confirmButtonText: 'OK'
                    }).then(() => {
                        $("#nisn").focus();
                    });
                    return false;
                } else if (nama_lengkap == "") {
                    Swal.fire({
                        title: 'Warning!',
                        text: 'Nama Harus Diisi',
                        icon: 'warning',
                        confirmButtonText: 'OK'
                    }).then(() => {
                        $("#nama_lengkap").focus();
                    });
                    return false;
                } else if (jenis_kelamin == "") {
                    Swal.fire({
                        title: 'Warning!',
                        text: 'Jenis Kelamin Harus Diisi',
                        icon: 'warning',
                        confirmButtonText: 'OK'
                    }).then(() => {
                        $("#jenis_kelamin").focus();
                    });
                    return false;
                } else if (kelas == "") {
                    Swal.fire({
                        title: 'Warning!',
                        text: 'Kelas Harus Diisi',
                        icon: 'warning',
                        confirmButtonText: 'OK'
                    }).then(() => {
                        $("#kelas").focus();
                    });
                    return false;
                } else if (kode_jurusan == "") {
                    Swal.fire({
                        title: 'Warning!',
                        text: 'Jurusan Harus Diisi',
                        icon: 'warning',
                        confirmButtonText: 'OK'
                    }).then(() => {
                        $("#kode_jurusan").focus();
                    });
                    return false;
                } else if (no_hp == "") {
                    Swal.fire({
                        title: 'Warning!',
                        text: 'No. HP Harus Diisi',
                        icon: 'warning',
                        confirmButtonText: 'OK'
                    }).then(() => {
                        $("#no_hp").focus();
                    });
                    return false;
                } else if (foto == "") {
                    Swal.fire({
                        title: 'Warning!',
                        text: 'Foto Harus Diisi',
                        icon: 'warning',
                        confirmButtonText: 'OK'
                    }).then(() => {
                        $("#foto").focus();
                    });
                    return false;
                }
            });
        });
    </script>
@endpush
