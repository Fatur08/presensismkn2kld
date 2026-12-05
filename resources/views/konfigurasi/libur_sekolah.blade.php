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
                    <a href="#" class="btn btn-primary" id="btnTambahLibur">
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

    {{-- Modal Input Murid --}}
    <div class="modal modal-blur fade" id="modal-inputlibur" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Data Libur</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="/murid/store" method="POST" id="FormTambahLibur" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-12">
                                <div class="input-icon mb-3">
                                    <span class="input-icon-addon">
                                        <!-- Download SVG icon from http://tabler-icons.io/i/user -->
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round"
                                            class="icon icon-tabler icons-tabler-outline icon-tabler-calendar-event">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path
                                                d="M4 5m0 2a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2z" />
                                            <path d="M16 3l0 4" />
                                            <path d="M8 3l0 4" />
                                            <path d="M4 11l16 0" />
                                            <path d="M8 15h2v2h-2z" />
                                        </svg>
                                    </span>
                                    <input type="text" value="" id="tanggal_libur" name="tanggal_libur" class="form-control"
                                        placeholder="Masukkan Tanggal" autocomplete="off">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12">
                                <div class="input-icon mb-3">
                                    <span class="input-icon-addon">
                                        <!-- Download SVG icon from http://tabler-icons.io/i/user -->
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round"
                                            class="icon icon-tabler icons-tabler-outline icon-tabler-user">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0" />
                                            <path d="M6 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" />
                                        </svg>
                                    </span>
                                    <input type="text" value="" id="keterangan_libur" class="form-control"
                                        name="keterangan_libur" placeholder="Masukkan Keterangan Libur">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12">
                                <div class="form-group">
                                    <button class="btn btn-primary w-100">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round"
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
@endsection
@push('myscript')
    <script>
        $(function () {
            $("#tanggal_libur").datepicker({
                autoclose: true,
                todayHighlight: true,
                format: 'yyyy-mm-dd'
            });


            $("#btnTambahLibur").click(function () {
                $("#modal-inputlibur").modal("show");
            });

            $(".edit").click(function () {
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
                    success: function (respond) {
                        $("#loadeditform").html(respond);
                    }
                });
                $("#modal-editmurid").modal("show");
            });

            $(".delete-confirm").click(function (e) {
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

            $("#FormTambahLibur").submit(function () {
                var tanggal_libur = $("#tanggal_libur").val();
                var keterangan_libur = $("#keterangan_libur").val();

                if (keterangan_libur == "") {
                    Swal.fire({
                        title: 'Warning!',
                        text: 'Keterangan Libur Harus Diisi!',
                        icon: 'warning',
                        confirmButtonText: 'OK'
                    }).then(() => {
                        $("#keterangan_libur").focus();
                    });
                    return false;
                } else if (tanggal_libur == "") {
                    Swal.fire({
                        title: 'Warning!',
                        text: 'Tanggal Libur Harus Diisi!',
                        icon: 'warning',
                        confirmButtonText: 'OK'
                    }).then(() => {
                        $("#tanggal_libur").focus();
                    });
                    return false;
                }
            });



            flatpickr("#tanggal_libur", {
                dateFormat: "d F Y", // format tampilan: 15 September 2025
                altInput: true,
                altFormat: "d F Y",
                locale: "id" // biar bulan pakai bahasa Indonesia
            });
        });
    </script>
@endpush