<?php
// untui memulai sesi $_session
session_start();
// menghapus sama variabel sesi, artinya semua data yang ada di $_session akan dihapus
session_unset();
// menghancurkan sesi sepenuhnya dan sesi akan dihapus dari server
session_destroy();

echo "
        <script>
            alert('Anda berhasil logout');
            window.location.href = 'login.php'; // ubah sesuai lokasi login.php
        </script>
    ";
