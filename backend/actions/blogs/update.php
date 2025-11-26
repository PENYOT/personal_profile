<?php
    include '../../app.php';
    include './show.php';

    // mengecek form yang dikirim apakah dengan name ="tombol" kalau iya maka akan berhasil dilanjut
    if(isset($_POST['tombol'])){
        // escapeString : untuk menghindari inputan anomali dari user
        $date = escapeString($_POST['date']);
        $author = escapeString($_POST['author']);
        $tittle = escapeString($_POST['tittle']);
        $description = escapeString($_POST['description']);

        $imageNew = $blogs->image;
        $storages = "../../../storages/blogs/";

            // cek apkah user mengupload gambar baru
        if(!empty($_FILES['image']['tmp_name'])){
            $imageOld = $_FILES['image']['tmp_name'];
            $imageNew = time() . '.png';

            // hapus gambar lama jika ada 
            if(!empty($blogs->image) && file_exists($storages . $blogs->image)){
                unlink($storages . $blogs->image);
            }

            // simpan gambar baru
            move_uploaded_file($imageOld,$storages . $imageNew);

        }

        $qUpdate = "UPDATE blogs SET date='$date', author='$author', tittle='$tittle', description='$description', image='$imageNew' WHERE id='$blogs->id'";
       
       
        $result = mysqli_query($connect,$qUpdate) or die(mysqli_error($connect));
        if($result){        
                echo "
                    <script>
                        alert('Data Berhasil Diubah');
                        window.location.href = '../../pages/blogs/index.php';
                    </script>}
                ";

            }else{
                echo "
                    <script>
                        alert('Data Gagal Diubah');
                        window.location.href = '../../pages/blogs/edit.php';
                    </script>}
                ";
            }
    }
?>