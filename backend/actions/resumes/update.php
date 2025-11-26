<?php
    include '../../app.php';
    include './show.php';

    // mengecek form yang dikirim apakah dengan name ="tombol" kalau iya maka akan berhasil dilanjut
    if(isset($_POST['tombol'])){
        // escapeString : untuk menghindari inputan anomali dari user
        $date = escapeString($_POST['date']);
        $job = escapeString($_POST['job']);
        $place = escapeString($_POST['place']);
        $description = escapeString($_POST['description']);

        }

        $qUpdate = "UPDATE resumes SET date='$date', job='$job', place='$place', description='$description' WHERE id='$resumes->id'";
       
       
        $result = mysqli_query($connect,$qUpdate) or die(mysqli_error($connect));
        if($result){        
                echo "
                    <script>
                        alert('Data Berhasil Diubah');
                        window.location.href = '../../pages/resumes/index.php';
                    </script>}
                ";

            }else{
                echo "
                    <script>
                        alert('Data Gagal Diubah');
                        window.location.href = '../../pages/resumes/edit.php';
                    </script>}
                ";
            }
?>