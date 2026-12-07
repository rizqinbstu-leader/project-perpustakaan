<?php
/*
 Nama  : Rizqi Noor Barokah
 Kelas : TI-2A
 NIM   : 250202028
*/

require_once "auth.php";
require_once "koneksi.php";

$sql = "SELECT * FROM anggota";
$hasil = mysqli_query($koneksi, $sql);
$jumlah = mysqli_num_rows($hasil);

// echo $jumlah;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data PHP</title>
    <style>
        h1 { color: #1f3864; }

        table {
            border-collapse: collapse;
        }

        th {
            padding: 12px;
            text-align: center;
            border: 1px solid black;
        }

        tr,
        td {
            padding: 12px;
            border: 1px solid black;
            text-align: left;
        }

        .inline {
            display: inline;
        }

        .tombol a {
            text-decoration: none;
            color: black;
        }
    </style>
</head>
<body>
    <h1>Data Anggota Perpustakaan</h1>

    <button><a href="form_anggota.php">Tambah Anggota</a></button>
    <br><br>

    <table>
        <tr> 
            <th>No</th><th>No Anggota</th><th>Nama Lengkap</th><th>Email</th><th>Nomor Hp</th><th>Jenis Anggota</th><th>Alamat</th><th>Aksi</th>
        </tr>
        <?php $no = 1; while ($baris = mysqli_fetch_array($hasil)) { ?>
        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo htmlspecialchars($baris["no_anggota"]); ?></td>
            <td><?php echo htmlspecialchars($baris["nama_lengkap"]); ?></td>
            <td><?php echo htmlspecialchars($baris["email"]); ?></td>
            <td><?php echo htmlspecialchars($baris["no_hp"]); ?></td>
            <td><?php echo htmlspecialchars($baris["jenis_anggota"]); ?></td>
            <td><?php echo htmlspecialchars($baris["alamat"]); ?></td>

            <td>
                <a href="detail.php?id=<?php echo (int) $baris["id"]; ?>">Detail</a>

                <a href="edit_anggota.php?id=<?php echo (int) $baris["id"]; ?>">Edit</a>

                <form action="hapus_anggota.php" class="inline" method="post" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                    <input type="hidden" name="id" value="<?php echo (int) $baris["id"]; ?>">
                    <button type="submit">Hapus</button>
                </form>
            </td>
        </tr>
        <?php } ?>
    </table><br>
    <?php mysqli_free_result($hasil); ?>
    
    <button><a href="logout.php">Logout</a></button>
</body>
</html>