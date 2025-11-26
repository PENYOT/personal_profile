<?php
    include '../../app.php';

    // mengecek form yang dikirim apakah dengan name ="tombol" kalau iya maka akan berhasil dilanjut
    if(isset($_POST['tombol'])){
        // escapeString : untuk menghindari inputan anomali dari user
        $date = escapeString($_POST['date']);
        $job = escapeString($_POST['job']);
        $place = escapeString($_POST['place']);
        $description = escapeString($_POST['description']);

        $qInsert = "INSERT INTO resumes (date, job, place, description) VALUES ('$date','$job','$place','$description')";

        if(mysqli_query($connect, $qInsert) or die (mysqli_error($connect))){
            echo "
                <script>
                    alert('Data Berhasil Ditambah');
                    window.location.href = '../../pages/resumes/index.php';
                </script>
            ";

        }else{
            echo "
                <scrdipt>
                    alert('Data Bersahil Ditambah');
                    window.location.href = '../../pages/resumes/create.php';
                </script>
            ";
        }
    }
?>