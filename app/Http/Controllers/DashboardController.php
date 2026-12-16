<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Presensi;
use Carbon\Carbon;
\Carbon\Carbon::setLocale('id');

class DashboardController extends Controller
{
    public function index()
    {
        $hariini = date("Y-m-d");
        $bulanini = date("m") * 1;
        $tahunini = date("Y");

        $nisn = str_pad((string) Auth::guard('murid')->user()->nisn, 10, '0', STR_PAD_LEFT);

        $murid = DB::table('murid')
            ->join('jurusan', 'murid.kode_jurusan', '=', 'jurusan.kode_jurusan')
            ->select('murid.*', 'jurusan.nama_jurusan')
            ->where('murid.nisn', $nisn)
            ->first();

        $presensihariini = DB::table('presensi')
            ->where('nisn', $nisn)
            ->where('tgl_presensi', $hariini)
            ->first();

        $bolos = Presensi::sqlBolos();
        $bind = Presensi::bindBolos();

        $rekappresensi = DB::table('presensi')
            ->selectRaw("
            COALESCE(SUM(IF(status = 'hadir' AND NOT $bolos, 1, 0)), 0) as jmlhadir,
            COALESCE(SUM(IF(status = 'terlambat' AND NOT $bolos, 1, 0)), 0) as jmlterlambat
        ", array_merge($bind, $bind))
            ->where('nisn', $nisn)
            ->whereMonth('tgl_presensi', $bulanini)
            ->whereYear('tgl_presensi', $tahunini)
            ->first();

        $namabulan = ["", "Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember"];

        $rekapizin = DB::table('pengajuan_izin')
            ->selectRaw('COALESCE(SUM(IF(status="i",1,0)),0) as jmlizin, COALESCE(SUM(IF(status="s",1,0)),0) as jmlsakit')
            ->where('nisn', $nisn)
            ->whereMonth('tgl_izin', $bulanini)
            ->whereYear('tgl_izin', $tahunini)
            ->where('status_approved', 1)
            ->first();

        return view('dashboard.dashboard', compact(
            'presensihariini',
            'namabulan',
            'bulanini',
            'tahunini',
            'rekappresensi',
            'rekapizin',
            'murid'
        ));
    }

    public function dashboardadmin()
    {
        $hariini = date("Y-m-d");
        $bolos = Presensi::sqlBolos();
        $bind = Presensi::bindBolos();

        $rekappresensi = DB::table('presensi')
            ->selectRaw("
            COALESCE(SUM(IF(status = 'hadir' AND NOT $bolos, 1, 0)), 0) as jmlhadir,
            COALESCE(SUM(IF(status = 'terlambat' AND NOT $bolos, 1, 0)), 0) as jmlterlambat,
            COALESCE(SUM(IF($bolos, 1, 0)), 0) as jmlbolos
        ", array_merge($bind, $bind, $bind))
            ->where('tgl_presensi', $hariini)
            ->first();

        $rekapizin = DB::table('pengajuan_izin')
            ->selectRaw('COALESCE(SUM(IF(status="i",1,0)),0) as jmlizin, COALESCE(SUM(IF(status="s",1,0)),0) as jmlsakit')
            ->where('tgl_izin', $hariini)
            ->where('status_approved', 1)
            ->first();

        return view('dashboard.dashboardadmin', compact('rekappresensi', 'rekapizin'));
    }
}
