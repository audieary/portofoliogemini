<?php
ob_start();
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

// Coba ambil data
$sql = "SELECT * FROM profile LIMIT 1";
$result = $conn->query($sql);

// JIKA DATA KOSONG, PINDAH KE SETUP
if (!$result || $result->num_rows == 0) {
    header("Location: setup.php");
    exit;
}

$profile = $result->fetch_assoc();

// AMANKAN DATA (FIX UNTUK ERROR LINE 32)
$nama    = isset($profile['nama_lengkap']) ? $profile['nama_lengkap'] : 'Nama Belum Diatur';
$jk      = isset($profile['jenis_kelamin']) ? $profile['jenis_kelamin'] : '-';
$sekolah = isset($profile['asal_sekolah']) ? $profile['asal_sekolah'] : '-';
$desk    = isset($profile['deskripsi']) ? $profile['deskripsi'] : 'Belum ada deskripsi.';

$res_keahlian = $conn->query("SELECT * FROM keahlian");
$res_hobi = $conn->query("SELECT * FROM hobi");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portofolio | <?php echo $nama; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body style="margin:0; font-family: sans-serif; background: #f4f7f6;">
    <header style="background: #2c3e50; color: white; padding: 100px 20px; text-align: center;">
        <h1 style="margin:0; font-size: 3rem;"><?php echo $nama; ?></h1>
        <div style="margin: 20px 0; display: flex; justify-content: center; gap: 15px;">
            <span style="background: rgba(255,255,255,0.2); padding: 8px 15px; border-radius: 20px;">
                <i class="fas fa-venus-mars"></i> <?php echo $jk; ?>
            </span>
            <span style="background: rgba(255,255,255,0.2); padding: 8px 15px; border-radius: 20px;">
                <i class="fas fa-school"></i> <?php echo $sekolah; ?>
            </span>
        </div>
        <p style="max-width: 700px; margin: 0 auto; opacity: 0.9; font-size: 1.2rem;"><?php echo $desk; ?></p>
    </header>

    <main class="container" style="max-width: 800px; margin: 30px auto; padding: 0 20px;">
        <section class="section" style="background: white; padding: 30px; border-radius: 10px; margin-bottom: 30px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <h2 style="margin: 0; color: #2c3e50;"><i class="fas fa-tools"></i> Keahlian</h2>
                <a href="admin/index.php" style="color: #3498db; text-decoration: none; font-weight: bold;">Kelola</a>
            </div>
            <div style="display: flex; flex-wrap: wrap; gap: 10px;">
                <?php if ($res_keahlian && $res_keahlian->num_rows > 0): ?>
                    <?php while ($row = $res_keahlian->fetch_assoc()): ?>
                        <div style="background: #3498db; color: white; padding: 10px 20px; border-radius: 5px; font-weight: bold;">
                            <?php echo $row['nama_keahlian']; ?>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p style="color: #888;">Belum ada data keahlian.</p>
                <?php endif; ?>
            </div>
        </section>

        <section class="section" style="background: white; padding: 30px; border-radius: 10px; margin-bottom: 30px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <h2 style="margin: 0; color: #2c3e50;"><i class="fas fa-heart"></i> Hobi</h2>
                <a href="admin/index.php" style="color: #3498db; text-decoration: none; font-weight: bold;">Kelola</a>
            </div>
            <ul style="list-style: none; padding: 0;">
                <?php if ($res_hobi && $res_hobi->num_rows > 0): ?>
                    <?php while ($row = $res_hobi->fetch_assoc()): ?>
                        <li style="background: #f8f9fa; margin-bottom: 10px; padding: 15px; border-left: 5px solid #3498db; border-radius: 3px;">
                            <?php echo $row['nama_hobi']; ?>
                        </li>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p style="color: #888;">Belum ada data hobi.</p>
                <?php endif; ?>
            </ul>
        </section>

        <section class="section" style="background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
            <h2 style="color: #2c3e50;"><i class="fas fa-envelope"></i> Kontak</h2>
            <div style="margin-top: 15px; display: flex; gap: 15px;">
                <?php if (!empty($profile['email'])): ?>
                    <a href="mailto:<?php echo $profile['email']; ?>" style="background: #e74c3c; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;"><i class="fas fa-envelope"></i> Email</a>
                <?php endif; ?>
                <?php if (!empty($profile['instagram'])): ?>
                    <a href="<?php echo $profile['instagram']; ?>" target="_blank" style="background: #8e44ad; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;"><i class="fab fa-instagram"></i> Instagram</a>
                <?php endif; ?>
            </div>
        </section>
    </main>

    <footer style="text-align: center; padding: 50px 0; color: #7f8c8d;">
        <p>&copy; 2026 Portofolio Saya. <a href="admin/index.php" style="color: #3498db; text-decoration: none;">Pengaturan Data</a></p>
    </footer>
</body>
</html>
