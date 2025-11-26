<?php
session_start();
if (isset($_SESSION['email'])) {
    echo "
    <script>
    alert('Anda harus logout dulu');
    window.location.href = '../dashboard/index.php';
    </script>
    ";
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <header>
        <video id="bg-video" poster="../../../storages/login/luffy.png" autoplay muted loop>
            <source src="../../../storages/login/lufy.mp4" type="video/mp4" />
        </video>
    </header>
    <section>
        <div class="login-box">
            <form action="login_action.php" method="post">
                <h2> Login </h2>
                <div class="input-box">
                    <span class="icon"><ion-icon name="mail"></ion-icon></span>
                    <input type="username" name="Username" required>
                    <label>username</label>
                </div>
                <div class="input-box">
                    <span class="icon"><ion-icon name="lock-closed"></ion-icon></span>
                    <input type="password" name="Password" required>
                    <label>Password</label>
                </div>
                <div class="remember-forgot">
                    <label><input type="checkbox" required>Remember Me</label>
                    <a href="">Forgot Password?</a>
                </div>
                <button type="submit">Login</button>
                <div class="register-link">
                    <p>Belum Punya Akun?<a href="register.php"> Register</a></p>
                </div>
            </form>
        </div
            </section>

        <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
        <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
</body>

</html>