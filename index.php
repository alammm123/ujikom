<?php
    require("fungsion.php");

    $query = query("SELECT * FROM buku");
    $buku = $query;

    if(isset($_POST['tombol_search'])){
        
        $buku = search_data($_POST['keyword']);
    }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIMBS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <style>
        /* CSS minimal hanya untuk warna biru khas yang tidak ada di class default Bootstrap */
        .text-gramedia-primary { color: #004b92 !important; } 
        .btn-gramedia-primary { background-color: #004b92; border-color: #004b92; color: white; }
        .btn-gramedia-primary:hover { background-color: #003a70; border-color: #003a70; }
        .bg-light-blue { background-color: #f0f8ff; } /* Warna latar belakang ringan */
    </style>

</head>
<body>
    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm py-3">
        <div class="container">
            <a class="navbar-brand fw-bolder fs-3 text-gramedia-primary" href="#">SIMBS</a>
            
            <div class="dropdown me-4">
                <a class="nav-link dropdown-toggle fw-bold text-dark" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    Kategori
                </a>
            </div>

            <form class="d-flex w-100 me-3" action="" method="POST">
                <div class="input-group">
                    <input type="text" class="form-control" name="keyword" placeholder="Cari produk..." autocomplete="off">
                    <button class="btn btn-primary" type="submit" name="tombol_search">
                        <i class="bi bi-search"></i> Cari
                    </button>
                </div>
            </form>
            
            <div class="d-flex align-items-center ms-auto">
                <button class="btn btn-outline-dark me-2" type="button">
                    Masuk
                </button>
                <button class="btn btn-gramedia-primary" type="button">
                    Daftar
                </button>
            </div>
        </div>
    </nav>
    <!-- NAVBAR END -->
    <!-- CONTENT -->
    <div class="container my-5">
        <div class="d-flex justify-content-between align-items-end mb-3">
            <h3 class="fw-bold">Selamat Datang</h3>
        </div>
        <section class="p-3">
        <div class="container">

            <h3>Data Buku</h3>

            <div class="d-flex justify-content-between align-items-center">
                <a href="tambah_data.php">
                    <button class="mb-2 btn-sm btn-primary">Tambah Data</button>
                </a>
            </div>
            
            <table class="table table-striped table-hover">
                <tr>
                    <th>No.</th>
                    <th>Judul</th>
                    <th>Penulis</th>
                    <th>Harga</th>
                    <th>Tanggal Input</th>
                    <th>Gambar</th>
                    <th>Aksi</th>
                </tr>
                <?php $no=1 ?>
                <?php foreach($buku as $data): ?>
                <tr>
                    <td> <?= $no ?> </td>
                    <td> <?= $data['judul_buku'] ?> </td>
                    <td> <?= $data['penulis'] ?> </td>
                    <td> <?= $data['harga'] ?> </td>
                    <td> <?= $data['tanggal_input'] ?> </td>
                    <td> 
                        <img src="img/<?= $data['gambar'] ?> " height="70" width="70" alt="">
                    </td>
                    <td>
                        <a href=
                            <button class="btn-sm btn-success">Edit</button>
                        </a>
                        
                        <a href=
                            <button class="btn-sm btn-danger">Hapus</button>
                        </a>
                    </td>
                </tr>
                <?php $no++; ?>
                <?php endforeach; ?>
            </table>
        </div>
    </section>
    <!-- CONTENT SECTION END -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>
</html>