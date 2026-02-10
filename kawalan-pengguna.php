<?php
// tarikh terakhir undi
$tarikh = "2026-03-01 00:00:00";

// hanya pendaftar sahaja boleh log in
if(empty($_SESSION['jenis_pengguna']) || $_SESSION['jenis_pengguna'] != "pengundi"){
    die("<script>alert('Sila login sebagai pengundi untuk akses.'); 
    window.location.href='logout.php';</script>");
}

//Check tarikh untuk membuat undian sudah tamat atau belum
if (strtotime(date("Y-m-d H:i:s")) > strtotime($tarikh)) {
    echo "<script>alert('Maaf, tempoh undian telah tamat!'); window.location.href='index.php';</script>";
        exit;
}

?>