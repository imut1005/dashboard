<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Dashboard Sistem Data Mahasiswa</h1>
            <p>Sistem Manajemen Data Akademik Terintegrasi</p>
        </header>

        <?php
            $totalMahasiswa = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM mahasiswa WHERE deleted_at IS NULL"))['total'];
            $totalJurusan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM jurusan WHERE deleted_at IS NULL"))['total'];
        ?>

        <div class="stats-container">
            <div class="stat-card">
                <div class="card-icon">👨‍🎓</div>
                <h3>Total Mahasiswa</h3>
                <div class="stat-value"><?= $totalMahasiswa ?></div>
                <p>Data mahasiswa aktif</p>
            </div>
            
            <div class="stat-card">
                <div class="card-icon">📚</div>
                <h3>Total Jurusan</h3>
                <div class="stat-value"><?= $totalJurusan ?></div>
                <p>Program studi tersedia</p>
            </div>
        </div>

        <h2>Menu Navigasi</h2>
        <div class="navigation-container">
            <button class="nav-button" onclick="location.href='mahasiswa.php'">
                <span class="button-icon">👨‍🎓</span> 
                <span class="button-text">Kelola Mahasiswa</span>
            </button>
            <button class="nav-button" onclick="location.href='jurusan.php'">
                <span class="button-icon">📚</span> 
                <span class="button-text">Kelola Jurusan</span>
            </button>
        </div>
        
        <footer>
            <p>&copy; <?php echo date("Y"); ?> Sistem Data Mahasiswa | Universitas Galaxy</p>
        </footer>
    </div>
</body>
</html>