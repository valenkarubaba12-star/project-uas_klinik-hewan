<?php
namespace App\Controllers;

use App\Models\KlienModel;
use App\Models\HewanModel;
use App\Models\PemeriksaanModel;
use App\Models\ObatModel;
use App\Models\PembayaranModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $klien       = new KlienModel();
        $hewan       = new HewanModel();
        $pemeriksaan = new PemeriksaanModel();
        $obat        = new ObatModel();
        $pembayaran  = new PembayaranModel();

        // Rentang hari ini (zona waktu aplikasi: lihat Config\App::$appTimezone)
        $awalHari  = date('Y-m-d 00:00:00');
        $awalBesok = date('Y-m-d 00:00:00', strtotime('+1 day'));

        $pendapatan = $pembayaran->selectSum('total_tagihan', 'total')
            ->where('status_bayar', 'lunas')
            ->where('created_at >=', $awalHari)
            ->where('created_at <', $awalBesok)
            ->first();

        $selesaiHariIni = $pemeriksaan->where('status', 'selesai')
            ->where('updated_at >=', $awalHari)
            ->where('updated_at <', $awalBesok)
            ->countAllResults();

        $data = [
            'title'             => 'Dashboard Overview',
            'total_klien'       => $klien->countAllResults(),
            'total_hewan'       => $hewan->countAllResults(),
            'total_pemeriksaan' => $pemeriksaan->where('status', 'proses')->countAllResults(),
            'total_stok_tipis'  => $obat->where('stok <=', ObatModel::BATAS_STOK_MENIPIS)->countAllResults(),
            'pendapatan_hari'   => (float) ($pendapatan['total'] ?? 0),
            'selesai_hari_ini'  => $selesaiHariIni,
            'pemeriksaan_aktif' => $pemeriksaan->getAktif(5),
            'stok_menipis'      => $obat->getStokMenipis(ObatModel::BATAS_STOK_MENIPIS, 5),
        ];

        return view('dashboard/index', $data);
    }
}
