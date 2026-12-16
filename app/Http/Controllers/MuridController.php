<?php

namespace App\Http\Controllers;

use App\Models\Murid;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;

class MuridController extends Controller
{
    public function index(Request $request)
    {
        $query = Murid::query();
        $query->select('murid.*', 'nama_jurusan');
        $query->join('jurusan', 'murid.kode_jurusan', '=', 'jurusan.kode_jurusan');
        $query->orderBy('nama_lengkap');
        if (!empty($request->nama_murid)) {
            $query->where('nama_lengkap', 'like', '%' . $request->nama_murid . '%');
        }
        if (!empty($request->pilih_kode_jurusan)) {
            $query->where('murid.kode_jurusan', $request->pilih_kode_jurusan);
        }
        if (!empty($request->pilih_kelas)) {
            $query->where('murid.kelas', $request->pilih_kelas);
        }
        $murid = $query->paginate(300);
        $jurusan = DB::table('jurusan')->get();
        $dataKosong = $murid->isEmpty();
        $sudahCari = !empty($request->nama_murid) ||
            !empty($request->pilih_kode_jurusan) ||
            !empty($request->pilih_kelas);

        return view('murid.index', compact('murid', 'jurusan', 'dataKosong', 'sudahCari'));
    }

    public function store(Request $request)
    {
        $nisn = $request->nisn;
        $nama_lengkap = $request->nama_lengkap;
        $jenis_kelamin = $request->jenis_kelamin;
        $kelas = $request->kelas;
        $no_hp = $request->no_hp;
        $kode_jurusan = $request->kode_jurusan;

        if ($request->hasFile('foto')) {
            $foto = $nisn . "." . $request
                ->file('foto')
                ->getClientOriginalExtension();
        } else {
            $foto = null;
        }

        try {
            $password = Hash::make('12345');
            $data = [
                'nisn' => $nisn,
                'nama_lengkap' => $nama_lengkap,
                'jenis_kelamin' => $jenis_kelamin,
                'kelas' => $kelas,
                'no_hp' => $no_hp,
                'foto' => $foto,
                'kode_jurusan' => $kode_jurusan,
                'password' => $password
            ];
            $simpan = DB::table('murid')->insert($data);
            if ($simpan) {
                if ($request->hasFile('foto')) {
                    $foto = $nisn . "." . $request
                        ->file('foto')
                        ->getClientOriginalExtension();
                    $storagePath = 'public/uploads/murid/';
                    $request->file('foto')->storeAs($storagePath, $foto);
                    $publicPath = public_path('storage/uploads/murid/');
                    if (!is_dir($publicPath)) {
                        mkdir($publicPath, 0777, true);
                    }
                    $sourceFile = storage_path('app/' . $storagePath . $foto);
                    $destinationFile = public_path('storage/uploads/murid/' . $foto);
                    copy($sourceFile, $destinationFile);
                }
                return Redirect::back()->with(['success' => 'Data Berhasil Disimpan']);
            }
        } catch (\Exception $e) {
            //dd($e);
            return Redirect::back()->with(['error' => 'Data Gagal Disimpan']);
        }
    }

    public function edit(Request $request)
    {
        $nisn = $request->nisn;
        $jurusan = DB::table('jurusan')->get();
        $murid = DB::table('murid')->where('nisn', $nisn)->first();
        return view('murid.edit', compact('jurusan', 'murid'));
    }

    public function update(Request $request)
    {
        $nisn_lama = $request->nisn_lama; // dari hidden input
        $nisn_baru = $request->nisn_baru; // dari form editable

        $edit_nama_lengkap = $request->edit_nama_lengkap;
        $edit_kelas = $request->edit_kelas;
        $edit_no_hp = $request->edit_no_hp;
        $edit_kode_jurusan = $request->edit_kode_jurusan;
        //$password = Hash::make('12345');
        $old_foto = $request->old_foto;

        // Cek jika nisn baru sudah ada tapi bukan milik data yang sedang diedit
        $cek = DB::table('murid')
            ->where('nisn', $nisn_baru)
            ->where('nisn', '<>', $nisn_lama)
            ->exists();

        if ($cek) {
            return Redirect::back()->with(['error' => 'NISN sudah digunakan oleh murid lain']);
        }

        if ($request->hasFile('edit_foto')) {
            $edit_foto = $nisn_baru . "." . $request->file('edit_foto')->getClientOriginalExtension();
        } else {
            // Tidak upload → rename foto lama jika NISN berubah
            if ($nisn_lama != $nisn_baru && $old_foto) {
                $ext = pathinfo($old_foto, PATHINFO_EXTENSION);
                $edit_foto = $nisn_baru . '.' . $ext;
            } else {
                $edit_foto = $old_foto;
            }
        }

        DB::beginTransaction();
        try {
            $data = [
                'nisn' => $nisn_baru,
                'nama_lengkap' => $edit_nama_lengkap,
                'kelas' => $edit_kelas,
                'no_hp' => $edit_no_hp,
                'foto' => $edit_foto,
                'kode_jurusan' => $edit_kode_jurusan,
                //'password' => $password
            ];

            $update = DB::table('murid')->where('nisn', $nisn_lama)->update($data);

            DB::table('pengajuan_izin')
                ->where('nisn', $nisn_lama)
                ->update(['nisn' => $nisn_baru]);

            DB::table('presensi')
                ->where('nisn', $nisn_lama)
                ->update(['nisn' => $nisn_baru]);

            DB::table('riwayat_pelanggaran')
                ->where('nisn', $nisn_lama)
                ->update(['nisn' => $nisn_baru]);


            if ($update) {
                if ($request->hasFile('edit_foto')) {
                    // === JIKA UPLOAD FOTO BARU ===
                    $edit_foto = $nisn_baru . "." . $request->file('edit_foto')->getClientOriginalExtension();
                    $folderpath = "public/uploads/murid/";
                    $folderpathold = $folderpath . $old_foto;
                    // Hapus foto lama
                    if ($old_foto && Storage::exists($folderpathold)) {
                        Storage::delete($folderpathold);
                    }
                    // Simpan foto baru
                    $request->file('edit_foto')->storeAs($folderpath, $edit_foto);
                    // Copy ke public/storage
                    $publicPath = public_path('storage/uploads/murid/');
                    if (!is_dir($publicPath)) {
                        mkdir($publicPath, 0777, true);
                    }
                    $sourceFile = storage_path('app/' . $folderpath . $edit_foto);
                    $destinationFile = $publicPath . $edit_foto;
                    copy($sourceFile, $destinationFile);

                } else if ($nisn_lama != $nisn_baru && $old_foto) {
                    // === JIKA TIDAK UPLOAD FOTO, TAPI NISN BERUBAH ===
                    $ext = pathinfo($old_foto, PATHINFO_EXTENSION);
                    $edit_foto = $nisn_baru . "." . $ext;
                    $folderpath = "public/uploads/murid/";
                    $folderpathold = $folderpath . $old_foto;
                    $folderpathnew = $folderpath . $edit_foto;
                    // Rename file lama
                    if (Storage::exists($folderpathold)) {
                        Storage::move($folderpathold, $folderpathnew);
                    }
                    // Copy ulang ke public/storage
                    $publicPath = public_path('storage/uploads/murid/');
                    if (!is_dir($publicPath)) {
                        mkdir($publicPath, 0777, true);
                    }
                    $sourceFile = storage_path('app/' . $folderpathnew);
                    $destinationFile = $publicPath . $edit_foto;
                    copy($sourceFile, $destinationFile);
                }
                DB::commit();
                return Redirect::back()->with(['success' => 'Data Berhasil Diupdate']);
            } else {
                DB::rollBack();
                return Redirect::back()->with(['error' => 'Data Gagal Diupdate (data tidak ditemukan)']);
            }
        } catch (\Exception $e) {
            //dd($e);
        }
    }

    public function delete($nisn)
    {
        $delete = DB::table('murid')->where('nisn', $nisn)->delete();
        if ($delete) {
            return Redirect::back()->with(['success' => 'Data Berhasil Dihapus']);
        } else {
            return Redirect::back()->with(['warning' => 'Data Berhasil Dihapus']);
        }
    }


    public function resetpassword($nisn)
    {
        $reset = DB::table('murid')
            ->where('nisn', $nisn)
            ->update(['password' => \Illuminate\Support\Facades\Hash::make('12345')]);

        if ($reset) {
            return Redirect::back()->with(['success' => 'Password murid berhasil direset ke 12345']);
        }

        return Redirect::back()->with(['error' => 'Password gagal direset (data tidak ditemukan)']);
    }


    public function getMuridByKelasJurusan(Request $request)
    {
        $kelas = $request->kelas;
        $kode_jurusan = $request->kode_jurusan;

        $murid = DB::table('murid')
            ->where('kelas', $kelas)
            ->where('kode_jurusan', $kode_jurusan)
            ->orderBy('nama_lengkap')
            ->get(['nisn', 'nama_lengkap']);

        return response()->json($murid);
    }
}
