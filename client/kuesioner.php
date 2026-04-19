<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];
$siswa_query = mysqli_query($conn, "SELECT * FROM user WHERE username = '$username'");
$siswa_data = mysqli_fetch_assoc($siswa_query);

if (!$siswa_data) {
    die("❌ Data siswa tidak ditemukan.");
}

$user_id = $siswa_data['user_id'];

// Ambil pertanyaan
$query = mysqli_query($conn, "SELECT * FROM pertanyaan ORDER BY id ASC");
$pertanyaan = mysqli_fetch_all($query, MYSQLI_ASSOC);

// Cek apakah user sudah pernah isi
$jawaban_siswa_query = mysqli_query($conn, "SELECT * FROM jawaban_siswa WHERE user_id = '$user_id'");
$jawaban_siswa_data = mysqli_fetch_assoc($jawaban_siswa_query);

// Jika pernah isi dan belum klik edit
if ($jawaban_siswa_data && !isset($_GET['edit'])) {
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kuesioner Gaya Belajar</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 min-h-screen flex items-center justify-center">
    <div class="text-center p-8 bg-white shadow-2xl rounded-3xl max-w-lg">
        <h1 class="text-3xl font-bold text-slate-800 mb-6">📋 Kuesioner sudah diisi</h1>
        <p class="text-slate-600 mb-6">Anda sudah pernah mengisi kuesioner sebelumnya. Ingin mengisi ulang?</p>

        <div class="flex flex-col gap-4">
            <a href="?edit=true" class="bg-yellow-500 hover:bg-yellow-600 text-white font-semibold py-3 rounded-xl shadow">✏️ Ganti Jawaban</a>
            <a href="hasil.php" class="bg-green-600 hover:bg-green-700 text-white font-semibold py-3 rounded-xl shadow">✅ Lihat Hasil</a>
            <a href="index.php" class="bg-gray-300 hover:bg-gray-400 text-slate-800 font-semibold py-3 rounded-xl shadow">🔙 Kembali</a>
        </div>
    </div>
</body>
</html>
<?php
exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kuesioner Gaya Belajar</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 min-h-screen">
<div class="container mx-auto px-4 py-10">
    <h1 class="text-3xl font-bold text-center text-slate-700 mb-8">📝 Kuesioner Gaya Belajar</h1>

    <form action="proses.php" method="post" class="max-w-3xl mx-auto bg-white p-8 rounded-3xl shadow-xl space-y-8">
        <input type="hidden" name="user_id" value="<?= $user_id ?>">

        <?php foreach ($pertanyaan as $index => $item): ?>
        <div class="mb-6">
            <p class="mb-3 font-semibold text-slate-700"><?= ($index + 1) ?>. <?= htmlspecialchars($item['isi_pertanyaan']) ?></p>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <?php 
                $opsi = [
                    0 => 'Tidak Pernah',
                    1 => 'Kadang',
                    2 => 'Sering',
                    3 => 'Selalu'
                ];
                foreach ($opsi as $value => $label): ?>
                <label class="flex items-center space-x-2 p-2 border border-slate-300 rounded-xl hover:bg-blue-50 transition">
                    <input 
                        type="radio" 
                        name="jawaban[<?= htmlspecialchars(strtoupper($item['kode_pertanyaan'])) ?>]" 
                        value="<?= $value ?>" 
                        required
                    >
                    <span><?= $label ?></span>
                </label>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endforeach; ?>

        <div class="mt-10 flex flex-col md:flex-row justify-between gap-4">
            <a href="index.php" class="w-full md:w-auto text-center bg-gray-300 hover:bg-gray-400 text-slate-800 font-semibold py-3 px-6 rounded-xl shadow-md">
                🔙 Kembali
            </a>
            <button type="submit" class="w-full md:w-auto bg-blue-600 hover:bg-blue-700 text-white py-3 px-6 rounded-xl font-bold shadow-lg">
                🔍 Lihat Hasil
            </button>
        </div>
    </form>
</div>

</body>
</html>
