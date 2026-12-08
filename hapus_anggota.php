<?php
require_once "auth.php";
require_once "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: data_anggota.php");
    exit;
}

$id = isset($_POST['id']) ? trim($_POST['id']) : "";
if ($id === "" || !ctype_digit($id)) {
    header("Location: data_anggota.php?status=id_tidak_valid");
    exit;
}
$id = (int) $id;


//membuat quer delete
$status = "gagal";
$pesan_db = "";

$query ="DELETE FROM anggota WHERE id = ?";
//menyiapkan statement
$stmt = mysqli_prepare($koneksi, $query);
//mengikat parameter
mysqli_stmt_bind_param($stmt, "i", $id);

//menjalankan query delete
if(mysqli_stmt_execute($stmt)){
    mysqli_stmt_close($stmt);
    header("Location: data_anggota.php");
    exit;
} else {
    die("Gagal menghapus data: " . mysqli_stmt_error($stmt));
}

?>