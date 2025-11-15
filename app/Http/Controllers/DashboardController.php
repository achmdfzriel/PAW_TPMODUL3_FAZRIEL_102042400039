<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // ==================2==================
        // Set timezone ke Asia/Jakarta
        date_default_timezone_set('Asia/Jakarta');

        // Nama mahasiswa (harus langsung di controller)
        $nama = "zrielzz";

        // Ambil waktu sekarang
        $jam = date('H');
        $waktu = date('H:i:s');
        $tanggal = $this->getTanggal();

        // Tentukan ucapan salam berdasarkan jam
        if ($jam >= 5 && $jam < 12) {
            $salam = "Selamat Pagi";
        } elseif ($jam >= 12 && $jam < 15) {
            $salam = "Selamat Siang";
        } elseif ($jam >= 15 && $jam < 18) {
            $salam = "Selamat Sore";
        } else {
            $salam = "Selamat Malam";
        }

        // Kirim data ke view dashboard
        return view('dashboard', [
            'nama' => $nama,
            'salam' => $salam,
            'waktu' => $waktu,
            'tanggal' => $tanggal
        ]);
    }

    private function getTanggal()
    {
        // ==================3==================
        // Mengembalikan tanggal sekarang dalam format dd-mm-yyyy
        return date('d-m-Y');
    }
}
