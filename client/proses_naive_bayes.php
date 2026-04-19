<?php
require 'vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\IOFactory;

$errorMessage = "";
$hasilPrediksi = "";
$accuracy = null;
$confusionMatrix = null;
$resultTable = [];
$allLabels = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['file'])) {
    $fileTmp = $_FILES['file']['tmp_name'];
    $fileName = $_FILES['file']['name'];
    $extension = pathinfo($fileName, PATHINFO_EXTENSION);

    if (!in_array(strtolower($extension), ['xls','xlsx'])) {
        $errorMessage = "File harus berformat Excel (.xls atau .xlsx)";
    } else {
        try {
            $spreadsheet = IOFactory::load($fileTmp);
            $sheet = $spreadsheet->getActiveSheet();
            $data = $sheet->toArray();

            // Ambil header dan trim spasi
            $header = array_map('trim', $data[0]);

            // Fitur yang wajib ada sesuai model
            $expectedFeatures = array_merge(
                array_map(fn($i) => "V$i", range(1, 15)),
                array_map(fn($i) => "A$i", range(1, 15)),
                array_map(fn($i) => "K$i", range(1, 15)),
                ["hasil"] // label sekarang pakai "hasil"
            );

            // Cek fitur yang hilang
            $diff = array_diff($expectedFeatures, $header);
            if (count($diff) > 0) {
                $errorMessage = "Kolom fitur kurang lengkap atau tidak sesuai: " . implode(", ", $diff);
            } else {
                // Ambil semua data selain header
                $rows = array_slice($data, 1);

                // Susun data testing untuk API (array of associative arrays)
                $data_testing = [];
                foreach ($rows as $row) {
                    $rowAssoc = [];
                    foreach ($header as $i => $colName) {
                        $rowAssoc[$colName] = is_numeric($row[$i]) ? (int)$row[$i] : (string)$row[$i];
                    }
                    $data_testing[] = $rowAssoc;
                }

                // Encode ke JSON
                $postData = json_encode(["data_testing" => $data_testing]);

                // Kirim POST ke API Flask
                $ch = curl_init("http://localhost:5000/predict");
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_POST, true);
                curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
                curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);

                $response = curl_exec($ch);
                $httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
                curl_close($ch);

                if ($httpcode == 200) {
                    $result = json_decode($response, true);
                    if (isset($result['accuracy']) && isset($result['confusion_matrix']) && isset($result['result_table'])) {
                        $accuracy = round($result['accuracy'] * 100, 2);
                        $confusionMatrix = $result['confusion_matrix'];
                        $resultTable = $result['result_table'];
                        $hasilPrediksi = "Prediksi selesai, lihat detail di bawah.";

                        // Ambil label unik dari resultTable
                        foreach ($resultTable as $row) {
                            if (!in_array($row['actual'], $allLabels)) {
                                $allLabels[] = $row['actual'];
                            }
                            if (!in_array($row['predicted'], $allLabels)) {
                                $allLabels[] = $row['predicted'];
                            }
                        }
                        sort($allLabels);
                    } else {
                        $errorMessage = "Response API tidak lengkap atau tidak sesuai format.";
                    }
                } else {
                    $errorMessage = "Gagal menghubungi API. HTTP Code: $httpcode";
                }
            }
        } catch (Exception $e) {
            $errorMessage = "Error membaca file Excel: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <title>Hitung Naive Bayes - Guru Panel</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex bg-gray-50 min-h-screen">

<!-- Sidebar -->
<aside class="w-64 bg-gradient-to-b from-blue-800 to-green-700 text-white flex flex-col h-screen shadow-lg">
  <div class="flex items-center space-x-3 p-4">
    <img src="assets/img/logo.png" alt="Logo Sekolah" class="w-12 h-12 object-cover rounded-full border-2 border-white" />
    <div>
      <h1 class="text-lg font-bold leading-tight">SMPN 1 Kandat</h1>
      <p class="text-xs text-green-100">Guru Panel</p>
    </div>
  </div>
  <nav class="mt-6 flex-1">
    <a href="akses_guru.php" class="block py-3 px-6 hover:bg-green-600 transition">🏠 Beranda</a>
    <a href="kelola_siswa2.php" class="block py-3 px-6 hover:bg-green-600 transition">👥 Data Siswa</a>
    <a href="proses_naive_bayes.php" class="block py-3 px-6 bg-green-700 transition">📈 Hitung Naive Bayes</a>
  </nav>
  <div class="p-4 border-t border-green-600">
    <a href="logout.php" class="block bg-red-500 text-center py-2 rounded hover:bg-red-600">Logout</a>
  </div>
</aside>

<!-- Main Content -->
<main class="flex-1 p-10 overflow-y-auto">
  <h2 class="text-3xl font-bold text-blue-800 mb-6">📊 Prediksi Gaya Belajar - Naive Bayes</h2>

  <form id="uploadForm" action="" method="POST" enctype="multipart/form-data" class="mb-6 max-w-xl">
    <label for="file" class="block mb-2 text-sm font-medium text-gray-700">📤 Upload File Excel (.xls / .xlsx):</label>
    <input type="file" name="file" id="file" accept=".xls,.xlsx" required
      class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 focus:outline-none" />
    <button type="submit" id="submitBtn" class="mt-4 bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 transition">🚀 Proses Prediksi</button>
    <p id="loadingText" class="mt-2 text-blue-600 hidden">⌛ Sedang memproses, mohon tunggu...</p>
  </form>

  <?php if ($errorMessage) : ?>
    <div class="bg-red-100 text-red-700 p-4 rounded mb-6 max-w-xl"><?= htmlspecialchars($errorMessage) ?></div>
  <?php endif; ?>

  <?php if ($hasilPrediksi) : ?>
    <div class="bg-green-100 text-green-700 p-4 rounded mb-6 max-w-xl">
      <p class="text-lg font-semibold"><?= htmlspecialchars($hasilPrediksi) ?></p>
      <?php if ($accuracy !== null) : ?>
        <p class="mt-3 text-gray-700">🎯 Akurasi Model: <strong><?= $accuracy ?>%</strong></p>
      <?php endif; ?>

      <?php if ($confusionMatrix !== null && $allLabels) : ?>
        <div class="mt-4 overflow-x-auto">
          <h3 class="font-semibold mb-2">📉 Confusion Matrix:</h3>
          <table class="table-auto border-collapse border border-gray-300">
            <thead>
              <tr>
                <th class="border border-gray-300 px-3 py-1">Label</th>
                <?php foreach ($allLabels as $label) : ?>
                  <th class="border border-gray-300 px-3 py-1"><?= htmlspecialchars($label) ?></th>
                <?php endforeach; ?>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($confusionMatrix as $i => $row) : ?>
                <tr>
                  <td class="border border-gray-300 px-3 py-1 font-semibold"><?= htmlspecialchars($allLabels[$i]) ?></td>
                  <?php foreach ($row as $val) : ?>
                    <td class="border border-gray-300 px-3 py-1 text-center"><?= $val ?></td>
                  <?php endforeach; ?>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>

      <?php if ($resultTable) : ?>
        <div class="mt-6 max-w-xl overflow-x-auto">
          <h3 class="font-semibold mb-2">📋 Detail Prediksi Per Data:</h3>
          <table class="table-auto w-full border-collapse border border-gray-300 text-sm">
            <thead>
              <tr class="bg-gray-200">
                <th class="border border-gray-300 px-2 py-1">#</th>
                <th class="border border-gray-300 px-2 py-1">Label Asli</th>
                <th class="border border-gray-300 px-2 py-1">Prediksi</th>
                <th class="border border-gray-300 px-2 py-1">Status</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($resultTable as $row) : ?>
                <tr class="<?= $row['status'] === 'Benar' ? 'bg-green-50' : 'bg-red-50' ?>">
                  <td class="border border-gray-300 px-2 py-1 text-center"><?= $row['data_ke'] ?></td>
                  <td class="border border-gray-300 px-2 py-1"><?= htmlspecialchars($row['actual']) ?></td>
                  <td class="border border-gray-300 px-2 py-1"><?= htmlspecialchars($row['predicted']) ?></td>
                  <td class="border border-gray-300 px-2 py-1 font-semibold <?= $row['status'] === 'Benar' ? 'text-green-700' : 'text-red-700' ?>">
                    <?= $row['status'] ?>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </div>
  <?php endif; ?>

</main>

<script>
  const form = document.getElementById('uploadForm');
  const submitBtn = document.getElementById('submitBtn');
  const loadingText = document.getElementById('loadingText');

  form.addEventListener('submit', () => {
    submitBtn.disabled = true;
    loadingText.classList.remove('hidden');
  });
</script>

</body>
</html>
