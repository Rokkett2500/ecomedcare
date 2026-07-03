<?php
$noLogin = 1;
include('_config.php');



$sql = "insert into request

(

request_instansi, 

request_kontak, 

request_keterangan, 

request_status

) 

values

(

'" . $_POST['request_instansi'] . "',

'" . $_POST['request_kontak'] . "',

'" . $_POST['request_keterangan'] . "',

'belum'

)";



$conn->query($sql);



$sql2 = "insert into notifikasi

(

notifikasi_keterangan,

notifikasi_tipe,

notifikasi_dibaca

)

values

(

'Ada pesanan layanan baru.',

'admin',

'n'

)

";

$conn->query($sql2);



header('location:main_request.php');