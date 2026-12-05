<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;

class KonfigurasiController extends Controller
{
    public function lokasisekolah()
    {
        $lok_kantor = DB::table('konfigurasi_lokasi')->where('id', 1)->first();
        return view('konfigurasi.lokasisekolah', compact('lok_kantor'));
    }

    public function updatelokasikantor(Request $request)
    {
        $lokasi_sekolah = $request->lokasi_sekolah;
        $radius = $request->radius;

        // Cek apakah data dengan id = 1 sudah ada
        $cek = DB::table('konfigurasi_lokasi')->where('id', 1)->first();

        if ($cek) {
            // Jika data sudah ada, update
            $update = DB::table('konfigurasi_lokasi')
                ->where('id', 1)
                ->update([
                    'lokasi_sekolah' => $lokasi_sekolah,
                    'radius' => $radius
                ]);

            if ($update) {
                return Redirect::back()->with(['success' => 'Data Berhasil Diupdate']);
            } else {
                return Redirect::back()->with(['warning' => 'Data Gagal Diupdate']);
            }
        } else {
            // Jika data belum ada, insert
            $insert = DB::table('konfigurasi_lokasi')->insert([
                'id' => 1, // pastikan jika kamu ingin set id 1 secara manual
                'lokasi_sekolah' => $lokasi_sekolah,
                'radius' => $radius
            ]);

            if ($insert) {
                return Redirect::back()->with(['success' => 'Data Berhasil Ditambahkan']);
            } else {
                return Redirect::back()->with(['warning' => 'Data Gagal Ditambahkan']);
            }
        }
    }

    public function jamsekolah()
    {
        $jamsekolah = DB::table('jamsekolah')->where('id', 1)->first();
        return view('konfigurasi.jamsekolah', compact('jamsekolah'));
    }

    public function updatejamsekolah(Request $request)
    {
        $jam_masuk = $request->jam_masuk;
        $jam_pulang = $request->jam_pulang;

        // Cek apakah data dengan id = 1 sudah ada
        $cek = DB::table('jamsekolah')->where('id', 1)->first();

        if ($cek) {
            // Jika data sudah ada, update
            $update = DB::table('jamsekolah')
                ->where('id', 1)
                ->update([
                    'jam_masuk' => $jam_masuk,
                    'jam_pulang' => $jam_pulang
                ]);

            if ($update) {
                return Redirect::back()->with(['success' => 'Data Berhasil Diupdate']);
            } else {
                return Redirect::back()->with(['warning' => 'Data Gagal Diupdate']);
            }
        } else {
            // Jika data belum ada, insert
            $insert = DB::table('jamsekolah')->insert([
                'id' => 1, // pastikan jika kamu ingin set id 1 secara manual
                'jam_masuk' => $jam_masuk,
                'jam_pulang' => $jam_pulang
            ]);

            if ($insert) {
                return Redirect::back()->with(['success' => 'Data Berhasil Ditambahkan']);
            } else {
                return Redirect::back()->with(['warning' => 'Data Gagal Ditambahkan']);
            }
        }
    }






    public function libur_sekolah(Request $request)
    {
        $cari_tanggal_libur = $request->cari_tanggal_libur;
        $cari_keterangan_libur = $request->cari_keterangan_libur;

        // Dianggap "sudah cari" kalau salah satu kolom pencarian diisi
        $sudahCari = filled($cari_tanggal_libur) || filled($cari_keterangan_libur);

        $libur = collect();
        $dataKosong = false;

        if ($sudahCari) {
            $query = DB::table('libur_sekolah');

            if (filled($cari_tanggal_libur)) {
                $query->whereDate('tanggal', $cari_tanggal_libur); // format 2026-12-05
            }

            if (filled($cari_keterangan_libur)) {
                $query->where('keterangan', 'like', '%' . $cari_keterangan_libur . '%');
            }

            $libur = $query->orderBy('tanggal', 'asc')
                ->paginate(10)
                ->appends($request->only(['cari_tanggal_libur', 'cari_keterangan_libur']));

            $dataKosong = $libur->isEmpty();
        }

        return view('konfigurasi.libur_sekolah', compact(
            'libur',
            'sudahCari',
            'dataKosong',
            'cari_tanggal_libur',
            'cari_keterangan_libur'
        ));
    }


    public function store_libur_sekolah(Request $request)
    {
        $request->validate([
            'tanggal_libur' => 'required|date',
            'keterangan_libur' => 'required|string|max:255',
        ]);

        $tanggal_libur = $request->tanggal_libur;
        $keterangan_libur = trim($request->keterangan_libur);

        // Cek: tanggal DAN keterangan yang sama persis sudah ada
        $sudahAda = DB::table('libur_sekolah')
            ->whereDate('tanggal', $tanggal_libur)
            ->where('keterangan', $keterangan_libur)
            ->exists();

        if ($sudahAda) {
            return Redirect::back()->with(['error' => 'Libur "' . $keterangan_libur . '" pada tanggal tersebut sudah terdaftar']);
        }

        $insert = DB::table('libur_sekolah')->insert([
            'tanggal' => $tanggal_libur,
            'keterangan' => $keterangan_libur,
        ]);

        if ($insert) {
            return Redirect::back()->with(['success' => 'Data Libur Berhasil Ditambahkan']);
        }

        return Redirect::back()->with(['error' => 'Data Libur Gagal Ditambahkan']);
    }




    public function hapus_libur_sekolah($id)
    {
        $hapus = DB::table('libur_sekolah')->where('id', $id)->delete();

        if ($hapus) {
            return redirect()->back()->with('success', 'Data libur berhasil dihapus');
        }

        return redirect()->back()->with('error', 'Data libur gagal dihapus');
    }
}
