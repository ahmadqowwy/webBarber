<?php
session_start();
require "../koneksi.php";

$status = null;

if (isset($_POST['loginbtn'])) {

    $username = htmlspecialchars($_POST['username'] ?? '');
    $password = htmlspecialchars($_POST['password'] ?? '');

    $query = mysqli_query($conn, "SELECT * FROM admin WHERE username='$username' AND password='$password'");

    if (mysqli_num_rows($query) > 0) {
        $_SESSION['login'] = true;
        $status = 1;
    } else {
        $status = 0;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<style>
.main{
    height: 100vh;
}
.login-box{
    width: 500px;
    border-radius: 10px;
}
</style>

<body>
<div class="main d-flex justify-content-center align-items-center">
    <div class="login-box p-5 shadow">

        <form method="post">
            <div class="mb-3">
                <label>Username</label>
                <input type="text" class="form-control" name="username">
            </div>

            <div class="mb-3">
                <label>Password</label>
                <input type="password" class="form-control" name="password">
            </div>

            <button type="submit" name="loginbtn" class="btn btn-primary w-100">
                Login
            </button>
        </form>

        <!-- HASIL 1 / 0 -->
        <?php if ($status !== null): ?>
            <div class="mt-3 text-center">
                <p>
                    <?php echo $status; ?> 
                    (<?php echo $status == 1 ? "Login Berhasil" : "Login Gagal"; ?>)
                </p>
            </div>
        <?php endif; ?>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>