<?php
    include '../../app.php';

    // mengecek form yang dikirim apakah dengan name ="tombol" kalau iya maka akan berhasil dilanjut
    if(isset($_POST['tombol'])){
        // escapeString : untuk menghindari inputan anomali dari user
        $job = escapeString($_POST['job']);

        $iconOld = $_FILES ['icon']['tmp_name'];

        // rename file menjadi waktuy setandar internasional 
        $iconNew = time() . ".png";

        
        $storages = "../../../storages/services/";

        if(move_uploaded_file($iconOld, $storages . $iconNew)){
            $qInsert = "INSERT INTO services (job, icon) VALUES ('$job','$iconNew')";

            mysqli_query($connect, $qInsert) or die (mysqli_error($connect));
            echo "
                <script>
                    alert('Data Berhasil Ditambah');
                    window.location.href = '../../pages/services/index.php';
                </script>
            ";

        }else{
            echo "
                <scrdipt>
                    alert('Data Bersahil Ditambah');
                    window.location.href = '../../pages/services/create.php';
                </script>
            ";
        }
    }
?>