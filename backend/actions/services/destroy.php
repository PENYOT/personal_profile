<?php
    // Memenggil file koneksi
    include '../../app.php';
    include 'show.php';

    $storages = "../../../storages/services/";

    // hapus gambar jika ada
    if(!empty($services->icon) && file_exists($storages . $services->icon)) {
        unlink($storages . $services->icon);
    }

    // hapus data
    $qDelete = "DELETE FROM services WHERE id = '$services->id'";
    $result = mysqli_query($connect,$qDelete) or die(mysqli_error($connect));
        
    if($result){
          echo "
                <script>
                    alert('Data Berhasil Dihapus');
                    window.location.href = '../../pages/services/index.php';
                </script>}
            ";

        }else{
            echo "
                <script>
                    alert('Data Gagal Diubah');
                    window.location.href = '../../pages/services/edit.php';
                </script>}
            ";
         }

    // if(isset($_GET['id'])){
    //     $id = $_GET['id'];
    //     // query ambil data berdasarkan id
    //     $qSearch = " SELECT * FROM abouts WHERE id='$id'";
    //     $resSearch = mysqli_query($connect, $qSearch) or die(mysqli_error($connect));
    //     $dataLama =mysqli_fetch_object($resSearch);

    //     // pathgambar buat menampung foto lama yang akan di cek dan dihapus 
    //     $pathGambar = "../../../storages/abouts/" . $dataLama->gambar;
    //     // cek jika file gambar ada di folder foto
    //     if(file_exists($pathGambar)){
    //         // hapus file gambar
    //         unlink($pathGambar);
    //     }

    //     $qDelete = "DELETE  FROM abouts WHERE id='$id'";
    //     $resDelete = mysqli_query($connect, $qDelete) or die(mysqli_error($connect));

    //     if($resDelete){
    //         echo"
    //             <script>
    //                 alert('Data Berhasil Dihapus');
    //                 window.location.href = 'index.php';
    //             </script>
    //         ";
    //     }
    // }
?>