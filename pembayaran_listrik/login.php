<?php
session_start();
if (isset($_SESSION['role'])) {
    if ($_SESSION['role'] == 'admin') {
        header("Location: /pembayaran_listrik/admin/dashboard.php");
    } else {
        header("Location: /pembayaran_listrik/pelanggan/dashboard.php");
    }
    exit;
}

?>
<!DOCTYPE html>
<html>

<head>
    <title>Login Pembayaran Listrik</title>
    <link rel="stylesheet" href="assets/style.css">
</head>

<body class="login-page">
    <div class="login-container">
        <h1 class="smartpay">Pembayaran Listrik</h1>
        <div class="login-box">
            <h2>Login</h2>

            <form method="POST" action="login_proses.php">
                <input type="text" name="username" placeholder="Username" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit">Login</button>
            </form>

            <?php if (isset($_GET['error'])) { ?>
                <div class="error">Username atau Password salah</div>
            <?php } ?>
        </div>
    </div>

</body>

</html>