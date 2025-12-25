<?php
session_start();
include 'database.php';

// Cek Login
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

// Ambil Nama User dari Session (kalau ada), kalau tidak pakai "User"
$nama_user = isset($_SESSION['nama']) ? $_SESSION['nama'] : "User";

// Coba ambil data dokter
$query_doctors = false;
if($conn){
    $check_table = mysqli_query($conn, "SHOW TABLES LIKE 'doctors'");
    if(mysqli_num_rows($check_table) > 0){
        $query_doctors = mysqli_query($conn, "SELECT * FROM doctors LIMIT 3");
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MindCare Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css"> 
</head>
<body>

    <div class="header">
        <div>
            <h2>Hi, <?= htmlspecialchars($nama_user); ?>! 👋</h2>
            <p class="subtitle">How are u feeling today?</p>
        </div>
        <div style="display:flex; align-items:center; gap:10px; flex-wrap:wrap; justify-content:flex-end;">
            <a href="logout.php" style="text-decoration:none; color:white; background:#EC4899; padding:10px 20px; border-radius:15px; font-size:12px; font-weight:bold; box-shadow: 0 5px 10px rgba(236, 72, 153, 0.4); min-height:44px; display:flex; align-items:center;">Logout</a>
            <div style="background:#E0E0E0; width:45px; height:45px; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:20px;">👤</div>
        </div>
    </div>

    <div class="banner">
        <div>
            <h3 style="margin:0; font-size:20px; font-weight:800;">Let's get a consult<br>for healthy mind</h3>
            <a href="#list-dokter" style="text-decoration:none;">
                <button class="btn-book" style="cursor: pointer; margin-top:15px;">Book Now</button>
            </a>
        </div>
        <div style="font-size:60px; filter: drop-shadow(0 5px 5px rgba(0,0,0,0.1));">👩‍⚕️</div>
    </div>

    <span class="section-title">Services</span>
    <div class="services-grid">
        
        <a href="mood_tracker.php" style="text-decoration:none; color:inherit;">
            <div class="service-item">
                <div class="icon-box" style="color:#EC4899;">❤️</div>
                <span>Mood Tracker</span>
            </div>
        </a>
        
        <a href="journal.php" style="text-decoration:none; color:inherit;">
            <div class="service-item">
                <div class="icon-box" style="color:#F472B6;">📖</div>
                <span>Self Help</span>
            </div>
        </a>

        <a href="relax.php" style="text-decoration:none; color:inherit;">
            <div class="service-item">
                <div class="icon-box" style="color:#3B82F6;">🧘</div>
                <span>Relaxation</span>
            </div>
        </a>

        <a href="konseling.php" style="text-decoration:none; color:inherit;">
            <div class="service-item">
                <div class="icon-box" style="color:#3B82F6;">💬</div>
                <span>Konseling</span>
            </div>
        </a>

        <a href="edukasi.php" style="text-decoration:none; color:inherit;">
            <div class="service-item">
                <div class="icon-box" style="color:#F472B6;">💡</div>
                <span>Edukasi</span>
            </div>
        </a>

    </div>

    <span class="section-title" id="list-dokter">Top Doctors</span>
    
    <?php 
    if($query_doctors && mysqli_num_rows($query_doctors) > 0) {
        while($row = mysqli_fetch_assoc($query_doctors)) { 
    ?>
            <a href="konseling.php?id_dokter=<?= $row['id']; ?>" style="text-decoration:none; color:inherit;">
                <div class="doctor-card" style="cursor:pointer;">
                    <div style="width:60px; height:60px; background:#F0F2F5; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:30px;">👨‍⚕️</div> 
                    <div class="doc-info">
                        <div class="doc-name"><?= $row['nama_dokter']; ?></div>
                        <div class="doc-spes"><?= $row['spesialisasi']; ?></div>
                        <div class="rating">⭐ <?= $row['rating']; ?> (280 Reviews)</div>
                    </div>
                    <div style="margin-left:auto; color:#EC4899; font-weight:800; font-size:14px;">Book &rarr;</div>
                </div>
            </a>
    <?php 
        } 
    } else {
        // Jika tidak ada data dokter
        echo "<div style='text-align:center; padding:30px; color:#aaa; background:white; border-radius:15px; border:2px dashed #eee;'>Belum ada data dokter.</div>";
    }
    ?>

    <br><br> </body>
</html>