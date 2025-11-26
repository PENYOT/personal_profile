<?php
    include '../../app.php';
    include './show.php';

    // mengecek form yang dikirim apakah dengan name ="tombol" kalau iya maka akan berhasil dilanjut
    if(isset($_POST['tombol'])){
        // escapeString : untuk menghindari inputan anomali dari user
        $name = escapeString($_POST['name']);
        $born = escapeString($_POST['born']);
        $address = escapeString($_POST['address']);
        $zip_code = escapeString($_POST['zip_code']);
        $email = escapeString($_POST['email']); 
        $phone = escapeString($_POST['phone']);
        $total_project = escapeString($_POST['total_project']);
        $work = escapeString($_POST['work']);

        $imageNew = $about->image;
        $storages = "../../../storages/abouts/";

            // cek apkah user mengupload gambar baru
        if(!empty($_FILES['image']['tmp_name'])){
            $imageOld = $_FILES['image']['tmp_name'];
            $imageNew = time() . '.png';

            // hapus gambar lama jika ada 
            if(!empty($about->image) && file_exists($storages . $about->image)){
                unlink($storages . $about->image);
            }

            // simpan gambar baru
            move_uploaded_file($imageOld,$storages . $imageNew);

        }

        $qUpdate = "UPDATE abouts SET name='$name', born='$born', address='$address', zip_code='$zip_code', email='$email', phone='$phone', total_project='$total_project', work='$work', image='$imageNew' WHERE id='$about->id'";
       
       
        $result = mysqli_query($connect,$qUpdate) or die(mysqli_error($connect));
        if($result){        
                echo "
                    <script>
                        alert('Data Berhasil Diubah');
                        window.location.href = '../../pages/abouts/index.php';
                    </script>}
                ";

            }else{
                echo "
                    <script>
                        alert('Data Gagal Diubah');
                        window.location.href = '../../pages/abouts/edit.php';
                    </script>}
                ";
            }
    }
?>