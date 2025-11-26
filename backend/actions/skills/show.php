<?php

    if(!isset($_GET['id'])){
        echo "
            <script>
                alert('Tidak bisa memilih ID ini');
                window.location.href = '../../pages/skills/index.php';
            </script>
        ";
    }

    $id = $_GET['id'];

    $qSelect = "SELECT * FROM skills WHERE id = '$id'";
    $result = mysqli_query($connect,$qSelect) or die (mysqli_error($connect));

    $skills = $result->fetch_object();
    if(!$skills){
        echo "data tidak ditemukan";
    }

?>