<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    	<style type="text/css">
	body{
		font-family: sans-serif;
	}
	table{
		margin: 20px auto;
		border-collapse: collapse;
	}
	table th,
	table td{
		border: 1px solid #3c3c3c;
		padding: 3px 8px;
 
	}
	a{
		background: blue;
		color: #fff;
		padding: 8px 10px;
		text-decoration: none;
		border-radius: 2px;
	}
	</style>
</head>
<body>
    <?php 
    $id = $_GET["id"];
    $namaFile = $_GET["namaJudul"];
    $tanggal = date("Y-m-d");
    header("Content-type: application/vnd-ms-excel");
	header("Content-Disposition: attachment; filename=".$namaFile."-".$tanggal.".xls");
    ?>
    
   
    <center>
		<h1>DATA  <?php echo $namaFile; ?></h1>
	</center>

    
    

    <?php
    if($id == 1){
    ?>
    	<table border="1">
		<tr>
            <th>No</th>
			<th>Id Masuk</th>
			<th>Id Barang</th>
			<th>Nama Barang</th>
			<th>Kategori</th>
            <th>Tanggal Masuk</th>
            <th>Kuantitas</th>
            <th>Deskripsi</th>
		</tr>
        <?php   
        
		
	
		$koneksi = mysqli_connect("localhost","root","","sia_logistik");
 
		
		$data = mysqli_query($koneksi,"select * from barang_masuk");
		$no = 1;
		while($d = mysqli_fetch_array($data)){
		?>
		<tr>
			<td><?php echo $no++; ?></td>
			<td><?php echo $d['id_masuk']; ?></td>
			<td><?php echo $d['id_barang']; ?></td>
			<td><?php echo $d['nama_barang']; ?></td>
            <td><?php echo $d['kategori']; ?></td>
            <td><?php echo $d['tanggal_masuk']; ?></td>
            <td><?php echo $d['kuantitas']; ?></td>
            <td><?php echo $d['deskripsi']; ?></td>
		</tr>
		<?php 
		}
		?>
	    </table>

<?php
    }else if($id == 2){
        ?>
    	<table border="2">
		<tr>
            <th>No</th>
			<th>Id Barang</th>
			<th>Nama Barang</th>
			<th>Kategori</th>
            <th>Tanggal Keluar</th>
            <th>Kuantitas</th>
            <th>Deskripsi</th>
		</tr>
        <?php   
        
		
	
		$koneksi = mysqli_connect("localhost","root","","sia_logistik");
 
		
		$data = mysqli_query($koneksi,"select * from barang_keluar");
		$no = 1;
		while($d = mysqli_fetch_array($data)){
		?>
		<tr>
			<td><?php echo $no++; ?></td>
			<td><?php echo $d['id_barang']; ?></td>
			<td><?php echo $d['nama_barang']; ?></td>
            <td><?php echo $d['kategori']; ?></td>
            <td><?php echo $d['tanggal_keluar']; ?></td>
            <td><?php echo $d['kuantitas']; ?></td>
            <td><?php echo $d['deskripsi']; ?></td>
		</tr>
		<?php 
		}
		?>
	    </table>
<?php
}else if($id == 3){
	?>
    	<table border="3">
		<tr>
            <th>No</th>
			<th>Id Pinjam</th>
			<th>Id Barang</th>
			<th>Kategori</th>
            <th>Kuantitas</th>
			<th>Tanggal Peminjaman</th>
			<th>Nama Peminjam</th>
            <th>Deskripsi</th>
		</tr>
        <?php   
        
		
	
		$koneksi = mysqli_connect("localhost","root","","sia_logistik");
 
		
		$data = mysqli_query($koneksi,"select * from peminjaman");
		$no = 1;
		while($d = mysqli_fetch_array($data)){
		?>
		<tr>
			<td><?php echo $no++; ?></td>
			<td><?php echo $d['id_pinjam']; ?></td>
			<td><?php echo $d['id_barang']; ?></td>
            <td><?php echo $d['kategori']; ?></td>
            <td><?php echo $d['kuantitas']; ?></td>
			<td><?php echo $d['tanggal_pinjam']; ?></td>
			<td><?php echo $d['nama_peminjam']; ?></td>
            <td><?php echo $d['deskripsi']; ?></td>
		</tr>
		<?php 
		}
		?>
	    </table>
<?php
    }else if($id == 4){
        ?>
    	<table border="4">
		<tr>
            <th>No</th>
			<th>Id Kembali</th>
			<th>Id Barang</th>
			<th>Nama Barang</th>
			<th>Kategori</th>
            <th>Kuantitas</th>
			<th>Nama Peminjam</th>
			<th>Tanggal Kembali</th>
            <th>Deskripsi</th>
		</tr>
        <?php   
        
		
	
		$koneksi = mysqli_connect("localhost","root","","sia_logistik");
 
		
		$data = mysqli_query($koneksi,"select * from pengembalian");
		$no = 1;
		while($d = mysqli_fetch_array($data)){
		?>
		<tr>
			<td><?php echo $no++; ?></td>
			<td><?php echo $d['id_kembali']; ?></td>
			<td><?php echo $d['id_barang']; ?></td>
			<td><?php echo $d['nama_barang']; ?></td>
            <td><?php echo $d['kategori']; ?></td>
            <td><?php echo $d['kuantitas']; ?></td>
			<td><?php echo $d['nama_peminjam']; ?></td>
			<td><?php echo $d['tanggal_kembali']; ?></td>
            <td><?php echo $d['deskripsi']; ?></td>
		</tr>
		<?php 
		}
		?>
	    </table>
    <?php

    }
?>
</body>
</html>