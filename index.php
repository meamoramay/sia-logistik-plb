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
        <title> Dashboard</title>
        <link href="css/styles.css" rel="stylesheet" />
        <link href="https://cdn.datatables.net/1.10.20/css/dataTables.bootstrap4.min.css" rel="stylesheet" crossorigin="anonymous" />
        <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/js/all.min.js" crossorigin="anonymous"></script>
    </head>
    <body class="sb-nav-fixed">
        <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
            <a class="navbar-brand ps-3" href="index.php">SIA Logistik PLB</a>
            <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle" href="#!"><i class="fas fa-bars"></i></button>
            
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
                              <a class="nav-link" href="kembali.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-file-export"></i></div>
                                Export
                            </a>
                            <a class="nav-link" href="logout.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-angle-double-right"></i></div>

                                Logout 
                            </a> 
                            </a>
                        </div>
                    </div>
                    
                </nav>
            </div>
            <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid">
                        <h1 class="mt-4">Dashboard</h1>
                         <ol class="breadcrumb mb-4">
                            <li class="breadcrumb-item active">Dashboard</li>
                        </ol>
                        <div class="row">
                            <div class="col-xl-3 col-md-6">
                                <div class="card bg-primary text-white mb-4">
                                    <div class="card-body">Barang Masuk</div>
                                    <div class="card-footer d-flex align-items-center justify-content-between">
                                        <a class="small text-white stretched-link" href="masuk.php">View Details</a>
                                        <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-3 col-md-6">
                                <div class="card bg-warning text-white mb-4">
                                    <div class="card-body">Barang Keluar</div>
                                    <div class="card-footer d-flex align-items-center justify-content-between">
                                        <a class="small text-white stretched-link" href="keluar.php">View Details</a>
                                        <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                                    </div>
                                </div>
                            </div>
                             <div class="col-xl-3 col-md-6">
                                <div class="card bg-success text-white mb-4">
                                    <div class="card-body">Dipinjam</div>
                                    <div class="card-footer d-flex align-items-center justify-content-between">
                                        <a class="small text-white stretched-link" href="pinjam.php">View Details</a>
                                        <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                                    </div>
                                </div>
                            </div> 
                        <div class="card mb-4">
                            <div class="card-header">
                            </div>
                             <div class="card-body">
                                <h4> Tabel Barang Masuk </h4>
                                <div class="table-responsive">
                                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>Nama Barang</th>
                                                <th>Kategori</th>
                                                <th>Kuantitas</th>
                                                <th>Tanggal Masuk</th>
                                                <th>Deskripsi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                             <?php
                                            $no = 1;
                                            $database = mysqli_connect("localhost",  "root", "", "sia_logistik");
                                            $query = "select * from barang_masuk";
                                            $eksekusi = mysqli_query($database, $query);
                                            while($tampil = mysqli_fetch_assoc($eksekusi)){
                                            ?>
                                            <tr>
                                                 <td><?php echo $no; ?></td>
                                                <td><?php echo $tampil["nama_barang"]; ?></td>
                                                <td><?php echo $tampil["kategori"]; ?></td>
                                                <td><?php echo $tampil["kuantitas"]; ?></td>
                                                <td><?php echo $tampil["tanggal_masuk"]; ?></td>
                                                <td><?php echo $tampil["deskripsi"]; ?></td>
                                            </tr>
                                              <?php $no++; } ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        </div>

                        <div class="card mb-4">
                            <div class="card-header">
                            </div>
                             <div class="card-body">
                                <h4> Tabel Barang Keluar </h4>
                                <div class="table-responsive">
                                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>Id Barang</th>
                                                <th>Nama Barang</th>
                                                <th>Kategori</th>
                                                <th>Kuantitas</th>
                                                <th>Tanggal Masuk</th>
                                                <th>Deskripsi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                             <?php
                                            $no = 1;
                                            $database = mysqli_connect("localhost",  "root", "", "sia_logistik");
                                            $query = "select b.nama_barang as nama, a.kategori as kate, a.kuantitas as qty, a.tanggal_keluar as tanggal, a.deskripsi as des from barang_keluar a inner join barang_masuk b ON a.id_barang = b.id_barang";
                                            $eksekusi = mysqli_query($database, $query);
                                            while($tampil = mysqli_fetch_assoc($eksekusi)){
                                            ?>
                                            <tr>
                                                <td><?php echo $no; ?></td>
                                                <td><?php echo $tampil["nama"]; ?></td>
                                                <td><?php echo $tampil["kate"]; ?></td>
                                                <td><?php echo $tampil["qty"]; ?></td>
                                                <td><?php echo $tampil["tanggal"]; ?></td>
                                                <td><?php echo $tampil["des"]; ?></td>
                                            </tr>
                                              <?php $no++; } ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    </div>
                </main>
            
            </div>
        </div>
       
  </div>
</html>
