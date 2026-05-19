<?php
if(isset($_POST['filename'])){
    $target_dir = "uploads/";
    // Mengamankan nama file untuk menghindari path traversal
    $filename = basename($_POST['filename']); 
    $file_to_delete = $target_dir . $filename;

    if(file_exists($file_to_delete)){
        if(unlink($file_to_delete)){
            echo "<h3>Berhasil Dihapus!</h3>";
            echo "File <b>" . htmlspecialchars($filename) . "</b> berhasil dihapus dari server.<br>";
        } else {
            echo "Gagal menghapus file.<br>";
        }
    } else {
        echo "File tidak ditemukan.<br>";
    }
} else {
    echo "Tidak ada file yang dipilih untuk dihapus.<br>";
}

echo "<br><a href='index.php'><button>Kembali ke Halaman Utama</button></a>";
?>