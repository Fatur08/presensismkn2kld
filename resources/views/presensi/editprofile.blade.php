@extends('layouts.presensi')
@section('header')
    <!--- App Header -->
    <div class="appHeader bg-primary text-light">
        <div class="pageTitle">Edit Profil</div>
        <div class="right"></div>
    </div>
    <!--- * App Header -->
@endsection

@section('content')
    <style>
        /* Ruang kosong di bawah form agar tombol Update tidak tertutup menu navigasi bawah */
        .edit-profile-form {
            padding-bottom: 120px;
        }

        .locked-field {
            position: relative;
        }

        .locked-field .form-control {
            background-color: #e2e5ea !important;
            color: #7b8190 !important;
            border-style: dashed !important;
            cursor: not-allowed;
            padding-right: 40px;
        }

        .locked-field .locked-icon {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 20px;
            color: #7b8190;
            pointer-events: none;
        }

        .locked-note {
            display: block;
            margin-top: 4px;
            font-size: 12px;
            color: #9aa0ad;
        }
    </style>
    <div class="row" style="margin-top:4rem">
        <div class="col">
            @php
                $messagesuccess = Session::get('success');
                $messageerror = Session::get('error');
            @endphp
            @if (Session::get('success'))
                <div class="alert alert-success">
                    {{ $messagesuccess }}
                </div>
            @endif
            @if (Session::get('error'))
                <div class="alert alert-error">
                    {{ $messageerror }}
                </div>
            @endif
        </div>
    </div>
    <form action="/presensi/{{ $murid->nisn }}/updateprofile" method="POST" enctype="multipart/form-data"
        class="edit-profile-form">
        @csrf
        <div class="col">
            <div class="form-group boxed">
                <h4>Nama Lengkap</h4>
                <div class="input-wrapper locked-field">
                    <input type="text" class="form-control" value="{{ $murid->nama_lengkap }}" disabled>
                    <ion-icon name="lock-closed-outline" class="locked-icon"></ion-icon>
                </div>
                <small class="locked-note">Tidak dapat diubah</small>
            </div>
            {{-- Data di bawah hanya ditampilkan (tidak bisa diubah murid) dan tidak dikirim ke server --}}
            <div class="form-group boxed">
                <h4>NISN</h4>
                <div class="input-wrapper locked-field">
                    <input type="text" class="form-control" value="{{ $murid->nisn }}" disabled>
                    <ion-icon name="lock-closed-outline" class="locked-icon"></ion-icon>
                </div>
                <small class="locked-note">Tidak dapat diubah</small>
            </div>
            <div class="form-group boxed">
                <h4>Jurusan</h4>
                <div class="input-wrapper locked-field">
                    <input type="text" class="form-control"
                        value="{{ optional($jurusan->firstWhere('kode_jurusan', $murid->kode_jurusan))->nama_jurusan ?? '-' }}"
                        disabled>
                    <ion-icon name="lock-closed-outline" class="locked-icon"></ion-icon>
                </div>
                <small class="locked-note">Tidak dapat diubah</small>
            </div>
            <div class="form-group boxed">
                <h4>Kelas</h4>
                <div class="input-wrapper locked-field">
                    <input type="text" class="form-control" value="{{ $murid->kelas }}" disabled>
                    <ion-icon name="lock-closed-outline" class="locked-icon"></ion-icon>
                </div>
                <small class="locked-note">Tidak dapat diubah</small>
            </div>
            <div class="form-group boxed">
                <h4>Nomor HP Orang Tua</h4>
                <div class="input-wrapper">
                    <input type="text" value="{{ $murid->no_hp }}" id="no_hp" name="no_hp" class="form-control"
                        placeholder="Masukkan Nomor HP Baru" inputmode="numeric" pattern="[0-9]+" minlength="10"
                        maxlength="15" oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                </div>
            </div>
            <div class="form-group boxed">
                <h4>Password</h4>
                <div class="input-wrapper">
                    <input type="password" class="form-control" name="password" placeholder="Masukkan Password Baru"
                        autocomplete="off">
                </div>
            </div>
            <div class="form-group boxed" id="fileUpload1">
                <h4>Foto 3x4</h4>
                <input type="file" name="foto" id="fileuploadInput" accept=".png, .jpg, .jpeg">
                <label for="fileuploadInput">
                </label>
            </div>
            <div class="form-group boxed">
                <div class="input-wrapper">
                    <button type="submit" class="btn btn-primary btn-block">
                        <ion-icon name="refresh-outline"></ion-icon>
                        Update
                    </button>
                </div>
            </div>
        </div>
    </form>
@endsection
