<?php

namespace App\Controllers;

use App\Models\TiketPanenModel;
use Dompdf\Dompdf;
use Dompdf\Options;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class Export extends BaseController
{
    // ==========================================
    // 1. FITUR EXPORT PDF
    // ==========================================
    public function pdf()
    {
        $tiketModel = new TiketPanenModel();
        $dataPanen = $tiketModel->getPanenWithRelations()->orderBy('Tanggal', 'DESC')->findAll();

        $html = view('panen/pdf', ['panen' => $dataPanen]);

        $options = new Options();
        $options->set('isRemoteEnabled', true);
        $dompdf = new Dompdf($options);
        
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();

        $dompdf->stream('Laporan_Data_Panen.pdf', ['Attachment' => 0]);
    }

    // ==========================================
    // 2. FITUR EXPORT EXCEL (Sesuai Turlap)
    // ==========================================
    public function excel()
    {
        $tiketModel = new TiketPanenModel();
        // Ambil data terbaru dari database
        $dataPanen = $tiketModel->getPanenWithRelations()->orderBy('Tanggal', 'DESC')->findAll();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // 1. Buat Header Tabel (Sesuai Turlap Normalisasi Anda)
        $headers = [
            'ID_Tiket', 'No_Doket', 'Tanggal', 'Status', 'Kode_TPH', 'Kode_Blok', 
            'Kode_Krani', 'Nama_Krani', 'Kode_Pemanen', 'Nama_Pemanen', 
            'Janjang', 'Brondolan_KG', 'Janjang_Kosong', 'Mentah', 'Busuk', 'T_Panjang', 'Note'
        ];

        $col = 'A';
        foreach ($headers as $header) {
            $sheet->setCellValue($col . '1', $header);
            $sheet->getStyle($col . '1')->getFont()->setBold(true); // Header tebal
            $col++;
        }

        // 2. Masukkan Data dari Database
        $row = 2;
        foreach ($dataPanen as $p) {
            $sheet->setCellValue('A' . $row, $p['ID_Tiket']);
            $sheet->setCellValue('B' . $row, $p['No_Doket']);
            $sheet->setCellValue('C' . $row, $p['Tanggal']);
            $sheet->setCellValue('D' . $row, $p['Status']);
            $sheet->setCellValue('E' . $row, $p['Kode_TPH']);
            $sheet->setCellValue('F' . $row, $p['Kode_Blok']);
            $sheet->setCellValue('G' . $row, $p['Kode_Krani']);
            $sheet->setCellValue('H' . $row, $p['Nama_Krani']);
            $sheet->setCellValue('I' . $row, $p['Kode_Pemanen']);
            $sheet->setCellValue('J' . $row, $p['Nama_Pemanen']);
            $sheet->setCellValue('K' . $row, $p['Janjang']);
            $sheet->setCellValue('L' . $row, $p['Brondolan_KG']);
            $sheet->setCellValue('M' . $row, $p['Janjang_Kosong']);
            $sheet->setCellValue('N' . $row, $p['Mentah']);
            $sheet->setCellValue('O' . $row, $p['Busuk']);
            $sheet->setCellValue('P' . $row, $p['T_Panjang']);
            $sheet->setCellValue('Q' . $row, $p['Note']);
            $row++;
        }

        // 3. Auto-size kolom agar rapi saat dibuka di Excel
        foreach (range('A', 'Q') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        // 4. Proses download file Excel
        $writer = new Xlsx($spreadsheet);
        $filename = 'Data_Tiket_Panen_' . date('Ymd_His') . '.xlsx';

        // Set header untuk force download file Excel
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        $writer->save('php://output');
        exit();
    }
}