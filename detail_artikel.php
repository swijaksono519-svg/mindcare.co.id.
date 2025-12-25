<?php
include 'database.php';

// Ambil ID dari URL (contoh: detail_artikel.php?id=1)
if(isset($_GET['id'])){
    $id = $_GET['id'];
    $query = mysqli_query($conn, "SELECT * FROM articles WHERE id='$id'");
    $data = mysqli_fetch_assoc($query);
}

if(!$data){
    echo "Artikel tidak ditemukan!";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $data['judul']; ?> - MindCare</title>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        .detail-container { max-width: 800px; margin: 0 auto; background: white; padding: 40px; border-radius: 20px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); }
        .tag { background: linear-gradient(135deg, #EC4899 0%, #3B82F6 100%); color: white; padding: 5px 15px; border-radius: 20px; font-size: 12px; font-weight: bold; text-transform: uppercase; }
        .date { color: #64748B; font-size: 12px; margin-left: 10px; }
        h1 { color: #0F172A; margin: 15px 0 30px 0; font-size: 28px; }
        
        /* Gaya untuk isi artikel */
        .content { line-height: 1.8; color: #1F2937; }
        .content h3 { color: #EC4899; border-bottom: 2px solid #FCE7F3; padding-bottom: 10px; margin-top: 30px; }
        .content ul { padding-left: 20px; margin-bottom: 20px; }
        .content li { margin-bottom: 8px; }
    </style>
</head>
<body>

    <div style="max-width:800px; margin:0 auto 20px auto;">
        <a href="edukasi.php" class="back-link" style="text-decoration:none; color:#EC4899; font-weight:bold;">← Kembali ke Daftar Edukasi</a>
    </div>

    <div class="detail-container">
        <div>
            <span class="tag"><?= $data['kategori']; ?></span>
            <span class="date">📅 <?= $data['tanggal']; ?></span>
        </div>

        <h1><?= $data['judul']; ?></h1>
        
        <div class="content">
            <?= $data['isi_lengkap']; ?>
        </div>
    </div>

</body>
</html>