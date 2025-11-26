<?php
    include '../../app.php';
    include './show.php';

    // mengecek form yang dikirim apakah dengan name ="tombol" kalau iya maka akan berhasil dilanjut
    if(isset($_POST['tombol'])){
        // escapeString : untuk menghindari inputan anomali dari user
        $title = escapeString($_POST['title']);
        $job = escapeString($_POST['job']);

        $imageNew = $projects->image;
        $storages = "../../../storages/projects/";

            // cek apkah user mengupload gambar baru
        if(!empty($_FILES['image']['tmp_name'])){
            $imageOld = $_FILES['image']['tmp_name'];
            $imageNew = time() . '.png';

            // hapus gambar lama jika ada 
            if(!empty($projects->image) && file_exists($storages . $projects->image)){
                unlink($storages . $projects->image);
            }

            // simpan gambar baru
            move_uploaded_file($imageOld,$storages . $imageNew);

        }

        $qUpdate = "UPDATE projects SET title='$title', job='$job', image='$imageNew' WHERE id='$projects->id'";
       
       
        $result = mysqli_query($connect,$qUpdate) or die(mysqli_error($connect));
        if($result){        
                echo "
                    <script>
                        alert('Data Berhasil Diubah');
                        window.location.href = '../../pages/projects/index.php';
                    </script>}
                ";

            }else{
                echo "
                    <script>
                        alert('Data Gagal Diubah');
                        window.location.href = '../../pages/projects/edit.php';
                    </script>}
                ";
            }
    }
?>