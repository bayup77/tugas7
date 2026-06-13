<?php
// Mengecek apakah form sudah disubmit
if (isset($_POST['submit'])) {
    
    // 1. Tugas Dasar PHP: Deklarasi Variabel
    // Mengambil data dari form menggunakan $_POST
    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    $deskripsi = $_POST['deskripsi'];

    // 3. Tugas Validasi: Memastikan data tidak kosong
    // Menggunakan control structure if-else dan operator logika OR (||)
    if (empty($nama) || empty($harga) || empty($deskripsi)) {
        // Jika ada salah satu kolom yang kosong
        echo "<h3>Gagal disimpan!</h3>";
        echo "<p style='color: red;'>Semua data (Nama, Harga, dan Deskripsi) wajib diisi.</p>";
        echo "<a href='index.html'>Kembali ke Form</a>";
    } else {
        // Jika semua data terisi (Validasi sukses)
        echo "<h3>Produk Berhasil Divalidasi!</h3>";
        echo "<ul>";
        echo "<li><strong>Nama Produk:</strong> " . htmlspecialchars($nama) . "</li>";
        echo "<li><strong>Harga:</strong> Rp " . number_format($harga, 0, ',', '.') . "</li>";
        echo "<li><strong>Deskripsi:</strong> " . htmlspecialchars($deskripsi) . "</li>";
        echo "</ul>";

        // Tambahan: Contoh penggunaan operator matematika dan if-else bersarang
        // Misalnya, kita beri label 'Produk Mahal' jika harga di atas Rp 100.000
        if ($harga > 100000) {
            echo "<p><em>Kategori: Produk Premium (Harga di atas 100rb)</em></p>";
        } else {
            echo "<p><em>Kategori: Produk Standar</em></p>";
        }
        
        echo "<br><p>Siap untuk disimpan ke database!</p>";
        echo "<a href='index.html'>Input Produk Lain</a>";
    }
} else {
    // Jika file ini diakses langsung tanpa lewat form
    echo "Akses ditolak. Silakan isi form terlebih dahulu.";
}
?>