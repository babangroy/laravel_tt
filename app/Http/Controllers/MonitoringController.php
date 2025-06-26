<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class MonitoringController extends Controller
{
    public function index()
    {
        $hasil = DB::select('
            SELECT
                c.DESKRIPSI AS NAMA,
                a.RUANGAN,
                b.DESKRIPSI AS KELAS,
                (
                    SELECT COUNT(*)
                    FROM `pendaftaran`.kunjungan k
                    WHERE k.RUANGAN = a.RUANGAN AND k.STATUS = 1
                ) AS JUMLAH_PASIEN,
                (
                    SELECT COUNT(rkt.TEMPAT_TIDUR)
                    FROM `master`.ruang_kamar rk 
                    LEFT JOIN `master`.ruang_kamar_tidur rkt ON rk.ID = rkt.RUANG_KAMAR
                    WHERE rk.RUANGAN = c.ID AND rk.STATUS <> 0 AND rkt.STATUS <> 0
                ) AS JUMLAH_KAMAR,
                (
                    COALESCE((
                        SELECT COUNT(rkt.TEMPAT_TIDUR)
                        FROM `master`.ruang_kamar rk 
                        LEFT JOIN `master`.ruang_kamar_tidur rkt ON rk.ID = rkt.RUANG_KAMAR
                        WHERE rk.RUANGAN = c.ID AND rk.STATUS <> 0 AND rkt.STATUS <> 0
                    ), 0)
                    -
                    COALESCE((
                        SELECT COUNT(*)
                        FROM `pendaftaran`.kunjungan k
                        WHERE k.RUANGAN = a.RUANGAN AND k.STATUS = 1
                    ), 0)
                ) AS KETERSEDIAAN
            FROM
                `master`.ruangan_kelas a
                LEFT JOIN `master`.referensi b ON a.KELAS = b.ID AND b.JENIS = "19"
                LEFT JOIN `master`.ruangan c ON a.RUANGAN = c.ID
            WHERE
                a.STATUS = "1"
            ORDER BY b.DESKRIPSI, c.DESKRIPSI
        ');

        return Inertia::render('MonitoringTempatTidur', [
        'data' => $hasil
        ]);

    }
}
