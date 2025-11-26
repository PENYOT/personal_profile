<?php
include '../../app.php';

// cek request post
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = htmlspecialchars($_POST['username']);
    $email = htmlspecialchars($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // cek apakah email sudah ada
    $qCheck = "SELECT * FROM users WHERE email='$email'";
    $check = mysqli_query($connect, $qCheck);

    if (mysqli_num_rows($check) > 0) {
        echo "
            <script>
                alert('Email sudah terdaftar, silakan gunakan email lain!');
                window.location.href = 'register.php';
            </script>
        ";
        exit;
    }

    // query tambah data
    $qInsert = " INSERT INTO users (username, email, password) VALUES ('$username','$email','$password')";
    $result = mysqli_query($connect, $qInsert) or die(mysqli_error($connect));

    if ($result) {
        echo "
            <script>
                alert('anda berhasil register silahkan login');
                window.location.href = 'login.php';
            </script>
        ";
    } else {
        echo "
            <script>
                alert('Register gagal');
                window.location.href = 'register.php';
            </script>
        ";
    }
}
