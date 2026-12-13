<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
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
        $mulai_jam_masuk = $request->mulai_jam_masuk;
        $jam_masuk = $request->jam_masuk;
        $batas_jam_masuk = $request->batas_jam_masuk;
        $jam_pulang = $request->jam_pulang;
        $batas_jam_pulang = $request->batas_jam_pulang;

        // Cek apakah data dengan id = 1 sudah ada
        $cek = DB::table('jamsekolah')->where('id', 1)->first();

        if ($cek) {
            // Jika data sudah ada, update
            $update = DB::table('jamsekolah')
                ->where('id', 1)
                ->update([
                    'mulai_jam_masuk' => $mulai_jam_masuk,
                    'jam_masuk' => $jam_masuk,
                    'batas_jam_masuk' => $batas_jam_masuk,
                    'jam_pulang' => $jam_pulang,
                    'batas_jam_pulang' => $batas_jam_pulang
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
                'mulai_jam_masuk' => $mulai_jam_masuk,
                'jam_masuk' => $jam_masuk,
                'batas_jam_masuk' => $batas_jam_masuk,
                'jam_pulang' => $jam_pulang,
                'batas_jam_pulang' => $batas_jam_pulang
            ]);

            if ($insert) {
                return Redirect::back()->with(['success' => 'Data Jam Sekolah Berhasil Ditambahkan']);
            } else {
                return Redirect::back()->with(['warning' => 'Data Jam Sekolah Gagal Ditambahkan']);
            }
        }
    }






    public function libur_sekolah(Request $request)
    {
        $cari_tanggal_libur = $request->cari_tanggal_libur;
        $cari_keterangan_libur = $request->cari_keterangan_libur;

        $sudahCari = filled($cari_tanggal_libur) || filled($cari_keterangan_libur);

        $query = DB::table('libur_sekolah');

        if ($sudahCari) {
            if (filled($cari_tanggal_libur)) {
                $query->whereDate('tanggal', $cari_tanggal_libur);
            }
            if (filled($cari_keterangan_libur)) {
                $query->where('keterangan', 'like', '%' . $cari_keterangan_libur . '%');
            }
            $judul = 'Hasil Pencarian';
        } else {
            // Default: hanya bulan yang sedang berjalan
            $query->whereYear('tanggal', now()->year)
                ->whereMonth('tanggal', now()->month);
            $judul = 'Libur Bulan ' . now()->locale('id')->translatedFormat('F Y');
        }

        $libur = $query->orderBy('tanggal', 'asc')
            ->orderBy('id', 'asc')
            ->paginate(1000)
            ->appends($request->only(['cari_tanggal_libur', 'cari_keterangan_libur']));


        /** @var \Illuminate\Pagination\LengthAwarePaginator $libur */
        $libur->getCollection()->transform(function ($item) {
            $item->tanggal_tampil = Carbon::parse($item->tanggal)->locale('id')->translatedFormat('d F Y');
            return $item;
        });

        $dataKosong = $libur->isEmpty();

        return view('konfigurasi.libur_sekolah', compact(
            'libur',
            'judul',
            'dataKosong',
            'sudahCari',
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
