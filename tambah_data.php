<?php 
    require("fungsion.php");

    if(isset($_POST['tombol_submit'])){
        // ==============
        // CARA KEDUA
        // ==============

        // jika query hapus data yang ada di fungsi hapus_data() di function.php bernilai true (berhasil dihapus)
        // maka tampilkan alert bahwa data berhasil dihapus
        if(tambah_data($_POST) > 0){
            echo "
                <script>
                    alert('Data berhasil ditambahkan ke database!');
                    document.location.href = 'index.php';
                </script>
            ";
        }else{
            echo "
                <script>
                    alert('Data gagal ditambahkan ke database!');
                    document.location.href = 'index.php';
                </script>
            ";
        }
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

    <div class="p-4 container">
        <div class="row">
            <h1 class="mb-2">Tambah Data Buku</h1>
            <a href="index.php" class="mb-2">Kembali</a>
            <div class="col-md-6">
                <!-- <form action="" method="POST" enctype="multipart/form-data"> -->
                <form action="" method="POST">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Judul</label>
                        <input type="text" class="form-control" name="judul_buku" id="judul_buku" placeholder="Judul" autocomplete="off" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Penulis</label>
                        <input type="text" class="form-control" name="penulis" id="penulis" placeholder="Penulis" autocomplete="off" required>
                    </div>
                    <div class="mb-3">
                        <label for="inputHarga" class="form-label fw-bold">Harga (Rp)</label>
                        <input type="number" class="form-control" name="harga" id="inputHarga" placeholder="Masukkan harga (cth: 50000)" min="0"autocomplete="off" required>
                    </div>
                    <div class="mb-3">
                        <label for="inputTanggalInput" class="form-label fw-bold">Tanggal dan Waktu Input</label>    
                        <input type="datetime-local" class="form-control" name="tanggal_input" id="inputTanggalInput" autocomplete="off" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Gambar</label>
                        <input type="file" class="form-control" name="gambar" id="gambar" required>
                    </div>
                    <div class="mb-3">
                        <button type="submit" name="tombol_submit" class="btn-sm btn-primary">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>
</html>