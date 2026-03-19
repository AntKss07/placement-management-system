<?php
// ─────────────────────────────────────────────────────────
// EXCEL EXPORTER — PhpSpreadsheet wrapper
// ─────────────────────────────────────────────────────────
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Font;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class ExcelExporter {

    public static function export(array $headers, array $rows, string $filename): void {
        $spreadsheet = new Spreadsheet();
        $sheet       = $spreadsheet->getActiveSheet();
        $sheet->setTitle(substr($filename, 0, 31));

        // Header row — bold, blue background, white text
        foreach ($headers as $col => $header) {
            $colLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($col + 1);
            $cell      = $sheet->getCell("{$colLetter}1");
            $cell->setValue($header);
            $sheet->getStyle("{$colLetter}1")->applyFromArray([
                'font'      => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '2563EB']],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            ]);
        }

        // Data rows with alternating background
        foreach ($rows as $rowIdx => $row) {
            $bg = ($rowIdx % 2 === 0) ? 'F0F7FF' : 'FFFFFF';
            foreach (array_values($row) as $colIdx => $val) {
                $colLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colIdx + 1);
                $rowNum    = $rowIdx + 2;
                $sheet->getCell("{$colLetter}{$rowNum}")->setValue($val);
                $sheet->getStyle("{$colLetter}{$rowNum}")->getFill()
                      ->setFillType(Fill::FILL_SOLID)
                      ->getStartColor()->setRGB($bg);
            }
        }

        // Auto-size all columns
        foreach (range(1, count($headers)) as $col) {
            $colLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($col);
            $sheet->getColumnDimension($colLetter)->setAutoSize(true);
        }

        // Send headers and stream
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment;filename=\"{$filename}.xlsx\"");
        header('Cache-Control: max-age=0');
        header('Expires: Mon, 26 Jul 1997 05:00:00 GMT');
        header('Last-Modified: ' . gmdate('D, d M Y H:i:s') . ' GMT');
        header('Cache-Control: cache, must-revalidate');
        header('Pragma: public');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }
}
