<?php

namespace App\Http\Controllers;

use App\Models\Dokter;
use App\Models\Pasien;
use App\Models\Jadwal;

class LandingController extends Controller
{
    public function index()
    {
        $totalDokter = Dokter::count();
        $totalPasien = Pasien::count();

        $urutanHari = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];

        $dokterUnggulan = Dokter::with(['jadwals' => function ($q) {
                $q->where('status', 'aktif');
            }])
            ->latest()
            ->take(4)
            ->get()
            ->map(function ($dokter) use ($urutanHari) {
                $jadwalAktif = $dokter->jadwals
                    ->sortBy(fn ($j) => array_search($j->hari, $urutanHari));

                if ($jadwalAktif->isEmpty()) {
                    $dokter->jadwal_ringkas = 'Jadwal belum tersedia';
                } else {
                    $hariPertama = $jadwalAktif->first()->hari;
                    $hariTerakhir = $jadwalAktif->last()->hari;
                    $jamMulai = \Carbon\Carbon::parse($jadwalAktif->first()->jam_mulai)->format('H.i');
                    $jamSelesai = \Carbon\Carbon::parse($jadwalAktif->first()->jam_selesai)->format('H.i');

                    $dokter->jadwal_ringkas = $hariPertama === $hariTerakhir
                        ? "{$hariPertama}, {$jamMulai} - {$jamSelesai}"
                        : "{$hariPertama} - {$hariTerakhir}, {$jamMulai} - {$jamSelesai}";
                }

                return $dokter;
            });

        return view('landing', compact('totalDokter', 'totalPasien', 'dokterUnggulan'));
    }

    public function fitur()
    {
        return view('fitur');
    }

    public function tentang()
    {
        $totalDokter = Dokter::count();
        $totalPasien = Pasien::count();

        $urutanHari = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];

        $dokterUnggulan = Dokter::with(['jadwals' => function ($q) {
                $q->where('status', 'aktif');
            }])
            ->latest()
            ->take(5)
            ->get()
            ->map(function ($dokter) use ($urutanHari) {
                $jadwalAktif = $dokter->jadwals->sortBy(fn ($j) => array_search($j->hari, $urutanHari));

                if ($jadwalAktif->isEmpty()) {
                    $dokter->jadwal_ringkas = 'Jadwal belum tersedia';
                } else {
                    $hariPertama = $jadwalAktif->first()->hari;
                    $hariTerakhir = $jadwalAktif->last()->hari;
                    $jamMulai = \Carbon\Carbon::parse($jadwalAktif->first()->jam_mulai)->format('H.i');
                    $jamSelesai = \Carbon\Carbon::parse($jadwalAktif->first()->jam_selesai)->format('H.i');

                    $dokter->jadwal_ringkas = $hariPertama === $hariTerakhir
                        ? "{$hariPertama}, {$jamMulai} - {$jamSelesai}"
                        : "{$hariPertama} - {$hariTerakhir}, {$jamMulai} - {$jamSelesai}";
                }

                return $dokter;
            });

        return view('tentang', compact('totalDokter', 'totalPasien', 'dokterUnggulan'));
    }
}