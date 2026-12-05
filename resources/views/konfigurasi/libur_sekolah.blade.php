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
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-plus">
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
                                    <form action="/konfigurasi/libur_sekolah" method="GET">
                                        <div class="row">
                                            <div class="col-4">
                                                <div class="input-icon mb-3">
                                                    <span class="input-icon-addon">
                                                        <!-- Download SVG icon from http://tabler-icons.io/i/user -->
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                            height="24" viewBox="0 0 24 24" fill="none"
                                                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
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
                                                    {{-- Input tampilan (05 Desember 2026), tidak ikut dikirim ke server
                                                    --}}
                                                    <input type="text" value="" id="cari_tanggal_libur_tampil"
                                                        class="form-control" placeholder="Cari Tanggal" autocomplete="off"
                                                        readonly style="background-color: #fff;">
                                                    {{-- Input tersembunyi yang dikirim ke server (format 2026-12-05) --}}
                                                    <input type="hidden" id="cari_tanggal_libur" name="cari_tanggal_libur"
                                                        value="">
                                                </div>
                                            </div>
                                            <div class="col-4">
                                                <div class="input-icon mb-3">
                                                    <span class="input-icon-addon">
                                                        <!-- Download SVG icon from http://tabler-icons.io/i/user -->
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                            height="24" viewBox="0 0 24 24" fill="none"
                                                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                            stroke-linejoin="round"
                                                            class="icon icon-tabler icons-tabler-outline icon-tabler-file-info">
                                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                            <path d="M14 3v4a1 1 0 0 0 1 1h4" />
                                                            <path
                                                                d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2" />
                                                            <path d="M11 14h1v4h1" />
                                                            <path d="M12 11h.01" />
                                                        </svg>
                                                    </span>
                                                    <input type="text" value="" id="cari_keterangan_libur"
                                                        class="form-control" name="cari_keterangan_libur"
                                                        placeholder="Cari Keterangan Libur">
                                                </div>
                                            </div>
                                            <div class="col-4">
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
                                                        Cari Libur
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
                                                    <th style='text-align: center;'>Tanggal Libur</th>
                                                    <th style='text-align: center;'>Keterangan Libur</th>
                                                    <th style='text-align: center;'>Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($libur as $item)
                                                    <tr>
                                                        <td class="text-center">{{ $libur->firstItem() + $loop->index }}
                                                        </td>
                                                        <td class="text-center">
                                                            {{ \Carbon\Carbon::parse($item->tanggal)->locale('id')->translatedFormat('d F Y') }}
                                                        </td>
                                                        <td>{{ $item->keterangan }}</td>
                                                        <td class="text-center">
                                                            <form
                                                                action="/konfigurasi/hapus_libur_sekolah/{{ $item->id }}"
                                                                method="POST" class="d-inline">
                                                                @csrf
                                                                @method('DELETE')
                                                                <a href="#"
                                                                    class="delete-confirm btn btn-sm btn-danger">Hapus</a>
                                                            </form>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal Input Libur --}}
    <div class="modal modal-blur fade" id="modal-inputlibur" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Data Libur</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="/konfigurasi/store_libur_sekolah" method="POST" id="FormTambahLibur"
                        enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-12">
                                <div class="input-icon mb-3">
                                    <span class="input-icon-addon">
                                        <!-- Download SVG icon from http://tabler-icons.io/i/user -->
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round"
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
                                    {{-- Input tampilan (05 Desember 2026), tidak ikut dikirim ke server --}}
                                    <input type="text" value="" id="tanggal_libur_tampil" class="form-control"
                                        placeholder="Masukkan Tanggal" autocomplete="off" readonly
                                        style="background-color: #fff;">
                                    {{-- Input tersembunyi yang dikirim ke server (format 2026-12-05) --}}
                                    <input type="hidden" id="tanggal_libur" name="tanggal_libur" value="">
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
                                            class="icon icon-tabler icons-tabler-outline icon-tabler-file-info">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path d="M14 3v4a1 1 0 0 0 1 1h4" />
                                            <path
                                                d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2" />
                                            <path d="M11 14h1v4h1" />
                                            <path d="M12 11h.01" />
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
@endsection
@push('myscript')
    <script>
        $(function() {
            // Bahasa Indonesia untuk datepicker (nama bulan dan hari)
            $.fn.datepicker.dates['id'] = {
                days: ["Minggu", "Senin", "Selasa", "Rabu", "Kamis", "Jumat", "Sabtu"],
                daysShort: ["Min", "Sen", "Sel", "Rab", "Kam", "Jum", "Sab"],
                daysMin: ["Mg", "Sn", "Sl", "Rb", "Km", "Jm", "Sb"],
                months: ["Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September",
                    "Oktober", "November", "Desember"
                ],
                monthsShort: ["Jan", "Feb", "Mar", "Apr", "Mei", "Jun", "Jul", "Agu", "Sep", "Okt", "Nov",
                    "Des"
                ],
                today: "Hari ini",
                clear: "Hapus",
                weekStart: 1
            };

            // Ubah objek Date menjadi 'yyyy-mm-dd' untuk dikirim ke server
            function formatYmd(d) {
                var m = ('0' + (d.getMonth() + 1)).slice(-2);
                var day = ('0' + d.getDate()).slice(-2);
                return d.getFullYear() + '-' + m + '-' + day;
            }

            // Tampilan: 05 Desember 2026, nilai yang dikirim: 2026-12-05
            $("#cari_tanggal_libur_tampil").datepicker({
                autoclose: true,
                todayHighlight: true,
                format: 'dd MM yyyy',
                language: 'id'
            }).on('changeDate', function(e) {
                $("#cari_tanggal_libur").val(e.date ? formatYmd(e.date) : '');
            });

            $("#tanggal_libur_tampil").datepicker({
                autoclose: true,
                todayHighlight: true,
                format: 'dd MM yyyy',
                language: 'id'
            }).on('changeDate', function(e) {
                $("#tanggal_libur").val(e.date ? formatYmd(e.date) : '');
            });


            $("#btnTambahLibur").click(function() {
                $("#modal-inputlibur").modal("show");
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
                e.preventDefault();
                var form = $(this).closest('form');
                Swal.fire({
                    title: "Apakah Anda Yakin Data Libur ini Ingin Di Hapus?",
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
                    }
                });
            });

            $("#FormTambahLibur").submit(function() {
                var tanggal_libur = $("#tanggal_libur").val();
                var keterangan_libur = $("#keterangan_libur").val();

                if (tanggal_libur == "") {
                    Swal.fire({
                        title: 'Warning!',
                        text: 'Tanggal Libur Harus Diisi!',
                        icon: 'warning',
                        confirmButtonText: 'OK'
                    }).then(() => {
                        $("#tanggal_libur_tampil").focus();
                    });
                    return false;
                } else if (keterangan_libur == "") {
                    Swal.fire({
                        title: 'Warning!',
                        text: 'Keterangan Libur Harus Diisi!',
                        icon: 'warning',
                        confirmButtonText: 'OK'
                    }).then(() => {
                        $("#keterangan_libur").focus();
                    });
                    return false;
                }
            });
        });
    </script>
@endpush
