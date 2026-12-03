<?php

namespace App\Services;

use Dompdf\Dompdf;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;

class ReportExporter
{
    /**
     * Export laporan ke PDF.
     */
    public static function pdf(array $meta): string
    {
        $pdf = new Dompdf();

        $pdf->loadHtml(
            view('reports.document', $meta + [
                'autoPrint' => false
            ])->render()
        );

        $pdf->setPaper('A4', 'landscape');

        $pdf->render();

        return $pdf->output();
    }

    /**
     * Export laporan ke Excel.
     */
    public static function excel(array $meta): Xlsx
    {
        $report = $meta['report'];
        $columns = ReportService::columns();

        $spreadsheet = new Spreadsheet();

        /*
         * SHEET 1: DATA PEGAWAI
         */
        $sheet = $spreadsheet->getActiveSheet();

        $sheet->setTitle('Data Pegawai');

        $sheet->setCellValue('A1', $meta['institution']);
        $sheet->setCellValue('A2', 'LAPORAN ADMINISTRASI PEGAWAI');
        $sheet->setCellValue('A3', 'Periode: ' . $meta['periodLabel']);
        $sheet->setCellValue(
            'A4',
            'Dibuat: ' .
            $meta['generatedAt']->format('d/m/Y H:i') .
            ' oleh ' . $meta['creator']
        );

        $sheet->getStyle('A1:A2')
            ->getFont()
            ->setBold(true);

        // Header tabel.
        $data = [
            array_merge(['No'], array_keys($columns))
        ];

        // Isi data pegawai.
        foreach ($report['rows'] as $i => $row) {
            $values = [];

            foreach (array_values($columns) as $key) {
                $values[] = $row[$key] ?? '';
            }

            $data[] = array_merge([$i + 1], $values);
        }

        $sheet->fromArray($data, null, 'A6');

        $lastColumn = Coordinate::stringFromColumnIndex(
            count($data[0])
        );

        $sheet->getStyle("A6:{$lastColumn}6")
            ->getFont()
            ->setBold(true);

        $sheet->getStyle("A6:{$lastColumn}6")
            ->getFill()
            ->setFillType('solid')
            ->getStartColor()
            ->setRGB('DCFCE7');

        // Baris total.
        if ($report['rows']->count()) {
            $totalRow = count($data) + 6;

            $totalData = ['TOTAL'];

            foreach (array_values($columns) as $index => $key) {
                if ($index < 6) {
                    $totalData[] = '';
                } else {
                    $totalData[] = $report['totals'][$key] ?? 0;
                }
            }

            $sheet->fromArray(
                [$totalData],
                null,
                'A' . $totalRow
            );

            $sheet->getStyle("A{$totalRow}:{$lastColumn}{$totalRow}")
                ->getFont()
                ->setBold(true);

            $sheet->getStyle("A{$totalRow}:{$lastColumn}{$totalRow}")
                ->getFill()
                ->setFillType('solid')
                ->getStartColor()
                ->setRGB('F0FDF4');
        }

        // Lebar kolom otomatis.
        for ($i = 1; $i <= count($data[0]); $i++) {
            $sheet->getColumnDimensionByColumn($i)
                ->setAutoSize(true);
        }

        /*
         * SHEET 2: REKAP UNIT KERJA
         */
        $sheet2 = $spreadsheet->createSheet();

        $sheet2->setTitle('Rekap Unit Kerja');

        $headers = [
            'No',
            'Unit Kerja',
            'Jumlah Pegawai',
            'Jadwal Aktif',
            'Jadwal Dibatalkan',
            'Pengajuan Jadwal',
            'Disetujui',
            'Ditolak',
            'Menunggu',
            'Cuti',
            'Izin',
            'Sakit',
        ];

        $data2 = [$headers];

        foreach ($report['byDept'] as $i => $department) {
            $data2[] = [
                $i + 1,
                $department['department'],
                $department['employees'],
                $department['scheduled'],
                $department['cancelled'],
                $department['req_total'],
                $department['req_approved'],
                $department['req_rejected'],
                $department['req_pending'],
                $department['cuti'],
                $department['izin'],
                $department['sakit'],
            ];
        }

        $sheet2->fromArray($data2, null, 'A1');

        $sheet2->getStyle('A1:L1')
            ->getFont()
            ->setBold(true);

        $sheet2->getStyle('A1:L1')
            ->getFill()
            ->setFillType('solid')
            ->getStartColor()
            ->setRGB('DCFCE7');

        for ($i = 1; $i <= count($headers); $i++) {
            $sheet2->getColumnDimensionByColumn($i)
                ->setAutoSize(true);
        }

        /*
         * SHEET 3: RINGKASAN
         */
        $sheet3 = $spreadsheet->createSheet();

        $sheet3->setTitle('Ringkasan');

        $summary = [
            ['RINGKASAN LAPORAN ADMINISTRASI PEGAWAI'],
            ['Instansi', $meta['institution']],
            ['Periode', $meta['periodLabel']],
            ['Dibuat oleh', $meta['creator']],
            ['Tanggal dibuat', $meta['generatedAt']->format('d/m/Y H:i')],
            [''],
            ['Keterangan', 'Jumlah'],
            ['Pegawai Aktif', $report['activeCount']],
            ['Jadwal Aktif', $report['totals']['scheduled']],
            ['Jadwal Dibatalkan', $report['totals']['cancelled']],
            ['Total Pengajuan Jadwal', $report['totals']['req_total']],
            ['Pengajuan Disetujui', $report['totals']['req_approved']],
            ['Pengajuan Ditolak', $report['totals']['req_rejected']],
            ['Pengajuan Menunggu', $report['totals']['req_pending']],
            ['Total Pengajuan Cuti', $report['totals']['cuti']],
            ['Total Pengajuan Izin', $report['totals']['izin']],
            ['Total Pengajuan Sakit', $report['totals']['sakit']],
        ];

        $sheet3->fromArray($summary, null, 'A1');

        $sheet3->getStyle('A1:B1')
            ->getFont()
            ->setBold(true);

        $sheet3->getStyle('A7:B7')
            ->getFont()
            ->setBold(true);

        $sheet3->getColumnDimension('A')->setAutoSize(true);
        $sheet3->getColumnDimension('B')->setAutoSize(true);

        return new Xlsx($spreadsheet);
    }
}
