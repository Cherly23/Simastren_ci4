<?php

namespace App\Controllers;

use App\Models\JadwalModel;
use App\Models\KelasModel;
use App\Models\KitabModel;
use App\Models\PengurusModel;
use App\Models\SantriModel;
use App\Models\UstadzModel;
use App\Models\LogLoginModel;

class Dashboard extends BaseController
{
    public function index(): string
    {
        $db = \Config\Database::connect();

        $hariMap = [
            'Sunday' => 'Minggu', 'Monday' => 'Senin', 'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu', 'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu',
        ];
        $hariIni = $hariMap[date('l')] ?? date('l');

        $jadwal = $db->table('jadwal j')
            ->select('j.*, u.nama_ustadz, k.nama_kitab, kl.nama_kelas')
            ->join('ustadz u', 'j.id_ustadz = u.id_ustadz')
            ->join('kitab k', 'j.id_kitab = k.id_kitab')
            ->join('kelas kl', 'j.id_kelas = kl.id_kelas')
            ->where('j.hari', $hariIni)
            ->orderBy('j.jam_mulai', 'ASC')
            ->get()->getResultArray();

        $logLogin = $db->table('log_login')->orderBy('waktu_login', 'DESC')->limit(8)->get()->getResultArray();

        $kelasDist = $db->table('kelas k')
            ->select('k.nama_kelas, COUNT(s.id_santri) as jml')
            ->join('santri s', 'k.id_kelas = s.kelas_id', 'left')
            ->groupBy('k.id_kelas')
            ->orderBy('jml', 'DESC')
            ->get()->getResultArray();

        return view('dashboard/index', [
            'title'         => 'Dashboard',
            'countSantri'   => (new SantriModel())->countAllResults(),
            'countUstadz'   => (new UstadzModel())->countAllResults(),
            'countKelas'    => (new KelasModel())->countAllResults(),
            'countKitab'    => (new KitabModel())->countAllResults(),
            'countPengurus' => (new PengurusModel())->countAllResults(),
            'hariIni'       => $hariIni,
            'jadwal'        => $jadwal,
            'logLogin'      => $logLogin,
            'kelasDist'     => $kelasDist,
        ]);
    }
}
