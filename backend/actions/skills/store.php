<?php
include '../../app.php';

// mengecek form yang dikirim apakah dengan name ="tombol" kalau iya maka akan berhasil dilanjut
if (isset($_POST['tombol'])) {
    // escapeString : untuk menghindari inputan anomali dari user
    $skill = escapeString($_POST['skill']);
    $percent = escapeString((int)$_POST['percent']);

    $qInsert = "INSERT INTO skills (skill, percent) VALUES ('$skill','$percent')";

    if (mysqli_query($connect, $qInsert) or die(mysqli_error($connect))) {
        echo "
            <script>
                alert('Data Berhasil Ditambah');
                window.location.href = '../../pages/skills/index.php';
            </script>
        ";
    } else {
        echo "
            <script>
                alert('Data Bersahil Ditambah');
                window.location.href = '../../pages/skills/create.php';
            </script>
        ";
    }
}
