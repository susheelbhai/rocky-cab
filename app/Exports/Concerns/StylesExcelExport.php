<?php

namespace App\Exports\Concerns;

use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\PageSetup;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

trait StylesExcelExport
{
    /**
     * Shared XLSX/PDF header styling. PDF-only layout tweaks are applied
     * when the request format is "pdf" so XLSX exports stay unchanged.
     *
     * @return array<int, array<string, mixed>>
     */
    public function styles(Worksheet $sheet): array
    {
        $sheet->getRowDimension(1)->setRowHeight(22);

        $highestRow = max(1, (int) $sheet->getHighestRow());
        $highestColumn = $sheet->getHighestColumn();

        $sheet->getStyle("A1:{$highestColumn}{$highestRow}")->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => '000000'],
                ],
            ],
        ]);

        if ($this->isPdfExport()) {
            $this->optimizeSheetForPdf($sheet);
        }

        return [
            1 => [
                'font' => ['bold' => true],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => 'E8E8E8'],
                ],
                'alignment' => [
                    'vertical' => Alignment::VERTICAL_CENTER,
                ],
            ],
        ];
    }

    protected function isPdfExport(): bool
    {
        return request()->input('format') === 'pdf';
    }

    /**
     * Fit wide auto-sized sheets onto a landscape PDF page without
     * changing column sizing used for XLSX downloads.
     */
    protected function optimizeSheetForPdf(Worksheet $sheet): void
    {
        $sheet->getPageSetup()
            ->setOrientation(PageSetup::ORIENTATION_LANDSCAPE)
            ->setPaperSize(PageSetup::PAPERSIZE_A3)
            ->setFitToPage(true)
            ->setFitToWidth(1)
            ->setFitToHeight(0);

        $sheet->getPageMargins()
            ->setTop(0.25)
            ->setBottom(0.25)
            ->setLeft(0.25)
            ->setRight(0.25);

        $highestColumn = $sheet->getHighestColumn();
        $highestRow = max(1, (int) $sheet->getHighestRow());
        $columnCount = Coordinate::columnIndexFromString($highestColumn);

        // Approx. usable width units for landscape A3 with small margins.
        $targetTotalWidth = 200.0;
        $widths = [];
        $totalWidth = 0.0;

        for ($index = 1; $index <= $columnCount; $index++) {
            $letter = Coordinate::stringFromColumnIndex($index);
            $width = (float) $sheet->getColumnDimension($letter)->getWidth();
            if ($width <= 0) {
                $width = 12.0;
            }
            $widths[$letter] = $width;
            $totalWidth += $width;
        }

        if ($totalWidth > $targetTotalWidth) {
            $scale = $targetTotalWidth / $totalWidth;
            foreach ($widths as $letter => $width) {
                $sheet->getColumnDimension($letter)
                    ->setAutoSize(false)
                    ->setWidth(max(5.0, round($width * $scale, 2)));
            }
        }

        $sheet->getStyle("A1:{$highestColumn}{$highestRow}")->applyFromArray([
            'font' => ['size' => 8],
            'alignment' => [
                'wrapText' => true,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ]);
    }
}
