<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['username']) || !isset($_POST['jawaban'])) {
    header("Location: kuesioner.php");
    exit();
}

$username = $_SESSION['username'];
$siswa_query = mysqli_query($conn, "SELECT * FROM user WHERE username = '$username'");
$siswa_data = mysqli_fetch_assoc($siswa_query);

if (!$siswa_data) {
    die("Data pengguna tidak ditemukan.");
}

$user_id = $siswa_data['user_id'];

// Persiapkan data untuk API
$data_api = [];
for ($i = 1; $i <= 15; $i++) {
    $data_api["V$i"] = (int)($_POST['jawaban']["V$i"] ?? 0);
    $data_api["A$i"] = (int)($_POST['jawaban']["A$i"] ?? 0);
    $data_api["K$i"] = (int)($_POST['jawaban']["K$i"] ?? 0);
}

// Cek apakah sudah pernah mengisi
$cek = mysqli_query($conn, "SELECT * FROM jawaban_siswa WHERE user_id = $user_id");
$jawaban_lama = mysqli_fetch_assoc($cek);

if ($jawaban_lama && !isset($_POST['konfirmasi'])) {
    ?>
    <form id="konfirmasiForm" method="post" action="proses.php">
        <?php foreach ($_POST['jawaban'] as $key => $value): ?>
            <input type="hidden" name="jawaban[<?= htmlspecialchars($key) ?>]" value="<?= htmlspecialchars($value) ?>">
        <?php endforeach; ?>
        <input type="hidden" name="konfirmasi" value="1">
    </form>
    <script>
        if (confirm("Anda sudah pernah mengisi kuesioner. Apakah Anda ingin mengganti jawaban yang lama?")) {
            document.getElementById('konfirmasiForm').submit();
        } else {
            alert("Pengisian dibatalkan.");
            window.location.href = "kuesioner.php";
        }
    </script>
    <?php
    exit();
}

$apiUrl = "https://4e9c6350-9a2c-44f5-99cc-ff727cb85a3b-00-2gedz5ywunvy7.janeway.replit.dev/predict";

// Inisialisasi CURL
$ch = curl_init($apiUrl);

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

if ($http_code == 200 && $response) {
    $result = json_decode($response, true);
    $hasil_prediksi = $result['hasil'] ?? null;

    if ($hasil_prediksi) {
        // Simpan/update jawaban_siswa
        if ($jawaban_lama) {
            $kolom_update = "";
            $bind_values = [];
            $bind_types = "";

            for ($i = 1; $i <= 15; $i++) {
                $kolom_update .= "v$i = ?, a$i = ?, k$i = ?, ";
                array_push($bind_values, $data_api["V$i"], $data_api["A$i"], $data_api["K$i"]);
                $bind_types .= "iii";
            }

            $query = "UPDATE jawaban_siswa SET $kolom_update hasil = ? WHERE user_id = ?";
            $bind_values[] = $hasil_prediksi;
            $bind_types .= "s";
            $bind_values[] = $user_id;
            $bind_types .= "i";

            $stmt = mysqli_prepare($conn, $query);
            mysqli_stmt_bind_param($stmt, $bind_types, ...$bind_values);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
        } else {
            // INSERT baru
            $kolom_field = "user_id, ";
            $placeholders = "?, ";
            $bind_values = [$user_id];
            $bind_types = "i";

            for ($i = 1; $i <= 15; $i++) {
                $kolom_field .= "v$i, a$i, k$i, ";
                $placeholders .= "?, ?, ?, ";
                array_push($bind_values, $data_api["V$i"], $data_api["A$i"], $data_api["K$i"]);
                $bind_types .= "iii";
            }

            $kolom_field .= "hasil";
            $placeholders .= "?";
            $bind_values[] = $hasil_prediksi;
            $bind_types .= "s";

            $query = "INSERT INTO jawaban_siswa ($kolom_field) VALUES ($placeholders)";
            $stmt = mysqli_prepare($conn, $query);
            mysqli_stmt_bind_param($stmt, $bind_types, ...$bind_values);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
        }

        // Hapus data lama dari perhitungan_nb
        mysqli_query($conn, "DELETE FROM perhitungan_nb WHERE user_id = $user_id");

        // Simpan ke perhitungan_nb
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
            $result['p']['Visual'], $result['p']['Auditori'], $result['p']['Kinestetik'],
            $result['peh_p']['Visual'], $result['peh_p']['Auditori'], $result['peh_p']['Kinestetik'],
            $result['pembagi_phe'],
            $hasil_prediksi
        );
        $success = mysqli_stmt_execute($stmt_nb);
        mysqli_stmt_close($stmt_nb);

        if (!$success) {
            die("❌ Gagal menyimpan ke perhitungan_nb: " . mysqli_error($conn));
        }

        $_SESSION['hasil'] = $hasil_prediksi;
        header("Location: hasil.php");
        exit();
    } else {
        die("❌ Gagal mendapatkan hasil prediksi dari API (hasil kosong).");
    }
} else {
    die("❌ Gagal memanggil API Flask.<br>Kode HTTP: $http_code.<br>Error: $error<br>Response: $response");
}
?>
