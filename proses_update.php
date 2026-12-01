<?php
require_once "koneksi.php";

// Hanya terima request POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Akses tidak valid.");
}

// Ambil data dari form
$id            = (int) $_POST['id'];
$no_anggota    = trim($_POST['no_anggota']);
$nama_lengkap  = trim($_POST['nama_lengkap']);
$email         = trim($_POST['email']);
$no_hp         = trim($_POST['no_hp']);
$jenis_anggota = $_POST['jenis_anggota'];
$alamat        = trim($_POST['alamat']);

// Validasi sederhana
if ($id <= 0 || $no_anggota === "" || $nama_lengkap === "" || $jenis_anggota === "") {
    die("Data wajib belum lengkap. <a href='javascript:history.back()'>Kembali</a>");
}

// Query update (prepared statement)
$query = "UPDATE anggota
          SET no_anggota = ?, nama_lengkap = ?, email = ?, no_hp = ?, jenis_anggota = ?, alamat = ?
          WHERE id = ?";
$stmt = mysqli_prepare($koneksi, $query);
mysqli_stmt_bind_param($stmt, "ssssssi", $no_anggota, $nama_lengkap, $email, $no_hp, $jenis_anggota, $alamat, $id
);

if (mysqli_stmt_execute($stmt)) {
    // Berhasil: kembali ke halaman data
    header("Location: data.php?status=sukses");
    exit;
} else {
    echo "Gagal memperbarui data: " . mysqli_error($koneksi);
}

mysqli_stmt_close($stmt);
mysqli_close($koneksi);