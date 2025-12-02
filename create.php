<?php

$password="223611244";//variabel yang menampung password sebagai text deskripsi

$hash= password_hash($password, PASSWORD_DEFAULT);//proses enskripsi password

echo $hash;//menampilkan hasil enskripsi dihalaman browser