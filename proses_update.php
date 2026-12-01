<?php
require_once "koneksi.php";

// Hanya boleh lewat pengiriman form (POST)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: data.php");
    exit;
}

// 1. Ambil data + trim (pakai ?? supaya tidak muncul warning jika field tidak terkirim)
$id            = (int) ($_POST['id'] ?? 0);
$no_anggota    = trim($_POST['no_anggota'] ?? "");
$nama_lengkap  = trim($_POST['nama_lengkap'] ?? "");
$email         = trim($_POST['email'] ?? "");
$no_hp         = trim($_POST['no_hp'] ?? "");
$jenis_anggota = trim($_POST['jenis_anggota'] ?? "");
$alamat        = trim($_POST['alamat'] ?? "");

// 2. Validasi
$errors = [];
$daftar_jenis = ["Mahasiswa", "Dosen", "Tenaga Kependidikan"];

if ($id <= 0) {
    $errors[] = "ID anggota tidak valid.";
}

if ($no_anggota === "") {
    $errors[] = "Nomor anggota tidak boleh kosong.";
} elseif (!ctype_digit($no_anggota)) {
    $errors[] = "Nomor anggota hanya boleh berisi angka.";
} elseif (strlen($no_anggota) > 15) {
    $errors[] = "Nomor anggota maksimal 15 digit.";
}

if ($nama_lengkap === "") {
    $errors[] = "Nama lengkap tidak boleh kosong.";
} elseif (mb_strlen($nama_lengkap) > 100) {
    $errors[] = "Nama lengkap maksimal 100 karakter.";
}

if ($email === "") {
    $errors[] = "Email tidak boleh kosong.";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Format email tidak valid.";
} elseif (strlen($email) > 100) {
    $errors[] = "Email maksimal 100 karakter.";
}

if ($no_hp === "") {
    $errors[] = "Nomor HP tidak boleh kosong.";
} elseif (!ctype_digit($no_hp)) {
    $errors[] = "Nomor HP hanya boleh berisi angka.";
} elseif (strlen($no_hp) < 10 || strlen($no_hp) > 13) {
    $errors[] = "Nomor HP harus 10 sampai 13 digit.";
}

if ($jenis_anggota === "") {
    $errors[] = "Jenis anggota wajib dipilih.";
} elseif (!in_array($jenis_anggota, $daftar_jenis, true)) {
    $errors[] = "Jenis anggota tidak valid.";
}

if ($alamat === "") {
    $errors[] = "Alamat tidak boleh kosong.";
}

// 3. Update ke database (hanya jika tidak ada error)
$pesan_db = "";

if (empty($errors)) {
    $query = "UPDATE anggota
              SET no_anggota = ?, nama_lengkap = ?, email = ?, no_hp = ?, jenis_anggota = ?, alamat = ?
              WHERE id = ?";
    $stmt = mysqli_prepare($koneksi, $query);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "ssssssi", $no_anggota, $nama_lengkap, $email, $no_hp, $jenis_anggota, $alamat, $id);

        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            mysqli_close($koneksi);
            header("Location: data.php?status=sukses");
            exit;
        }
        $pesan_db = mysqli_stmt_error($stmt);
        mysqli_stmt_close($stmt);
    } else {
        $pesan_db = mysqli_error($koneksi);
    }
    mysqli_close($koneksi);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Hasil Perubahan Data</title>
<style>
    body { font-family: Arial, sans-serif; margin: 40px; }
    h1 { color: #1f3864; }
    .gagal { background: #fdecea; border-left: 5px solid #c0392b;
             padding: 10px; }
</style>
</head>
<body>
<?php if (!empty($errors)) { ?>

    <h1>Data Tidak Valid</h1>
    <p class="gagal">Data belum dapat diperbarui. Perbaiki kesalahan:</p>
    <ul>
        <?php foreach ($errors as $pesan) { ?>
            <li><?php echo htmlspecialchars($pesan); ?></li>
        <?php } ?>
    </ul>

<?php } else { ?>

    <h1>Data Gagal Diperbarui</h1>
    <p class="gagal">Terjadi kesalahan saat memperbarui data ke database.</p>
    <p>Pesan dari MySQL: <?php echo htmlspecialchars($pesan_db); ?></p>

<?php } ?>

    <p><a href="javascript:history.back()">Kembali dan perbaiki data</a></p>
</body>
</html>