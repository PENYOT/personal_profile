<?php
    include '../../app.php';

    // mengecek form yang dikirim apakah dengan name ="tombol" kalau iya maka akan berhasil dilanjut
    if(isset($_POST['tombol'])){
        // escapeString : untuk menghindari inputan anomali dari user
        $title = escapeString($_POST['title']);
        $job = escapeString($_POST['job']);

        $imageOld = $_FILES ['image']['tmp_name'];

        // rename file menjadi waktuy setandar internasional 
        $imageNew = time() . ".png";

        
        $storages = "../../../storages/projects/";

        if(move_uploaded_file($imageOld, $storages . $imageNew)){
            $qInsert = "INSERT INTO projects (title, job, image) VALUES ('$title','$job','$imageNew')";

            mysqli_query($connect, $qInsert) or die (mysqli_error($connect));
            echo "
                <script>
                    alert('Data Berhasil Ditambah');
                    window.location.href = '../../pages/projects/index.php';
                </script>
            ";

        }else{
            echo "
                <scrdipt>
                    alert('Data Bersahil Ditambah');
                    window.location.href = '../../pages/projects/create.php';
                </script>
            ";
        }
    }
?>