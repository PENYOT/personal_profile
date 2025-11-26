<?php
    include '../../app.php';

    // mengecek form yang dikirim apakah dengan name ="tombol" kalau iya maka akan berhasil dilanjut
    if(isset($_POST['tombol'])){
        // escapeString : untuk menghindari inputan anomali dari user
        $link = escapeString($_POST['link']);

        $iconOld = $_FILES ['icon']['tmp_name'];

        // rename file menjadi waktuy setandar internasional 
        $iconNew = time() . ".png";

        
        $storages = "../../../storages/socmeds/";

        if(move_uploaded_file($iconOld, $storages . $iconNew)){
            $qInsert = "INSERT INTO socmeds (link, icon) VALUES ('$link','$iconNew')";

            mysqli_query($connect, $qInsert) or die (mysqli_error($connect));
            echo "
                <script>
                    alert('Data Berhasil Ditambah');
                    window.location.href = '../../pages/socmeds/index.php';
                </script>
            ";

        }else{
            echo "
                <scrdipt>
                    alert('Data Bersahil Ditambah');
                    window.location.href = '../../pages/socmeds/create.php';
                </script>
            ";
        }
    }
?>