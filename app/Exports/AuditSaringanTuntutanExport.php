<?php

namespace App\Exports;

use Illuminate\Support\Facades\File;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class AuditSaringanTuntutanExport
{
    public function save(string $type, array $report): string
    {
        $book = new Spreadsheet();
        $sheet = new AuditSaringanTuntutanSheet();
        $now = now();
        $summary = $book->getActiveSheet()->setTitle('Ringkasan');
        $sheet->write($summary, ['Dapatan', 'Baharu', 'Saringan', 'Disokong', 'Dikembalikan', 'Jumlah'], $report['summary']);
        $tips = [
            'BKOKU '.$type.'  |  '.$now->format('d/m/Y H:i').'  |  '.config('app.url'),
            'Mulakan di Senarai Saringan mengikut keutamaan. Isi tiga lajur kuning di situ sahaja. Simpan fail ini sebagai rekod semakan.',
            'Setiap baris mewakili satu tuntutan semasa. Kategori boleh bertindih. Laporan ini tidak menentukan kelayakan.',
            'Semak lejer termasuk permohonan asal. Padankan tarikh, nombor baucer, amaun dan sesi. Catat rujukan bukti dalam tindakan pembetulan.',
            'Disokong terdahulu menjumlahkan yuran dan wang saku Layak atau Dibayar untuk permohonan dan tahun yang sama, tanpa tuntutan semasa.',
            'Jumlah itu tidak termasuk permohonan asal. Medan bayaran kosong tidak mengesahkan tiada bayaran. Semak juga tahun yang tersalah rekod.',
            'BKOKU bermula Julai dan Januari. Tuntutan sesi 2 tahun 2026/2027 dibuka awal pada Disember 2026 tertakluk kepada tempoh iklan.',
            'Sejarah Tuntutan merangkumi semua tuntutan pelajar. Padanan dibuat dalam permohonan yang sama. Nilai sesi kosong tidak dikira bertindih.',
            'Rekod Ditimpa menandakan status Tidak Layak diikuti penghantaran pada ID sama. Sahkan audit log sebelum mengasingkan rekod.',
            'Laporan ini mengandungi data peribadi. Hadkan akses kepada pegawai yang diberi kuasa.',
        ];
        foreach ($tips as $i => $tip) {
            $row = count($report['summary']) + 3 + $i;
            $summary->mergeCells("A$row:F$row")->setCellValue("A$row", $tip);
            $summary->getStyle("A$row")->getAlignment()->setWrapText(true);
            $summary->getRowDimension($row)->setRowHeight(32);
        }

        $tabs = [
            'Senarai Saringan' => [],
            'Sejarah Tuntutan' => [],
            'Had RM6200' => ['limit', 'over'],
            'Rujukan Berganda' => ['ref', 'pastRef'],
            'Tahun dan Sesi' => ['repeat', 'history', 'invalid', 'future', 'same'],
            'Rekod Ditimpa' => ['resubmit', 'pastReject'],
        ];
        foreach ($tabs as $name => $flags) {
            $rows = $name === 'Sejarah Tuntutan' ? $report['history'] : $report['rows']
                ->filter(fn ($row) => !$flags || array_intersect($row['flags'], $flags))
                ->pluck('values')->all();
            if ($flags) {
                $rows = array_map(fn ($row) => array_slice($row, 0, -3, true), $rows);
            }
            $sheet->write($book->createSheet()->setTitle($name), array_keys($rows[0] ?? ['Tiada rekod' => null]), $rows);
        }
        $book->setActiveSheetIndex(0);
        $dir = storage_path('app/audit');
        File::ensureDirectoryExists($dir, 0700);
        $path = $dir.'/BKOKU-'.$type.'-'.$now->format('Ymd-His-u').'.xlsx';
        try {
            (new Xlsx($book))->save($path);
            chmod($path, 0600);
        } finally {
            $book->disconnectWorksheets();
        }
        return $path;
    }
}
