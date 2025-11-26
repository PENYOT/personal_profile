<?php
    include '../../app.php';
    include './show.php';

    // mengecek form yang dikirim apakah dengan name ="tombol" kalau iya maka akan berhasil dilanjut
    if(isset($_POST['tombol'])){
        // escapeString : untuk menghindari inputan anomali dari user
        $link = escapeString($_POST['link']);

        $iconNew = $socmeds->icon;
        $storages = "../../../storages/socmeds/";

            // cek apkah user mengupload gambar baru
        if(!empty($_FILES['icon']['tmp_name'])){
            $iconOld = $_FILES['icon']['tmp_name'];
            $iconNew = time() . '.png';

            // hapus gambar lama jika ada 
            if(!empty($socmeds->icon) && file_exists($storages . $socmeds->icon)){
                unlink($storages . $socmeds->icon);
            }

            // simpan gambar baru
            move_uploaded_file($iconOld,$storages . $iconNew);

        }

        $qUpdate = "UPDATE socmeds SET link='$link', icon='$iconNew' WHERE id='$socmeds->id'";
       
       
        $result = mysqli_query($connect,$qUpdate) or die(mysqli_error($connect));
        if($result){        
                echo "
                    <script>
                        alert('Data Berhasil Diubah');
                        window.location.href = '../../pages/socmeds/index.php';
                    </script>}
                ";

            }else{
                echo "
                    <script>
                        alert('Data Gagal Diubah');
                        window.location.href = '../../pages/socmeds/edit.php';
                    </script>}
                ";
            }
    }
?>