<?php
session_start();
include 'koneksi.php';
require 'vendor/autoload.php'; // pastikan PHPSpreadsheet sudah diinstall

use PhpOffice\PhpSpreadsheet\IOFactory;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['file_excel'])) {
    $fileTmpPath = $_FILES['file_excel']['tmp_name'];
    $spreadsheet = IOFactory::load($fileTmpPath);
    $worksheet = $spreadsheet->getActiveSheet();
    $rows = $worksheet->toArray();

    // Ambil header kolom
    $header = array_map('strtolower', $rows[0]);

    // Kolom wajib
    $requiredColumns = ['username'];
    for ($i = 1; $i <= 15; $i++) {
        $requiredColumns[] = "v$i";
        $requiredColumns[] = "a$i";
        $requiredColumns[] = "k$i";
    }

    // Validasi header
    foreach ($requiredColumns as $col) {
        if (!in_array(strtolower($col), $header)) {
            die("❌ Kolom '$col' tidak ditemukan dalam file Excel.");
        }
    }

    $colIndexes = array_flip($header);

    // 🔢 Hitung prior probability
    $query_prior = mysqli_query($conn, "
        SELECT hasil, COUNT(*) AS jumlah 
        FROM jawaban_siswa 
        GROUP BY hasil
    ");
    $total_data = 0;
    $count_prior = ['Visual' => 0, 'Auditori' => 0, 'Kinestetik' => 0];

    while ($row_prior = mysqli_fetch_assoc($query_prior)) {
        $hasil = $row_prior['hasil'];
        $jumlah = $row_prior['jumlah'];
        $count_prior[$hasil] = $jumlah;
        $total_data += $jumlah;
    }

    $p_prior = [
        'Visual' => $total_data > 0 ? $count_prior['Visual'] / $total_data : 0,
        'Auditori' => $total_data > 0 ? $count_prior['Auditori'] / $total_data : 0,
        'Kinestetik' => $total_data > 0 ? $count_prior['Kinestetik'] / $total_data : 0,
    ];

    // 🔁 Proses setiap baris Excel
    for ($i = 1; $i < count($rows); $i++) {
        $row = $rows[$i];
        $username = trim($row[$colIndexes['username']]);

        if (!$username) continue;

        $user_query = mysqli_query($conn, "SELECT user_id FROM user WHERE username = '$username'");
        if (!$user_query || mysqli_num_rows($user_query) == 0) {
            echo "❌ Username '$username' tidak ditemukan di tabel user.<br>";
            continue;
        }

        $user_data = mysqli_fetch_assoc($user_query);
        $user_id = $user_data['user_id'];

        $data_api = [];
        for ($j = 1; $j <= 15; $j++) {
            $data_api["V$j"] = (int)($row[$colIndexes["v$j"]] ?? 0);
            $data_api["A$j"] = (int)($row[$colIndexes["a$j"]] ?? 0);
            $data_api["K$j"] = (int)($row[$colIndexes["k$j"]] ?? 0);
        }

        // Kirim ke API Flask
        $ch = curl_init('http://localhost:5000/predict');
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
            CURLOPT_POSTFIELDS => json_encode(['data' => $data_api])
        ]);

        $response = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);

        if ($http_code != 200 || !$response) {
            echo "❌ Gagal memanggil API untuk '$username'. Error: $error<br>";
            continue;
        }

        $result = json_decode($response, true);
        $hasil_prediksi = $result['hasil'] ?? null;

        if (!$hasil_prediksi) {
            echo "❌ API tidak mengembalikan hasil untuk '$username'.<br>";
            continue;
        }

        // Cek data lama
        $cek = mysqli_query($conn, "SELECT * FROM jawaban_siswa WHERE user_id = $user_id");
        $jawaban_lama = mysqli_fetch_assoc($cek);

        if ($jawaban_lama) {
            // Update
            $update_fields = "";
            $bind_values = [];
            $bind_types = "";

            for ($j = 1; $j <= 15; $j++) {
                $update_fields .= "v$j = ?, a$j = ?, k$j = ?, ";
                $bind_values[] = $data_api["V$j"];
                $bind_values[] = $data_api["A$j"];
                $bind_values[] = $data_api["K$j"];
                $bind_types .= "iii";
            }

            $update_fields .= "hasil = ?";
            $bind_values[] = $hasil_prediksi;
            $bind_types .= "s";

            $query = "UPDATE jawaban_siswa SET $update_fields WHERE user_id = ?";
            $bind_values[] = $user_id;
            $bind_types .= "i";

            $stmt = mysqli_prepare($conn, $query);
            mysqli_stmt_bind_param($stmt, $bind_types, ...$bind_values);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
        } else {
            // Insert
            $kolom = "user_id, ";
            $placeholders = "?, ";
            $bind_values = [$user_id];
            $bind_types = "i";

            for ($j = 1; $j <= 15; $j++) {
                $kolom .= "v$j, a$j, k$j, ";
                $placeholders .= "?, ?, ?, ";
                $bind_values[] = $data_api["V$j"];
                $bind_values[] = $data_api["A$j"];
                $bind_values[] = $data_api["K$j"];
                $bind_types .= "iii";
            }

            $kolom .= "hasil";
            $placeholders .= "?";
            $bind_values[] = $hasil_prediksi;
            $bind_types .= "s";

            $query = "INSERT INTO jawaban_siswa ($kolom) VALUES ($placeholders)";
            $stmt = mysqli_prepare($conn, $query);
            mysqli_stmt_bind_param($stmt, $bind_types, ...$bind_values);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
        }

        // Simpan ke tabel perhitungan_nb
        mysqli_query($conn, "DELETE FROM perhitungan_nb WHERE user_id = $user_id");

        $stmt_nb = mysqli_prepare($conn, "
            INSERT INTO perhitungan_nb (
                user_id,
                peh_visual, peh_auditori, peh_kinestetik,
                phe_visual, phe_auditori, phe_kinestetik,
                nb_visual, nb_auditori, nb_kinestetik,
                p_visual, p_auditori, p_kinestetik,
                peh_p_visual, peh_p_auditori, peh_p_kinestetik,
                pembagi_phe,
                hasil
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        mysqli_stmt_bind_param(
            $stmt_nb, "idddddddddddddddds",
            $user_id,
            $result['peh']['Visual'], $result['peh']['Auditori'], $result['peh']['Kinestetik'],
            $result['phe']['Visual'], $result['phe']['Auditori'], $result['phe']['Kinestetik'],
            $result['nb']['Visual'], $result['nb']['Auditori'], $result['nb']['Kinestetik'],
            $p_prior['Visual'], $p_prior['Auditori'], $p_prior['Kinestetik'],  // <- pakai prior dari DB
            $result['peh_p']['Visual'], $result['peh_p']['Auditori'], $result['peh_p']['Kinestetik'],
            $result['pembagi_phe'],
            $hasil_prediksi
        );
        mysqli_stmt_execute($stmt_nb);
        mysqli_stmt_close($stmt_nb);

        echo "✅ Data untuk '$username' berhasil disimpan. Hasil: $hasil_prediksi<br>";
    }

    echo "<br><a href='upload_jawaban.php'>← Kembali ke Data Siswa</a>";
} else {
    echo "❌ Tidak ada file yang diunggah.";
}
?>
