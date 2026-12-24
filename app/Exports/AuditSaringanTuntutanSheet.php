<?php

namespace App\Exports;

use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class AuditSaringanTuntutanSheet
{
    public function write(Worksheet $sheet, array $headers, array $rows): void
    {
        $last = Coordinate::stringFromColumnIndex(count($headers));
        $bottom = count($rows) + 1;
        $summary = $sheet->getTitle() === 'Ringkasan';
        $sheet->fromArray($headers, null, 'A1');
        $sheet->setShowGridlines(false);
        $sheet->getTabColor()->setRGB($summary ? '078779' : '531C80');
        $sheet->getStyle("A1:{$last}1")->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '451471']],
            'alignment' => ['wrapText' => true, 'vertical' => 'center'],
        ]);
        $sheet->getRowDimension(1)->setRowHeight(38);
        if (!$rows) {
            return;
        }
        $sheet->freezePane($summary ? 'B2' : 'C2');
        if (!$summary) {
            $sheet->setAutoFilter("A1:$last$bottom");
        }

        $widths = [];
        foreach ($headers as $i => $header) {
            $letter = Coordinate::stringFromColumnIndex($i + 1);
            $widths[$i] = match ($header) {
                'Dapatan' => 56,
                'Sejarah status', 'Catatan saringan', 'Institusi semasa', 'Tindakan pembetulan' => 44,
                'Nama', 'Rujukan', 'Keutamaan' => 32,
                'Tahun dan sesi sebenar', 'ID Layak atau Dibayar tahun sama' => 25,
                default => 17,
            };
            $sheet->getColumnDimension($letter)->setWidth($widths[$i]);
            if (str_ends_with($header, '(RM)')) {
                $sheet->getStyle($letter.'2:'.$letter.$bottom)->getNumberFormat()->setFormatCode('#,##0.00');
            }
        }
        $sheet->getStyle("A2:$last$bottom")->getAlignment()->setVertical('center')->setWrapText(true);
        foreach ($rows as $index => $row) {
            $n = $index + 2;
            $lines = 1;
            if ($n % 2 === 0) {
                $sheet->getStyle("A$n:$last$n")->getFill()->setFillType('solid')->getStartColor()->setRGB('F3F0FA');
            }
            foreach (array_values($row) as $i => $value) {
                if ($value === null) {
                    continue;
                }
                $cell = $sheet->getCell(Coordinate::stringFromColumnIndex($i + 1).$n);
                if ($headers[$i] === 'Sejarah') {
                    $cell->getHyperlink()->setUrl($value);
                    $cell->getStyle()->getFont()->setUnderline(true)->getColor()->setRGB('2459A8');
                    $value = 'Buka sejarah';
                }
                // Never interpret names, notes or references as spreadsheet formulas.
                $money = str_ends_with($headers[$i], '(RM)') && is_numeric($value);
                $numeric = $money || is_int($value) || is_float($value);
                $cell->setValueExplicit($value, $numeric ? DataType::TYPE_NUMERIC : DataType::TYPE_STRING);
                $height = 0;
                foreach (explode("\n", (string) $value) as $line) {
                    $height += max(1, ceil(mb_strlen($line) / ($widths[$i] - 4)));
                }
                $lines = max($height, $lines);
            }
            $sheet->getRowDimension($n)->setRowHeight(min(405, 10 + 16 * $lines));
        }
        if ($sheet->getTitle() === 'Senarai Saringan') {
            $first = Coordinate::stringFromColumnIndex(count($headers) - 2);
            $sheet->getStyle($first.'2:'.$last.$bottom)->getFill()->setFillType('solid')->getStartColor()->setRGB('FFF3CD');
        }
    }
}
