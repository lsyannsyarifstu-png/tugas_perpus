<?php
session_start();
if (isset($_SESSION["user_id"])) {
    header("Location: data_anggota.php");
    exit;
}

$error = isset($_SESSION["login_error"]) ? $_SESSION["login_error"] : "";
unset($_SESSION["login_error"]);

$status = isset($_GET["status"]) ? $_GET["status"] : "";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>
    <h1>Login</h1>
    <?php if ($error) { ?>
        <p><?= htmlspecialchars($error); ?></p>
    <?php } elseif ($status === "logout") { ?>
        <p>Anda telah berhasil logout.</p>
    <?php } elseif ($status === "harus login") { ?>
        <p>Silakan login terlebih dahulu.</p>
    <?php } ?>

    <form action="proses_login.php" method="POST">
        <label>Username</label><br>
        <input type="text" name="username" maxlength="50" required>
        <br><br>

        <label>Password</label><br>
        <input type="password" name="password" maxlength="100" required>
        <br><br>

        <button type="submit" name="login">Login</button>
    </form>
</body>
</html>