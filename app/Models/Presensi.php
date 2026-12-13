<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Presensi extends Model
{
    use HasFactory;

    protected $table = 'presensi'; // Menyesuaikan dengan nama tabel di database

    protected $primaryKey = 'id'; // Menentukan primary key tabel

    protected $fillable = [
        'nisn',
        'tgl_presensi',
        'jam_in',
        'jam_out',
        'lokasi_in',
        'lokasi_out',
        'status'
    ];

    protected $casts = [
        'tgl_presensi' => 'date', // Mengonversi ke format tanggal
        'jam_in' => 'datetime', // Mengonversi ke format datetime
        'jam_out' => 'datetime', // Mengonversi ke format datetime
    ];

    public $timestamps = false; // Menonaktifkan created_at dan updated_at

    // Ambil konfigurasi jam sekolah
    public static function jamSekolah()
    {
        return DB::table('jamsekolah')->where('id', 1)->first();
    }

    // Status saat absen masuk: 07:30 = hadir, 07:31 = terlambat
    public static function hitungStatus($jam, $jamMasuk): string
    {
        return substr($jam, 0, 5) <= substr($jamMasuk, 0, 5) ? 'hadir' : 'terlambat';
    }

    // Apakah absen pulang hari ini sudah ditutup
    public static function sudahTutup(): bool
    {
        return date('H:i') > substr(self::jamSekolah()->batas_jam_pulang, 0, 5);
    }

    // Kondisi SQL bolos: tidak absen pulang, dan harinya sudah lewat / absen pulang sudah ditutup
    public static function sqlBolos(): string
    {
        return '(jam_in IS NOT NULL AND jam_out IS NULL AND (tgl_presensi < ? OR ? = 1))';
    }

    public static function bindBolos(): array
    {
        return [date('Y-m-d'), self::sudahTutup() ? 1 : 0];
    }
}