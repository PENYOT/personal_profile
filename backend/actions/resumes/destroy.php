<?php
    // Memenggil file koneksi
    include '../../app.php';
    include 'show.php';

    // hapus data
    $qDelete = "DELETE FROM resumes WHERE id = '$resumes->id'";
    $result = mysqli_query($connect,$qDelete) or die(mysqli_error($connect));
        
    if($result){
          echo "
                <script>
                    alert('Data Berhasil Dihapus');
                    window.location.href = '../../pages/resumes/index.php';
                </script>}
            ";

        }else{
            echo "
                <script>
                    alert('Data Gagal Dihapus');
                    window.location.href = '../../pages/resumes/index.php';
                </script>}
            ";
         }

?>