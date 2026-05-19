<?php
$target_dir = "uploads/";
// Pastikan folder uploads ada
if (!is_dir($target_dir)) {
    mkdir($target_dir, 0777, true);
}

$target_file = $target_dir . basename($_FILES["fileToUpload"]["name"]);
$uploadOk = 1;
$fileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

// Periksa apakah berkas sudah ada
if (file_exists($target_file)) {
    echo "Maaf, berkas sudah ada.<br>";
    $uploadOk = 0;
}

// Periksa ukuran berkas (dalam byte, ini diset 500KB)
if ($_FILES["fileToUpload"]["size"] > 500000) {
    echo "Maaf, berkas Anda terlalu besar.<br>";
    $uploadOk = 0;
}

// Cek status upload
if ($uploadOk == 0) {
    echo "Maaf, berkas Anda tidak dapat diunggah.<br>";
} else {
    if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file)) {
        echo "<h3>Berhasil!</h3>";
        echo "Berkas <b>". htmlspecialchars( basename( $_FILES["fileToUpload"]["name"])). "</b> telah berhasil diunggah.<br>";
    } else {
        echo "Maaf, terjadi kesalahan saat mengunggah berkas Anda.<br>";
    }
}

// Tombol kembali untuk memudahkan screenshot
echo "<br><a href='index.php'><button>Kembali ke Halaman Utama</button></a>";
?>