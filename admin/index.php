<?php
include '../config.php';

// Ambil data profil
$sql = "SELECT * FROM profile LIMIT 1";
$result = $conn->query($sql);
$profile = $result->fetch_assoc();

// Ambil data keahlian & hobi
$res_keahlian = $conn->query("SELECT * FROM keahlian");
$res_hobi = $conn->query("SELECT * FROM hobi");

// Tambah Keahlian/Hobi
if (isset($_POST['add_skill'])) {
    $nama_skill = $_POST['nama_skill'];
    $conn->query("INSERT INTO keahlian (nama_keahlian) VALUES ('$nama_skill')");
    header("Location: index.php");
}

if (isset($_POST['add_hobby'])) {
    $nama_hobby = $_POST['nama_hobby'];
    $conn->query("INSERT INTO hobi (nama_hobi) VALUES ('$nama_hobby')");
    header("Location: index.php");
}

// Hapus Keahlian/Hobi
if (isset($_GET['delete_skill'])) {
    $id = $_GET['delete_skill'];
    $conn->query("DELETE FROM keahlian WHERE id = $id");
    header("Location: index.php");
}

if (isset($_GET['delete_hobby'])) {
    $id = $_GET['delete_hobby'];
    $conn->query("DELETE FROM hobi WHERE id = $id");
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Portofolio</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body style="background-color: #f4f7f6;">
    <div class="container">
        <header style="background: #34495e; color: white; padding: 30px; border-radius: 10px; margin-top: 30px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
            <h1><i class="fas fa-edit"></i> Edit Portofolio</h1>
            <p>Ubah data Anda di sini, perubahan akan langsung muncul di halaman utama.</p>
            <a href="../index.php" class="btn" style="text-decoration: none;"><i class="fas fa-eye"></i> Lihat Hasil</a>
        </header>

        <section class="section">
            <h2><i class="fas fa-user-graduate"></i> Edit Identitas Profil</h2>
            <form action="update_profile.php" method="POST" enctype="multipart/form-data" class="admin-form">
                <div class="form-group" style="margin-bottom: 15px;">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" value="<?php echo $profile['nama_lengkap']; ?>" required>
                </div>

                <div class="form-group" style="margin-bottom: 15px;">
                    <label>Jenis Kelamin</label>
                    <select name="jenis_kelamin" style="width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 5px;">
                        <option value="Laki-laki" <?php if($profile['jenis_kelamin'] == 'Laki-laki') echo 'selected'; ?>>Laki-laki</option>
                        <option value="Perempuan" <?php if($profile['jenis_kelamin'] == 'Perempuan') echo 'selected'; ?>>Perempuan</option>
                    </select>
                </div>

                <div class="form-group" style="margin-bottom: 15px;">
                    <label>Asal Sekolah</label>
                    <input type="text" name="asal_sekolah" value="<?php echo $profile['asal_sekolah']; ?>" placeholder="Contoh: SMA Negeri 1 atau SMK IT" required>
                </div>
                
                <div class="form-group" style="margin-bottom: 15px;">
                    <label>Deskripsi Tentang Saya</label>
                    <textarea name="deskripsi" rows="4" required><?php echo $profile['deskripsi']; ?></textarea>
                </div>
                
                <div class="form-group" style="margin-bottom: 15px;">
                    <label>Email Sekolah/Pribadi</label>
                    <input type="email" name="email" value="<?php echo $profile['email']; ?>">
                </div>
                
                <div class="form-group" style="margin-bottom: 15px;">
                    <label>Link Instagram</label>
                    <input type="url" name="instagram" value="<?php echo $profile['instagram']; ?>">
                </div>

                <div class="form-group" style="margin-bottom: 15px;">
                    <label>Foto Profil (JPG/PNG)</label>
                    <input type="file" name="foto_profil">
                </div>
                
                <button type="submit" name="update_profile" class="btn"><i class="fas fa-save"></i> Simpan Semua Perubahan</button>
            </form>
        </section>

        <section class="section">
            <h2><i class="fas fa-tools"></i> Kelola Keahlian</h2>
            <form method="POST" style="margin-bottom: 20px;">
                <input type="text" name="nama_skill" placeholder="Tambah keahlian baru..." required style="width: 70%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
                <button type="submit" name="add_skill" class="btn">Tambah</button>
            </form>
            <ul class="list">
                <?php while($row = $res_keahlian->fetch_assoc()): ?>
                    <li style="display: flex; justify-content: space-between; align-items: center;">
                        <?php echo $row['nama_keahlian']; ?>
                        <a href="?delete_skill=<?php echo $row['id']; ?>" onclick="return confirm('Hapus keahlian ini?')" style="color: #e74c3c;"><i class="fas fa-trash"></i></a>
                    </li>
                <?php endwhile; ?>
            </ul>
        </section>

        <section class="section">
            <h2><i class="fas fa-heart"></i> Kelola Hobi</h2>
            <form method="POST" style="margin-bottom: 20px;">
                <input type="text" name="nama_hobby" placeholder="Tambah hobi baru..." required style="width: 70%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
                <button type="submit" name="add_hobby" class="btn">Tambah</button>
            </form>
            <ul class="list">
                <?php while($row = $res_hobi->fetch_assoc()): ?>
                    <li style="display: flex; justify-content: space-between; align-items: center;">
                        <?php echo $row['nama_hobi']; ?>
                        <a href="?delete_hobby=<?php echo $row['id']; ?>" onclick="return confirm('Hapus hobi ini?')" style="color: #e74c3c;"><i class="fas fa-trash"></i></a>
                    </li>
                <?php endwhile; ?>
            </ul>
        </section>
    </div>
</body>
</html>
