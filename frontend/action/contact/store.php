<?php
    include '../../../config/connection.php';
    include '../../../config/escapeString.php';

    // mengecek form yang dikirim apakah dengan name ="tombol" kalau iya maka akan berhasil dilanjut
    if(isset($_POST['tombol'])){
        // escapeString : untuk menghindari inputan anomali dari user
        $nama = escapeString($_POST['name']);
        $email = escapeString($_POST['email']);
        $subject = escapeString($_POST['subject']);
        $message = escapeString($_POST['message']);

        $qInsert = "INSERT INTO contacs (nama, email, subject, message) VALUES ('$nama','$email','$subject','$message')";

        if (mysqli_query($connect, $qInsert) or die (mysqli_error($connect))){
            echo "
                <script>
                    alert('Data Berhasil Ditambah');
                    window.location.href = '../../pages/index.php';
                </script>
            ";

        }else{
            echo "
                <scrdipt>
                    alert('Data Bersahil Ditambah');
                    window.location.href = '../../pages/create.php';
                </script>
            ";
        }
    }
?>