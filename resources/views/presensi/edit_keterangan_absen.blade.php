@extends('layouts.admin.presensi.layout_edit_keterangan_absen')
@section('content')
    <form action="/update_keterangan_absen" method="POST" id="FormEditKeteranganAbsen" enctype="multipart/form-data">
        @csrf
        <input type     = "hidden" name     = "presensi_id" value    = "{{ $presensi->id ?? '' }}">

        <input type     = "hidden" name     = "nisn" value    = "{{ $presensi->nisn ?? $nisn }}">

        <input type     = "hidden" name     = "tanggal" value    = "{{ $presensi->tgl_presensi ?? $tanggal }}">


        <div class="row">
            <div class="col-12">
                <div class="form-group">
                    <h4>Status Izin / Sakit</h4>
                    <select name="status_absen" id="status_absen" class="form-select">
                        <option value="">Pilih Status Izin / Sakit</option>
                        <option value="i">Izin</option>
                        <option value="s">Sakit</option>
                    </select>
                </div>
            </div>
        </div>
        <div class="row mt-3">
            <div class="col-12">
                <h4>Keterangan</h4>
                <div class="input-icon">
                    <span class="input-icon-addon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class="icon icon-tabler icon-tabler-note">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <path d="M13 20h-7a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2h8l6 6v8a2 2 0 0 1 -2 2h-3" />
                            <path d="M13 4v6h6" />
                        </svg>
                    </span>
                    <textarea id="keterangan_absen" name="keterangan_absen" class="form-control" rows="1"
                        placeholder="Tuliskan keterangan di sini..."></textarea>
                </div>
            </div>
        </div>
        <div class="row mt-3">
            <div class="col-12">
                <div class="form-group">
                    <h4>Bukti Izin / Sakit (Foto)</h4>
                    <input type="file" name="bukti_izin" id="bukti_izin" class="form-control">
                </div>
            </div>
        </div>
        <div class="row mt-3">
            <div class="col-12">
                <div class="form-group">
                    <button class="btn btn-primary w-100" type="submit">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-send">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <path d="M10 14l11 -11" />
                            <path d="M21 3l-6.5 18a.55 .55 0 0 1 -1 0l-3.5 -7l-7 -3.5a.55 .55 0 0 1 0 -1l18 -6.5" />
                        </svg>
                        Simpan
                    </button>
                </div>
            </div>
        </div>
    </form>
@endsection
@push('myscript')
    <script>
        $(function() {
            $(".flatpickr").datepicker({
                format: "yyyy-mm-dd",
                autoclose: true,
                todayHighlight: true
            })

            $("#FormEditKeteranganAbsen").submit(function() {
                var status_absen = $("#status_absen").val();
                var keterangan_absen = $("#keterangan_absen").val();
                var bukti_izin = $("#bukti_izin").val();
                if (status_absen == "") {
                    Swal.fire({
                        title: 'Warning!',
                        text: 'Status Absen Harus Diisi',
                        icon: 'warning',
                        confirmButtonText: 'OK'
                    }).then(() => {
                        $("#status_absen").focus();
                    });
                    return false;
                } else if (keterangan_absen == "") {
                    Swal.fire({
                        title: 'Warning!',
                        text: 'Keterangan Harus Diisi',
                        icon: 'warning',
                        confirmButtonText: 'OK'
                    }).then(() => {
                        $("#keterangan_absen").focus();
                    });
                    return false;
                } else if (bukti_izin == "") {
                    Swal.fire({
                        title: 'Warning!',
                        text: 'Bukti Harus Diisi',
                        icon: 'warning',
                        confirmButtonText: 'OK'
                    }).then(() => {
                        $("#bukti_izin").focus();
                    });
                    return false;
                }
            });
        });
    </script>
@endpush
