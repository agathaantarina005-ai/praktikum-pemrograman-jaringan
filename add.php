<?php
$password ="223611244"; //variabel yang menampung text deskripsi
$hash = password_hash($password, PASSWORD_DEFAULT);//proses enkripsi password
echo $hash; //menampilkan hasil enkripsi dihalaman browser

?>
https://