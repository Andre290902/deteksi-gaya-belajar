const mysql = require("mysql2");

const db = mysql.createConnection({
  host: "localhost",
  user: "root",
  password: "", // kosongin kalau pakai XAMPP
  database: "gaya_belajar"
});

db.connect((err) => {
  if (err) {
    console.error("Koneksi ke MySQL gagal:", err);
  } else {
    console.log("Terhubung ke database MySQL!");
  }
});

module.exports = db;
