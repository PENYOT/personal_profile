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
    <title>Register</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <header>
        <video id="bg-video" poster="../../../storages/login/luffy.png" autoplay muted loop>
            <source src="../../../storages/login/lufy.mp4" type="video/mp4" />
        </video>
    </header>
    <section>
        <div class="register-box">
            <form action="register_action.php" method="post">
                <h2> Register </h2>
                <div class="input-box">
                    <span class="icon"><ion-icon></ion-icon></span>
                    <input type="text" name="username" required>
                    <label>Username</label>
                </div>
                <div class="input-box">
                    <span class="icon"><ion-icon name="email"></ion-icon></span>
                    <input type="email" name="email" required>
                    <label>Email</label>
                </div>
                <div class="input-box">
                    <span class="icon"><ion-icon name="password"></ion-icon></span>
                    <input type="password" name="password" required>
                    <label>Password</label>
                </div>
                <div class="remember-forgot">
                    <label><input type="checkbox">Remember Me</label>
                    <a href="%">Forgot Password?</a>
                </div>
                <button type="submit">Register</button>
                <div class="register-link">
                    <p>Sudah Punya Akun?<a href="login.php"> Login</a></p>
                </div>
            </form>


        </div
            </section>

        <!-- Option 1: Bootstrap Bundle with Popper -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>

</html>