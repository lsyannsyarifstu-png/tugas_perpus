<?php
session_start();
require_once "koneksi.php";
require_once "auth.php";

$status = isset($_GET["status"]) ? $_GET["status"] : "";

$sql = "SELECT id, no_anggota, nama_lengkap, email, no_hp, jenis_anggota, alamat FROM anggota ORDER BY id DESC"; 
$hasil = mysqli_query($koneksi, $sql);

$pesan_db = "";
$jumlah= 0;
if ($hasil) {
    $jumlah= mysqli_num_rows($hasil);
}else {
    $pesan_db = mysqli_error($koneksi);
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        table, td, th {
            border-collapse: collapse;
            font-family: Arial, sans-serif;
            border: 1px solid #160404;
            padding: 5px;
            margin: 10px;
        }
    
    </style>
</head>
<body>
    <h1>Selamat datang <?= htmlspecialchars($_SESSION['username']) ?></h1>
    <h1>Data Anggota Perpustakaan</h1>
    <a href="form_anggota.php">Tambah Data</a>

    <form action="logout.php" method="POST" style="display:inline;"
    onsubmit="return confirm('Yakin ingin Keluar?');">
    <button type="submit">Logout</button>

 </form>
    <table>
        <tr>
            <th>No</th>
            <th>Nomor anggota</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Nomor HP</th>
            <th>Jenis Anggota</th>
            <th>Alamat</th>
            <th>Aksi</th>
        </tr>
        <?php $no = 1; while ($data = mysqli_fetch_assoc($hasil)) {?>
        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo htmlspecialchars($data["no_anggota"]); ?></td>
            <td><?php echo htmlspecialchars($data["nama_lengkap"]); ?></td>
            <td><?php echo htmlspecialchars($data["email"]); ?></td>
            <td><?php echo htmlspecialchars($data["no_hp"]); ?></td>
            <td><?php echo htmlspecialchars($data["jenis_anggota"]); ?></td>
            <td><?php echo htmlspecialchars($data["alamat"]); ?></td>

            <td>
                <a href="edit_anggota.php?id=<?php echo (int) $data["id"]; ?>">Edit</a>

                <form action="hapus_anggota.php" method="post" style="display:inline;" onsubmit= "return confirm('yakin ingin menghapus data ini?');">
                    <input type="hidden" name="id" value="<?php echo (int) $data["id"];?>">
                    <button type="submit">Hapus</button>
                </form>
            </td>
        </tr>
        <?php } ?>
    </table>
    <?php mysqli_free_result($hasil); ?>
</body>
</html>
<?php mysqli_close($koneksi); ?>