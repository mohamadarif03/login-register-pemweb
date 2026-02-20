<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proses Login</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>

    <div class="circle circle1"></div>
    <div class="circle circle2"></div>

    <div class="login-container">
        <div class="login-header">
            <h2>Status Login</h2>
        </div>

        <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $email = htmlspecialchars($_POST['email']);
            $password = htmlspecialchars($_POST['password']);

            echo "<div style='background: rgba(255,255,255,0.2); padding: 20px; border-radius: 10px; margin-bottom: 20px; color: #fff; text-align: center;'>";
            echo "<h3 style='margin-bottom: 10px;'>Login Berhasil!</h3>";
            echo "<p>Email: <strong>" . $email . "</strong></p>";
            echo "<p>Password: <strong>" . $password . "</strong></p>";
            echo "</div>";
        } else {
            echo "<div style='color: white; text-align: center;'>Akses tidak valid.</div>";
        }
        ?>

        <a href="index.php" class="btn-login" style="display: block; text-align: center; text-decoration: none; margin-top: 20px;">Kembali ke Login</a>
    </div>

</body>

</html>