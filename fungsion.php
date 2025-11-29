<?php 

// koneksi ke database
// var conn = fungsi koneksi("nama_host", "username", "password", "nama_db"); 
// cara cek username di db mysql dengan CMD --> select user();
$conn = mysqli_connect("localhost", "root", "", "simds");

// fungsi untuk menampilkan data dari database
function query($query){
    global $conn;

	$result = mysqli_query($conn, $query);
	$rows = [];
	while( $row = mysqli_fetch_assoc($result) ) {
		$rows[] = $row;
	}
	return $rows;
}

// fungsi untuk menambahkan data ke database
function tambah_data($data){
    global $conn;

    $judul_buku = $data['judul_buku'];
    $penulis = $data['penulis'];
    $harga = $data['harga'];
    $tanggal_input = $data['tanggal_input'];
    // $gambar = $data['gambar'];

    // upload gambar
    $gambar = upload_gambar($judul_buku, $penulis);  // outputnya adalah nim_nama.eksentsi
    if( !$gambar ) {
        return false;
    }

    $query = "INSERT INTO buku (judul_buku, penulis, harga, tanggal_input, gambar)
                  VALUES ('$judul_buku', '$penulis', '$harga', '$tanggal_input', '$gambar')
                 ";
    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);    
}

// // fungsi untuk upload gambar
function upload_gambar($judul_buku, $penulis) {


    // setting gambar
    $namaFile = $_FILES['gambar']['name'];
    $ukuranFile = $_FILES['gambar']['size'];
    $error = $_FILES['gambar']['error'];
    $tmpName = $_FILES['gambar']['tmp_name'];


    // cek apakah tidak ada gambar yang diupload
    if( $error === 4 ) {
        echo "<script>
                alert('pilih gambar terlebih dahulu!');
              </script>";
        return false;
    }


    // cek apakah yang diupload adalah gambar
    $ekstensiGambarValid = ['jpg', 'jpeg', 'png'];
    $ekstensiGambar = explode('.', $namaFile);
    $ekstensiGambar = strtolower(end($ekstensiGambar));
    if( !in_array($ekstensiGambar, $ekstensiGambarValid) ) {
        echo "<script>
                alert('yang anda upload bukan gambar!');
              </script>";
        return false;
    }


    // cek jika ukurannya terlalu besar
    // maks --> 2MB
    if( $ukuranFile > 2000000 ) {
        echo "<script>
                alert('ukuran gambar terlalu besar!');
              </script>";
        return false;
    }


    // lolos pengecekan, gambar siap diupload
    // generate nama gambar baru
    $namaFileBaru = $judul_buku . "_" . $penulis;
    $namaFileBaru .= '.';
    $namaFileBaru .= $ekstensiGambar;


    move_uploaded_file($tmpName, 'img/' . $namaFileBaru);


    return $namaFileBaru;
}


// fungsi untuk menghapus data dari database
function hapus_data($id_buku){
    global $conn;

    $query = "DELETE FROM buku WHERE id_buku = $id_buku";

    $result = mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);    
}

// fungsi untuk mengubah data dari database
function ubah_data($data){
    global $conn;

    $id_buku = $data['id_buku'];
    $judul_buku = $data['judul_buku'];
    $penulis = $data['penulis'];
    $harga = $data['harga'];
    $tanggal_input = $data['tanggal_input'];
    $gambar = $data['gambar'];

    $query = "UPDATE buku SET
                judul_buku = '$judul_buku',
                penulis = '$penulis',
                harga = '$harga',
                tanggal_input = '$tanggal_input',
                gambar = '$gambar'
              WHERE id_buku= $id_buku
             ";

     $result = mysqli_query($conn, $query);
     
     return mysqli_affected_rows($conn); 
}

// fungsi untuk mencari data
function search_data($keyword){
    global $conn;

    $query = "SELECT * FROM buku
			  WHERE
			  judul_buku LIKE '%$keyword%' OR
			  penulis LIKE '%$keyword%' OR
			  harga LIKE '%$keyword%' OR
			  tanggal_input LIKE '%$keyword%'
			";
	return query($query);
}

function register($data_register){
    global $conn;


    // kita tampung dulu data-data yang dikirimkan dari file register.php melalui $data_register ke dalam variabel
   
    $username = strtolower($data_register['username']);
    $email = $data_register['email'];
    $password = mysqli_real_escape_string($conn, $data_register['password']);
    $confirm_password = mysqli_real_escape_string($conn, $data_register['confirm_password']);


    // cek username sudah ada atau belum
    $query_user = mysqli_query($conn, "SELECT username FROM user WHERE username = '$username'");
    $result_user = mysqli_fetch_assoc($query_user);


    if($result_user != NULL){
        return "Username sudah terdaftar di database!";
    }

    // cek email sudah ada atau belum
    $query_email = mysqli_query($conn, "SELECT email FROM user WHERE email = '$email'");
    $result_email = mysqli_fetch_assoc($query_email); 

    if($result_email != NULL){
    return "Email sudah terdaftar di database!";
    }


    if($password !== $confirm_password){
        return "Konfirmasi password tidak sesuai!";
    }

    // CEK PANJANG PASSWORD
    if(strlen($password) < 8){
        return "Password harus lebih atau sama dengan 8!";
    }


    // enkripsi password
    $password = password_hash($password, PASSWORD_DEFAULT);


    // tambahkan userbaru ke database
    mysqli_query($conn, "INSERT INTO user (id_user, username, email, password) VALUES('', '$username', '$email', '$password')");
   
    return true;
    
}

function login($data){
    global $conn;


    $username = mysqli_real_escape_string($conn, $data['username']);
    $password = $data['password'];


    // cek username sudah ada atau belum
    $query = "SELECT * FROM user WHERE username = '$username'";
    $result = mysqli_query($conn, $query);


    // var_dump($result);
    // die;


     // Cek user ada atau tidak
    if(mysqli_num_rows($result) === 1){
        $row = mysqli_fetch_assoc($result);


        // var_dump($row);
        // die;


        // Verify password
        if(password_verify($password, $row["password"])) {
            $_SESSION["login"] = true;
            $_SESSION["username"] = $row["username"];
            // echo "masuk sini";
            return true;
        } else {
            // echo "tidak masuk";
            return "Password salah!";
        }


    } else {
        return "Username tidak ditemukan!"; // username tidak ditemukan
    }
   
}