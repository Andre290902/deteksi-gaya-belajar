<?php
require 'vendor/autoload.php';
include 'koneksi.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

// Buat spreadsheet baru
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

// Header kolom
$sheet->setCellValue('A1', 'Nama');
$sheet->setCellValue('B1', 'NIS');
$sheet->setCellValue('C1', 'Kelas');
$sheet->setCellValue('D1', 'Jenis Kelamin');
$sheet->setCellValue('E1', 'Hasil');

// Ambil data dari database
$query = "
  SELECT siswa.nama, siswa.nis, siswa.kelas, siswa.jenis_kelamin, jawaban_siswa.hasil
  FROM siswa
  LEFT JOIN jawaban_siswa ON siswa.user_id = jawaban_siswa.user_id
  ORDER BY siswa.nama ASC
";
$result = mysqli_query($conn, $query);

// Tulis data ke baris berikutnya
$rowNum = 2;
while ($row = mysqli_fetch_assoc($result)) {
    $sheet->setCellValue('A' . $rowNum, $row['nama']);
    $sheet->setCellValue('B' . $rowNum, $row['nis']);
    $sheet->setCellValue('C' . $rowNum, $row['kelas']);
    $sheet->setCellValue('D' . $rowNum, $row['jenis_kelamin']);
    $sheet->setCellValue('E' . $rowNum, $row['hasil'] ? $row['hasil'] : '-');
    $rowNum++;
}

// Set header agar file langsung diunduh
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="data_siswa.xlsx"');
header('Cache-Control: max-age=0');

// Simpan dan output ke browser
$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;
?>
