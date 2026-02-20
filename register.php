<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Page</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>

    <div class="circle circle1"></div>
    <div class="circle circle2"></div>

    <div class="login-container">
        <div class="login-header">
            <h2>Buat Akun Baru</h2>
            <p>Silakan lengkapi data diri Anda</p>
        </div>

        <form action="register_process.php" method="POST">
            <div class="input-group">
                <input type="text" name="fullname" placeholder="Nama Lengkap" required>
                <i class="fas fa-user"></i>
            </div>

            <div class="input-group">
                <input type="email" name="email" placeholder="Email" required>
                <i class="fas fa-envelope"></i>
            </div>

            <div class="input-group">
                <input type="password" name="password" placeholder="Password" required>
                <i class="fas fa-lock"></i>
            </div>

            <div class="input-group">
                <input type="password" name="confirm_password" placeholder="Konfirmasi Password" required>
                <i class="fas fa-check-circle"></i>
            </div>

            <button type="submit" class="btn-login">REGISTER</button>

            <div class="signup-link">
                <p>Sudah punya akun? <a href="index.php">Login disini</a></p>
            </div>
        </form>
    </div>

</body>

</html>