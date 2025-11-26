<?php
    include '../../app.php';
    include './show.php';

    // mengecek form yang dikirim apakah dengan name ="tombol" kalau iya maka akan berhasil dilanjut
    if(isset($_POST['tombol'])){
        // escapeString : untuk menghindari inputan anomali dari user
        $job = escapeString($_POST['job']);

        $iconNew = $services->icon;
        $storages = "../../../storages/services/";

            // cek apkah user mengupload gambar baru
        if(!empty($_FILES['icon']['tmp_name'])){
            $iconOld = $_FILES['icon']['tmp_name'];
            $iconNew = time() . '.png';

            // hapus gambar lama jika ada 
            if(!empty($services->icon) && file_exists($storages . $services->icon)){
                unlink($storages . $services->icon);
            }

            // simpan gambar baru
            move_uploaded_file($iconOld,$storages . $iconNew);

        }

        $qUpdate = "UPDATE services SET job='$job', icon='$iconNew' WHERE id='$services->id'";
       
       
        $result = mysqli_query($connect,$qUpdate) or die(mysqli_error($connect));
        if($result){        
                echo "
                    <script>
                        alert('Data Berhasil Diubah');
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
    }
?>