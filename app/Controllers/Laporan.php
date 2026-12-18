<?php
namespace App\Controllers;

use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class Laporan extends BaseController
{
    public function index()
    {
        return view('laporan/index', ['title' => 'Laporan Transaksi']);
    }

    /**
     * Rentang waktu [awal, akhir) untuk tiap periode laporan.
     * Minggu dihitung Senin-Minggu. Memakai zona waktu aplikasi (Config\App::$appTimezone).
     *
     * @return array{0: string, 1: string}
     */
    protected function rentangPeriode(string $type): array
    {
        switch ($type) {
            case 'mingguan':
                return [
                    date('Y-m-d 00:00:00', strtotime('monday this week')),
                    date('Y-m-d 00:00:00', strtotime('monday next week')),
                ];
            case 'bulanan':
                return [
                    date('Y-m-01 00:00:00'),
                    date('Y-m-01 00:00:00', strtotime('first day of next month')),
                ];
            case 'tahunan':
                return [
                    date('Y-01-01 00:00:00'),
                    ((int) date('Y') + 1) . '-01-01 00:00:00',
                ];
            case 'harian':
            default:
                return [
                    date('Y-m-d 00:00:00'),
                    date('Y-m-d 00:00:00', strtotime('+1 day')),
                ];
        }
    }

    public function exportExcel()
    {
        if (! class_exists(Spreadsheet::class) || ! class_exists(Xlsx::class)) {
            return redirect()->to(base_url('laporan'))
                ->with('error', 'Library Excel belum tersedia. Jalankan composer install di folder project.');
        }

        $type = (string) ($this->request->getGet('tipe') ?? 'harian');
        if (! in_array($type, ['harian', 'mingguan', 'bulanan', 'tahunan'], true)) {
            $type = 'harian';
        }
        [$awal, $akhir] = $this->rentangPeriode($type);

        $db = \Config\Database::connect();
        $data = $db->table('pembayaran')
            ->select('pembayaran.*, pemeriksaan.kode_pemeriksaan, hewan.nama_hewan, hewan.jenis, klien.nama AS nama_klien')
            ->join('pemeriksaan', 'pemeriksaan.id = pembayaran.pemeriksaan_id')
            ->join('hewan', 'hewan.id = pemeriksaan.hewan_id')
            ->join('klien', 'klien.id = hewan.klien_id')
            ->where('pembayaran.created_at >=', $awal)
            ->where('pembayaran.created_at <', $akhir)
            ->orderBy('pembayaran.created_at', 'ASC')
            ->get()->getResultArray();

        // Daftar obat per pemeriksaan ("Amoxicillin Sirup (1x), Vitamin Bulu (2x)")
        $daftarObat = [];
        $pemeriksaanIds = array_map('intval', array_column($data, 'pemeriksaan_id'));
        if ($pemeriksaanIds !== []) {
            $rows = $db->table('detail_pemeriksaan')
                ->select('detail_pemeriksaan.pemeriksaan_id, detail_pemeriksaan.jumlah, obat.nama_obat')
                ->join('obat', 'obat.id = detail_pemeriksaan.obat_id')
                ->whereIn('detail_pemeriksaan.pemeriksaan_id', $pemeriksaanIds)
                ->orderBy('detail_pemeriksaan.id', 'ASC')
                ->get()->getResultArray();
            foreach ($rows as $r) {
                $daftarObat[$r['pemeriksaan_id']][] = $r['nama_obat'] . ' (' . $r['jumlah'] . 'x)';
            }
        }

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Laporan ' . ucfirst($type));

        // Teks selalu ditulis sebagai string agar isi seperti "=..." tidak dianggap rumus Excel
        $teks = static function ($sheet, string $cell, $nilai): void {
            $sheet->setCellValueExplicit($cell, (string) $nilai, DataType::TYPE_STRING);
        };

        // Headers
        $headers = [
            'A' => 'NO', 'B' => 'KODE PEMERIKSAAN', 'C' => 'KLIEN', 'D' => 'HEWAN',
            'E' => 'TOTAL TAGIHAN', 'F' => 'METODE', 'G' => 'TANGGAL',
            'H' => 'OBAT DAN JUMLAH', 'I' => 'JUMLAH DIBAYAR', 'J' => 'STATUS',
        ];
        foreach ($headers as $col => $label) {
            $sheet->setCellValue($col . '1', $label);
        }

        $row = 2;
        $totalLunas = 0.0;
        foreach ($data as $i => $d) {
            $sheet->setCellValue('A' . $row, $i + 1);
            $teks($sheet, 'B' . $row, $d['kode_pemeriksaan']);
            $teks($sheet, 'C' . $row, $d['nama_klien']);
            $teks($sheet, 'D' . $row, $d['nama_hewan'] . ' (' . $d['jenis'] . ')');
            $sheet->setCellValue('E' . $row, (float) $d['total_tagihan']);
            $teks($sheet, 'F' . $row, strtoupper($d['metode']));
            $teks($sheet, 'G' . $row, date('d-m-Y H:i', strtotime($d['created_at'])));
            $teks($sheet, 'H' . $row, isset($daftarObat[$d['pemeriksaan_id']]) ? implode(', ', $daftarObat[$d['pemeriksaan_id']]) : '-');
            $sheet->setCellValue('I' . $row, (float) $d['jumlah_bayar']);
            $teks($sheet, 'J' . $row, strtoupper($d['status_bayar']));

            if ($d['status_bayar'] === 'lunas') {
                $totalLunas += (float) $d['total_tagihan'];
            }
            $row++;
        }

        // Baris total pendapatan (hanya transaksi lunas)
        if ($data !== []) {
            $sheet->setCellValue('D' . $row, 'TOTAL LUNAS');
            $sheet->setCellValue('E' . $row, $totalLunas);
            $sheet->getStyle('D' . $row . ':E' . $row)->getFont()->setBold(true);
        }

        $sheet->getStyle('E2:E' . $row)->getNumberFormat()->setFormatCode('#,##0');
        $sheet->getStyle('I2:I' . $row)->getNumberFormat()->setFormatCode('#,##0');

        foreach (range('A', 'J') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }
        $sheet->freezePane('A2');
        $sheet->getStyle('A1:J1')->getFont()->setBold(true);

        $writer = new Xlsx($spreadsheet);
        $filename = 'Laporan_' . ucfirst($type) . '_' . date('Ymd_His') . '.xlsx';

        ob_start();
        $writer->save('php://output');
        $isi = (string) ob_get_clean();

        return $this->response->download($filename, $isi, true);
    }
}
