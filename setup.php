<?php
include 'config.php';

// Pastikan tabel ada
$conn->query("CREATE TABLE IF NOT EXISTS profile (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_lengkap VARCHAR(255),
    jenis_kelamin VARCHAR(50),
    asal_sekolah VARCHAR(255),
    deskripsi TEXT,
    email VARCHAR(255),
    instagram VARCHAR(255)
)");

// Cek apakah data sudah ada
$check = $conn->query("SELECT id FROM profile LIMIT 1");
if ($check && $check->num_rows > 0) {
    header("Location: index.php");
    exit;
}

if (isset($_POST['submit_setup'])) {
    $nama = $_POST['nama_lengkap'];
    $jk = $_POST['jenis_kelamin'];
    $sekolah = $_POST['asal_sekolah'];
    $deskripsi = $_POST['deskripsi'];
    $email = $_POST['email'];
    $instagram = $_POST['instagram'];

    $sql = "INSERT INTO profile (nama_lengkap, jenis_kelamin, asal_sekolah, deskripsi, email, instagram) 
            VALUES ('$nama', '$jk', '$sekolah', '$deskripsi', '$email', '$instagram')";
    
    if ($conn->query($sql)) {
        header("Location: index.php");
        exit;
    } else {
        $error = "Gagal menyimpan data: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Setup Portofolio | Ayo Mulai!</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body style="background-color: #2c3e50;">
    <div class="admin-container" style="max-width: 600px; margin: 100px auto;">
        <h2 style="text-align: center; border: none; font-size: 2rem;">🚀 Setup Portofolio</h2>
        <p style="text-align: center; color: #666; margin-bottom: 20px;">Isi identitas pertama kamu untuk memulai portofolio.</p>
        
        <?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

        <form method="POST" class="admin-form">
            <label>Nama Lengkap</label>
            <input type="text" name="nama_lengkap" placeholder="Contoh: Budi Setiawan" required>

            <label>Jenis Kelamin</label>
            <select name="jenis_kelamin" style="width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 5px;">
                <option value="Laki-laki">Laki-laki</option>
                <option value="Perempuan">Perempuan</option>
            </select>

            <label>Asal Sekolah</label>
            <input type="text" name="asal_sekolah" placeholder="Contoh: SMA Negeri 1 atau SMK IT" required>

            <label>Deskripsi Singkat</label>
            <textarea name="deskripsi" rows="4" placeholder="Ceritakan siapa kamu secara singkat..." required></textarea>

            <label>Email</label>
            <input type="email" name="email" placeholder="email@sekolah.sch.id">

            <label>Link Instagram</label>
            <input type="url" name="instagram" placeholder="https://instagram.com/user">

            <button type="submit" name="submit_setup" class="btn" style="width: 100%; margin-top: 20px;">Tampilkan Portofolio</button>
        </form>
    </div>
</body>
</html>
