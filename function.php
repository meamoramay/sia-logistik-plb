<?php
session_start();

$conn = mysqli_connect("localhost", "root", "", "sia_logistik");


if(isset($_POST['addbarang'])){
    $idmasuk = $_POST['idmasuk'];
    $idbarang = $_POST['idbarang'];
    $namabarang = $_POST['namabarang'];
    $kategori = $_POST['kategori'];
    $tanggalmasuk = $_POST['tanggalmasuk'];
    $kuantitas = $_POST['kuantitas'];
    $deskripsi = $_POST['deskripsi'];

    $addtotable = mysqli_query($conn, "insert into barang_masuk ( id_masuk, id_barang, nama_barang, kategori, tanggal_masuk, kuantitas, deskripsi) values ('$idmasuk', '$idbarang', '$namabarang',  '$kategori', '$tanggalmasuk', '$kuantitas','$deskripsi')");
    if($addtotable){
        header('location.index.php');
    } else {
        echo 'Gagal';
        header('location.index.php');
    };
};

if (isset($_POST['barangyangkeluar'])){
    $barangkeluar = $_POST['barangkeluar'];
    $idbarang = $_POST['barangkeluar'];
    $kategori = $_POST['kategori'];
    $kuantitas = $_POST['kuantitas'];
    $tanggalkeluar = $_POST['tanggal_keluar'];
    $deskripsi= $_POST['deskripsi'];
    $barang = mysqli_query($conn, "SELECT * FROM barang_masuk WHERE id_barang='$idbarang'");
    $kuantitasBarangMasuk = 0;
    while($ambil = mysqli_fetch_array($barang)){
        $kuantitasBarangMasuk = $ambil["kuantitas"];
    }
   $hasilPengurangan = $kuantitasBarangMasuk - $kuantitas;
   if($hasilPengurangan >= 0){
    $addtokeluar = mysqli_query($conn, "insert into barang_keluar (id_barang, kategori, kuantitas, tanggal_keluar, deskripsi) values ('$idbarang', '$kategori', '$kuantitas', '$tanggalkeluar', '$deskripsi')");
    if($addtokeluar){
        mysqli_query($conn, "UPDATE barang_masuk SET kuantitas='$hasilPengurangan' WHERE id_barang='$idbarang'");
        header('location.keluar.php');
    } else {
        echo 'Gagal';
        header('location.keluar.php');
    }
   }else{
         echo 'Gagal';
         header('location.keluar.php');
   }
    
};


if (isset($_POST['pinjambarang'])){
    $barangpinjam = $_POST['barangpinjam'];
    $idbarang = $_POST['barangpinjam'];
    $kategori = $_POST['kategori'];
    $kuantitas = $_POST['kuantitas'];
    $namapeminjam = $_POST['namapeminjam'];
    $tanggalpinjam = $_POST['tanggalpinjam'];
    $deskripsi= $_POST['deskripsi'];
    
    $addtopinjam = mysqli_query($conn, "insert into peminjaman ( id_pinjam, id_barang, kategori, kuantitas, nama_peminjam, tanggal_pinjam, deskripsi) values ('$idpinjam', '$idbarang', '$kategori', '$kuantitas', '$namapeminjam', '$tanggalpinjam', '$deskripsi')");
     if($addtopinjam){
        header('location.pinjam.php');
    } else {
        echo 'Gagal';
        header('location.pinjam.php');
    }
   }



if (isset($_GET['idKembaliLagi'])>0){
    $idPinjam = $_GET['idKembaliLagi'];
    $id_barang = $_GET['barang'];
    $ambilDataPeminjam = "SELECT *,barang_masuk.nama_barang as nama, peminjaman.kuantitas as qty,barang_masuk.kuantitas as qtyBarang, barang_masuk.kategori as ktg, barang_masuk.deskripsi as desk FROM peminjaman INNER JOIN barang_masuk USING(id_barang) WHERE id_pinjam='$idPinjam' AND id_barang='$id_barang'";
    $data = mysqli_query($conn, $ambilDataPeminjam);
    $id_pinjam;$id_barang;$kategori;$kuantitas;$nama_peminjam;$nama_barang;$tanggal_kembali;$deskripsi;$qtyBarang;
    while($simpanData = mysqli_fetch_assoc($data)){
        $id_pinjam = $simpanData['id_pinjam'];
        $nama_barang = $simpanData['nama'];
        $kategori = $simpanData['ktg'];
        $kuantitas = $simpanData['qty'];
        $nama_peminjam = $simpanData['nama_peminjam'];
        $deskripsi = $simpanData['desk'];
        $qtyBarang = $simpanData['qtyBarang'];
        
    }
    $tanggal_kembali = date("Y-m-d");
    echo $tanggal_kembali;
    $simpanData = mysqli_query($conn, "INSERT INTO pengembalian VALUES('','$id_pinjam','$id_barang','$nama_barang','$kategori','$kuantitas','$nama_peminjam','$tanggal_kembali','$deskripsi')");
    if($simpanData){
        $tambahBarang = $qtyBarang + $kuantitas;
        mysqli_query($conn, "UPDATE barang_masuk SET kuantitas='$tambahBarang' WHERE id_barang='$id_barang'");
        mysqli_query($conn, "UPDATE peminjaman SET valid='1' WHERE id_pinjam='$idPinjam'");

       header("location:kembali.php");
    }else{
        echo "gagal";
    }

};






?>