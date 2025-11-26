<?php
include '../../app.php';

// untuk memulai session <untuk mengetahui siapa yang sedang login>
session_start();

// cek apakah form dikirim dengan method post
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = htmlspecialchars($_POST['email']);
    $password = htmlspecialchars($_POST['password']);

    // query cek user
    $query = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($connect, $query);

    // num_rows unutk mengecek apakah ada hasil query tadi, kalo ada 1 atau lebih baris yang cocok artinya email terdaftar di database
    if ($result->num_rows > 0) {
        $row = $result->fetch_object();

        // password_verify  
        // untuk mencocokkan $password input dari user, dengan row->password dari database
        // kalo memang cocok password benar maka akan dilanjut untuk login
        if (password_verify($password, $row->password)) {
            // menyimpan informasi dari user ke session, fungsinya untuk sistem/aplikasi tahu siapa yang sedang login
            $_SESSION['email'] = $email;
            $_SESSION['username'] = $row->username;

         echo "
            <script>
                alert('anda berhasil login');
                window.location.href = '../dashboard/index.php';
            </script>
        ";
    } else {
            echo "
            <script>
                alert('Password salah');
                window.location.href = 'login.php';
            </script>
        ";
        }
    }else {
        echo "
                 <script>
                alert('Email salah / Belum Terdaftar');
                window.location.href = 'login.php';
            </script>
        ";
    }
}
