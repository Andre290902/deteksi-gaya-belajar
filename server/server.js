const express = require("express");
const cors = require("cors");
const bodyParser = require("body-parser");
const db = require("./db");
const axios = require("axios");

const app = express();
app.use(cors());
app.use(bodyParser.json());

const PORT = 3000;

//  1. Simpan data siswa dari identitas.php
app.post("/siswa", (req, res) => {
  const { nama, nis, kelas, jenis_kelamin } = req.body;
  const insert = `INSERT INTO siswa (nama, nis, kelas, jenis_kelamin) VALUES (?, ?, ?, ?)`;

  db.query(insert, [nama, nis, kelas, jenis_kelamin], (err, result) => {
    if (err) return res.status(500).json({ error: "Gagal simpan data siswa" });
    res.json({ id: result.insertId });
  });
});

// 2. Simpan jawaban + prediksi gaya belajar
app.post("/jawaban", async (req, res) => {
  const { nama, nis, kelas, jenis_kelamin, jawaban } = req.body;

  // Simpan ke tabel siswa
  const insertSiswa = `INSERT INTO siswa (nama, nis, kelas, jenis_kelamin) VALUES (?, ?, ?, ?)`;
  db.query(insertSiswa, [nama, nis, kelas, jenis_kelamin], async (err, result) => {
    if (err) return res.status(500).json({ error: "Gagal simpan siswa" });

    const id_siswa = result.insertId;

    // Simpan jawaban
    const keys = Object.keys(jawaban);
    const insertJawaban = `INSERT INTO jawaban (id_siswa, ${keys.join(", ")}) VALUES (?, ${keys.map(() => "?").join(", ")})`;
    db.query(insertJawaban, [id_siswa, ...keys.map(k => jawaban[k])]);

    // Kirim ke model Flask
    try {
      const flaskRes = await axios.post("http://localhost:5000/predict", { jawaban });
      const hasil = flaskRes.data.hasil;

      // Simpan hasil ke tabel siswa
      db.query(`UPDATE siswa SET hasil = ? WHERE id = ?`, [hasil, id_siswa]);

      res.json({ id: id_siswa, gaya_belajar: hasil });
    } catch (e) {
      return res.status(500).json({ error: "Gagal menghubungi model" });
    }
  });
});

//  3. Ambil semua data siswa
app.get("/siswa", (req, res) => {
  db.query("SELECT * FROM siswa", (err, result) => {
    if (err) return res.status(500).json({ error: "Gagal ambil data siswa" });
    res.json(result);
  });
});

// 4. Ambil semua pertanyaan (urut V1–V15, A1–A15, K1–K15)
app.get("/pertanyaan", (req, res) => {
  db.query(`
    SELECT * FROM pertanyaan 
    ORDER BY LEFT(kode, 1), CAST(SUBSTRING(kode, 2) AS UNSIGNED)
  `, (err, result) => {
    if (err) return res.status(500).json({ error: "Gagal ambil pertanyaan" });
    res.json(result);
  });
});

// 5. Update teks pertanyaan
app.put("/pertanyaan/:kode", (req, res) => {
  const { kode } = req.params;
  const { teks } = req.body;

  db.query("UPDATE pertanyaan SET teks = ? WHERE kode = ?", [teks, kode], (err) => {
    if (err) return res.status(500).json({ error: "Gagal update pertanyaan" });
    res.json({ success: true });
  });
});

//  Start server
app.listen(PORT, () => {
  console.log(` Backend jalan di http://localhost:${PORT}`);
});
//  6. Update data siswa
app.put("/siswa/:id", (req, res) => {
  const { id } = req.params;
  const { nama, nis, kelas, jenis_kelamin, hasil } = req.body;

  const update = `
    UPDATE siswa SET 
      nama = ?, 
      nis = ?, 
      kelas = ?, 
      jenis_kelamin = ?, 
      hasil = ?
    WHERE id = ?
  `;

  db.query(update, [nama, nis, kelas, jenis_kelamin, hasil, id], (err, result) => {
    if (err) return res.status(500).json({ error: "Gagal update data siswa" });
    res.json({ success: true });
  });
});
// ✅ 7. Hapus data siswa berdasarkan ID
app.delete("/siswa/:id", (req, res) => {
  const { id } = req.params;

  // Pertama hapus jawaban yang terhubung dengan siswa (jika ada relasi)
  db.query("DELETE FROM jawaban WHERE id_siswa = ?", [id], (err) => {
    if (err) return res.status(500).json({ error: "Gagal hapus jawaban siswa" });

    // Kemudian hapus siswa-nya
    db.query("DELETE FROM siswa WHERE id = ?", [id], (err2) => {
      if (err2) return res.status(500).json({ error: "Gagal hapus data siswa" });
      res.json({ success: true });
    });
  });
});
