@extends('layouts.admin.tabler')
@section('content')
    @php
        // Field dikelompokkan per kegiatan. Nama field harus sama dengan kolom di tabel jam sekolah.
        $kelompok = [
            'Jam Masuk' => [
                ['name' => 'mulai_jam_masuk', 'label' => 'Mulai'],
                ['name' => 'jam_masuk', 'label' => 'Jam Masuk'],
                ['name' => 'batas_jam_masuk', 'label' => 'Batas Akhir'],
            ],
            'Jam Pulang' => [
                ['name' => 'jam_pulang', 'label' => 'Jam Pulang'],
                ['name' => 'batas_jam_pulang', 'label' => 'Batas Akhir'],
            ],
        ];
    @endphp

    <div class="page-header d-print-none">
        <div class="container-xl">
            <h2 class="page-title">Konfigurasi Jam Sekolah</h2>
        </div>
    </div>

    <div class="page-body">
        <div class="container-xl">
            @if (Session::get('success'))
                <div class="alert alert-success">{{ Session::get('success') }}</div>
            @endif
            @if (Session::get('warning'))
                <div class="alert alert-warning">{{ Session::get('warning') }}</div>
            @endif

            <form action="/konfigurasi/updatejamsekolah" method="POST">
                @csrf
                <div class="row">
                    <div class="col-lg-12">
                        <div class="row row-cards">
                            @foreach ($kelompok as $judul => $fields)
                                <div class="col-md-6">
                                    <div class="card h-100">
                                        <div class="card-header">
                                            <h3 class="card-title">{{ $judul }}</h3>
                                        </div>
                                        <div class="card-body">
                                            @foreach ($fields as $field)
                                                <div class="{{ $loop->last ? '' : 'mb-3' }}">
                                                    <label class="form-label" for="{{ $field['name'] }}">
                                                        {{ $field['label'] }}
                                                    </label>
                                                    <input type="time" id="{{ $field['name'] }}"
                                                        name="{{ $field['name'] }}"
                                                        class="form-control @error($field['name']) is-invalid @enderror"
                                                        value="{{ old($field['name'], $jamsekolah->{$field['name']} ?? '') }}">
                                                    @error($field['name'])
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <button type="submit" class="btn btn-primary w-100 mt-3">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-reload">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <path d="M19.933 13.041a8 8 0 1 1 -9.925 -8.788c3.899 -1 7.935 1.007 9.425 4.747" />
                                <path d="M20 4v5h-5" />
                            </svg>
                            Perbarui Data
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
