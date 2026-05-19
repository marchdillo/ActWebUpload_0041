<!DOCTYPE html>
<html>
<head>
    <title>Tugas Web Upload</title>
    <style>
        body { font-family: sans-serif; margin: 20px; }
        .preview-img { margin-top: 10px; max-width: 300px; display: none; border: 1px solid #ccc; padding: 5px; }
        .preview-text { font-style: italic; color: gray; }
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; vertical-align: middle; }
        th { background-color: #f4f4f4; }
        /* CSS tambahan untuk thumbnail gambar di tabel */
        .thumbnail { max-width: 120px; max-height: 120px; border: 1px solid #ddd; padding: 2px; }
    </style>
</head>
<body>

    <h2>Unggah File</h2>
    <form action="upload.php" method="post" enctype="multipart/form-data">
        Pilih file untuk diunggah:
        <input type="file" name="fileToUpload" id="fileToUpload" onchange="previewFile()" required>
        <br>
        <img id="imagePreview" class="preview-img" src="" alt="Preview Gambar">
        <p id="textPreview" class="preview-text"></p>
        <br>
        <input type="submit" value="Unggah File" name="submit">
    </form>

    <script>
    function previewFile() {
        const file = document.getElementById('fileToUpload').files[0];
        const previewImg = document.getElementById('imagePreview');
        const previewText = document.getElementById('textPreview');

        if (file) {
            if (file.type.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewImg.src = e.target.result;
                    previewImg.style.display = 'block';
                    previewText.innerHTML = '';
                }
                reader.readAsDataURL(file);
            } else {
                previewImg.style.display = 'none';
                previewText.innerHTML = 'Preview: <b>' + file.name + '</b> siap diunggah.';
            }
        }
    }
    </script>

    <hr>

    <h2>Daftar File yang Diunggah</h2>
    <table>
        <tr>
            <th>Preview</th> <th>Nama File</th>
            <th>Aksi</th>
        </tr>
        <?php
        $target_dir = "uploads/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        $files = array_diff(scandir($target_dir), array('.', '..'));
        
        if (count($files) > 0) {
            foreach($files as $file) {
                $file_path = $target_dir . $file;
                
                // Cek ekstensi file untuk memastikan itu gambar
                $file_ext = strtolower(pathinfo($file_path, PATHINFO_EXTENSION));
                $allowed_images = array("jpg", "jpeg", "png", "gif", "webp");

                echo "<tr>";
                
                // Menampilkan gambar di kolom Preview
                echo "<td>";
                if (in_array($file_ext, $allowed_images)) {
                    // Jika file adalah gambar, tampilkan tag img
                    echo "<img src='" . htmlspecialchars($file_path) . "' class='thumbnail' alt='Preview'>";
                } else {
                    // Jika bukan gambar (misal .pdf atau .docx), tampilkan teks
                    echo "<span style='color:gray; font-size:12px;'>Bukan Gambar</span>";
                }
                echo "</td>";

                // Menampilkan nama file
                echo "<td>" . htmlspecialchars($file) . "</td>";
                
                // Menampilkan tombol aksi
                echo "<td>
                        <a href='" . htmlspecialchars($file_path) . "' download>Unduh</a> | 
                        <form action='delete.php' method='post' style='display:inline;'>
                            <input type='hidden' name='filename' value='" . htmlspecialchars($file) . "'>
                            <button type='submit' onclick='return confirm(\"Yakin ingin menghapus file ini?\");'>Hapus</button>
                        </form>
                      </td>";
                echo "</tr>";
            }
        } else {
            // Ubah colspan menjadi 3 karena sekarang ada 3 kolom
            echo "<tr><td colspan='3'>Belum ada file yang diunggah.</td></tr>";
        }
        ?>
    </table>

</body>
</html>