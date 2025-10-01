<?php
require 'function.php';
require 'cek.php';
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title> Peminjaman </title>
        <link href="css/styles.css" rel="stylesheet" />
        <link href="https://cdn.datatables.net/1.10.20/css/dataTables.bootstrap4.min.css" rel="stylesheet" crossorigin="anonymous" />
        <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/js/all.min.js" crossorigin="anonymous"></script>
    </head>
    <body class="sb-nav-fixed">
        <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
            <a class="navbar-brand" href="index.html">SIA Logistik PLB Admin</a>
            <button class="btn btn-link btn-sm order-1 order-lg-0" id="sidebarToggle" href="#"><i class="fas fa-bars"></i></button>

         </nav>
        <div id="layoutSidenav">
            <div id="layoutSidenav_nav">
                <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                    <div class="sb-sidenav-menu">
                        <div class="nav">
                            <div class="sb-sidenav-menu-heading">Admin</div>
                            <a class="nav-link" href="index.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-home"></i></div>
                                Dashboard
                            </a>
                            <div class="sb-sidenav-menu-heading">Transaksi</div>
                            <a class="nav-link" href="masuk.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-sign-in-alt"></i></div>
                                Barang Masuk
                            </a>
                            <a class="nav-link" href="keluar.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-sign-out-alt"></i></div>
                                Barang Keluar
                            </a> 
                            <a class="nav-link" href="pinjam.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-clipboard-list"></i></div>
                                Peminjaman
                            </a> 
                            <a class="nav-link" href="kembali.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-clipboard-check"></i></div>
                                Pengembalian
                            </a>
                             <div class="sb-sidenav-menu-heading">Tools</div>
                              <a class="nav-link" href="export.php?id=3&namaJudul=DATA PEMINJAMAN BARANG">
                                <div class="sb-nav-link-icon"><i class="fas fa-file-export"></i></div>
                                Export
                            </a>
                            <br>
                            <br>
                            <br>
                            <br>
                            <br>
                            <a class="nav-link" href="logout.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-angle-double-right"></i></div>

                                Logout 
                            </a> 
                            </br>
                            </br>
                            </br>
                            </br>
                            </br>
                            </a>
                        </div>
                    </div>
                    
                </nav>            </div>
            <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid">
                        <h1 class="mt-4">Peminjaman Barang</h1>
                        
                        
                       
                         <div class="card mb-4">
                            <div class="card-header">
                                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#myModal"> 
                                    Pinjam Barang
                                </button>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>Nama Barang</th>
                                                <th>Kategori</th>
                                                <th>Kuantitas</th>
                                                <th>Nama Peminjam</th>
                                                <th>Tanggal Peminjaman</th>
                                                <th>Deskripsi</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody> 
                                             <?php
                                            $no = 1;
                                            $database = mysqli_connect("localhost",  "root", "", "sia_logistik");
                                            $query = "select valid,b.nama_barang as nama,a.id_barang as id_barang, a.kategori as kate, a.kuantitas as qty, a.tanggal_pinjam as tanggal, a.deskripsi as des,id_pinjam, nama_peminjam from peminjaman a inner join barang_masuk b ON a.id_barang = b.id_barang";
                                            $eksekusi = mysqli_query($database, $query);
                                            while($tampil = mysqli_fetch_assoc($eksekusi)){
                                            ?>
                                            <tr>
                                                
                                              <td><?php echo $no; ?></td>
                                                <td><?php echo $tampil["nama"]; ?></td>
                                                <td><?php echo $tampil["kate"]; ?></td>
                                                <td><?php echo $tampil["qty"]; ?></td>
                                                <td><?php echo $tampil["nama_peminjam"]; ?></td>
                                                <td><?php echo $tampil["tanggal"]; ?></td>
                                                <td><?php echo $tampil["des"]; ?></td>
                                                <td>
                                                    <?php
                                                    if($tampil["valid"] == 0){
                                                    ?>
                                                    <a href="function.php?idKembaliLagi=<?php echo $tampil["id_pinjam"]."&barang=".$tampil["id_barang"]; ?>" class="btn btn-primary"> Kembalikan</a>
                                                    <?php
                                                    }else{
                                                    ?>
                                                    <button class="btn btn-success">selesai</button>
                                                    <?php
                                                    }
                                                    ?>

                                                    
                                                        
                                                    
                                                    
                                                </td>
                                            </tr>
                                              <?php $no++; } ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </main>
            </div>
        </div>
    </body>
    <div class="modal fade" id="myModal">
        <div class="modal-dialog">
            <div class="modal-content">
    
            <div class="modal-header">
            <h4 class="modal-title">Pinjam Barang</h4>
            <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            
            <!-- Modal body --> 
            <form method="post">
            <div class="modal-body">
            
            <select name="barangpinjam" placeholder="Nama barang" class= "form-control" id="selectBarang">
                <?php
                    $ambildata = mysqli_query($conn, "select * from barang_masuk");
                    while($fetcharray = mysqli_fetch_array($ambildata)){
                        $namabarangnya = $fetcharray ['nama_barang'];  
                        $idbarangnya = $fetcharray ['id_barang'];
                            
                ?>
                
                <option value="<?=$idbarangnya;?>"><?php echo "(<p id='idBarang'>$idbarangnya</p>) $namabarangnya";?></option>

                <?php

                    } 
                ?>
                
            </select>
            <br>
            <input type= "text" name="id_barang" id="id_Barang" placeholder="Id barang" class= "form-control" readonly>
            </br>
            <input type= "text" name="kategori" placeholder="Kategori" class= "form-control"required>
            <br>
            <input type= "number" name="kuantitas" placeholder="Kuantitas" class= "form-control"required>
            </br>
            <input type= "text" name="namapeminjam" placeholder="Nama Peminjam" class= "form-control">
            <br>
            <input type= "date" name="tanggalpinjam" placeholder="Tanggal Peminjaman" class= "form-control"required>
            </br>
            <input type= "text" name="deskripsi" placeholder="Deskripsi" class= "form-control"required>
            <br>
            <button type= "submit" class= "btn btn-primary" name= "pinjambarang">Submit</button>
            </br>
            </div>
            </form>
      </div>
    </div>
     <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js" crossorigin="anonymous"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
        <script src="js/scripts.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js" crossorigin="anonymous"></script>
        <script src="assets/demo/chart-area-demo.js"></script>
        <script src="assets/demo/chart-bar-demo.js"></script>
        <script src="https://cdn.datatables.net/1.10.20/js/jquery.dataTables.min.js" crossorigin="anonymous"></script>
        <script src="https://cdn.datatables.net/1.10.20/js/dataTables.bootstrap4.min.js" crossorigin="anonymous"></script>
        <script src="assets/demo/datatables-demo.js"></script>
        <script>
            
            const elemenSelect = document.getElementById('selectBarang');

            elemenSelect.addEventListener('change', function() {
                const nilaiTerpilih = this.value;
                $("#id_Barang").val(nilaiTerpilih);
})
           
        </script>
</html>
