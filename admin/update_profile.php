<?php
include '../config.php';

if (isset($_POST['update_profile'])) {
    $nama = $_POST['nama_lengkap'];
    $jk = $_POST['jenis_kelamin'];
    $sekolah = $_POST['asal_sekolah'];
    $deskripsi = $_POST['deskripsi'];
    $email = $_POST['email'];
    $instagram = $_POST['instagram'];

    // Update profil data (Tanpa foto profil)
    $sql = "UPDATE profile SET 
            nama_lengkap = '$nama', 
            jenis_kelamin = '$jk', 
            asal_sekolah = '$sekolah', 
            deskripsi = '$deskripsi', 
            email = '$email', 
            instagram = '$instagram' 
            WHERE id = 1";
    
    if ($conn->query($sql)) {
        header("Location: index.php?status=success");
    } else {
        echo "Gagal memperbarui: " . $conn->error;
    }
}
?>
