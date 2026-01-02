<?php
$cnn = mysqli_connect('localhost','root','');

if(!$cnn){
    die("Koneksi Gagal");
}else{
    echo "Koneksi Berhasil<br/>";
}

mysqli_select_db($cnn,"db_kampus");

$nim = "10101111";
$nama = "Bona Boni";
$alamat = "Jl. Tukad Pakerisan No. 97";
$telp = "087655333333";

$sql = "INSERT INTO mahasiswa (nim,nama,alamat,telp)
        VALUES ('$nim','$nama','$alamat','$telp')";

$hasil = mysqli_query($cnn, $sql);

if($hasil){
    echo "Data BERHASIL Disimpan <br/>";
}else{
    echo "Data GAGAL Disimpan <br/>";
}
?>
