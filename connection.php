<?php
// menyambungkan fail php kepada pangkalan data
$pangkalan_data = 'votex2526';
$condb = mysqli_connect( 'localhost', 'root', '12345');
mysqli_select_db($condb, $pangkalan_data);
?>