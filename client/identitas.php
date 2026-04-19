<?php
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Form Identitas Siswa</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-blue-50 min-h-screen flex justify-center items-center">
  <div class="bg-white p-8 rounded shadow-md w-full max-w-md">
    <h1 class="text-2xl font-bold text-center text-blue-700 mb-6">Form Identitas Siswa</h1>
    <form id="formIdentitas">
      <div class="mb-4">
        <label class="block font-medium mb-1">Nama Lengkap</label>
        <input type="text" id="nama" class="w-full border p-2 rounded" required>
      </div>
      <div class="mb-4">
        <label class="block font-medium mb-1">NIS</label>
        <input type="text" id="nis" class="w-full border p-2 rounded" required>
      </div>
      <div class="mb-4">
        <label class="block font-medium mb-1">Kelas</label>
        <input type="text" id="kelas" class="w-full border p-2 rounded" required>
      </div>
      <div class="mb-4">
        <label class="block font-medium mb-1">Jenis Kelamin</label>
        <select id="jenis_kelamin" class="w-full border p-2 rounded" required>
          <option value="">Pilih</option>
          <option value="L">Laki-laki</option>
          <option value="P">Perempuan</option>
        </select>
      </div>
      <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 w-full">Lanjut ke Kuesioner</button>
    </form>
  </div>

  <script>
    document.getElementById("formIdentitas").addEventListener("submit", async function(e) {
      e.preventDefault();
      const data = {
        nama: document.getElementById("nama").value,
        nis: document.getElementById("nis").value,
        kelas: document.getElementById("kelas").value,
        jenis_kelamin: document.getElementById("jenis_kelamin").value
      };

      try {
        const res = await fetch("http://localhost:3000/siswa", {
          method: "POST",
          headers: { "Content-Type": "application/json" },
          body: JSON.stringify(data)
        });

        const result = await res.json();
        localStorage.setItem("data_siswa", JSON.stringify({ ...data, id: result.id }));

        // Simpan juga ke sessionStorage agar dicek di kuesioner.php
        sessionStorage.setItem("sudah_isi", "true");

        window.location.href = "kuesioner.php";
      } catch (err) {
        alert("❌ Gagal mengirim data. Periksa koneksi server.");
        console.error(err);
      }
    });
  </script>
</body>
</html>
