<?php
    include '../../app.php';
    include './show.php';

    // mengecek form yang dikirim apakah dengan name ="tombol" kalau iya maka akan berhasil dilanjut
    if(isset($_POST['tombol'])){
        // escapeString : untuk menghindari inputan anomali dari user
        $nama = escapeString($_POST['nama']);
        $email = escapeString($_POST['email']);
        $subject = escapeString($_POST['subject']);
        $message = escapeString($_POST['message']);

        // $imageNew = $about->image;
        // $storages = "../../../storages/abouts/";

        //     // cek apkah user mengupload gambar baru
        // if(!empty($_FILES['image']['tmp_name'])){
        //     $imageOld = $_FILES['image']['tmp_name'];
        //     $imageNew = time() . '.png';

        //     // hapus gambar lama jika ada 
        //     if(!empty($about->image) && file_exists($storages . $about->image)){
        //         unlink($storages . $about->image);
        //     }

        //     // simpan gambar baru
        //     move_uploaded_file($imageOld,$storages . $imageNew);

        }

        $qUpdate = "UPDATE contacs SET nama='$nama', email='$email', subject='$subject', message='$message' WHERE id='$contacs->id'";
       
       
        $result = mysqli_query($connect,$qUpdate) or die(mysqli_error($connect));
        if($result){        
                echo "
                    <script>
                        alert('Data Berhasil Diubah');
                        window.location.href = '../../pages/contacs/index.php';
                    </script>}
                ";

            }else{
                echo "
                    <script>
                        alert('Data Gagal Diubah');
                        window.location.href = '../../pages/contacs/edit.php';
                    </script>}
                ";
            }
    
?>