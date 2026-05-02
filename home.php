<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login_rentan.php");
    exit();
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Dashboard</title>
    <style>
        body {
            font-family: Arial;
            max-width: 400px;
            margin: 50px auto;
            text-align: center;
        }

        .success {
            background: #d4edda;
            padding: 20px;
            border-radius: 5px;
        }

        .logout {
            color: red;
        }
    </style>
</head>

<body>
    <div class="success">
        <h2> Login Berhasil!</h2>
        <p>Selamat datang, <strong><?php echo $_SESSION['username']; ?></strong></p>
    </div>
    <p><a href="login_rentan.php">⬅ Kembali ke Login Rentan</a></p>
    <p><a href="login_aman.php">⬅ Kembali ke Login Aman</a></p>
    <p><a href="logout.php" class="logout">Logout</a></p>
</body>

</html>