<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>

    <div class="circle circle1"></div>
    <div class="circle circle2"></div>

    <div class="login-container">
        <div class="login-header">
            <h2>Selamat Datang</h2>
            <p>Silakan login ke akun Anda</p>
        </div>

        <form action="index_process.php" method="POST">
            <div class="input-group">
                <input type="text" name="email" placeholder="Email" required>
                <i class="fas fa-user"></i>
            </div>

            <div class="input-group">
                <input type="password" name="password" placeholder="Password" required>
                <i class="fas fa-lock"></i>
            </div>

            <div class="forgot-pass">
                <a href="#">Lupa Password?</a>
            </div>

            <button type="submit" class="btn-login">LOGIN</button>

            <div class="signup-link">
                <p>Belum punya akun? <a href="register.php">Daftar sekarang</a></p>
            </div>
        </form>
    </div>

</body>

</html>