<?php
include 'database.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edukasi - MindCare</title>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        .edu-container { max-width: 800px; margin: 0 auto; }
        .article-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        
        /* Tampilan Kartu Artikel */
        .article-card {
            background: white; border-radius: 15px; overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05); transition: transform 0.2s;
        }
        .article-card:hover { transform: translateY(-5px); }
        
        .card-img { height: 120px; background-color: #FFD3B6; display: flex; align-items: center; justify-content: center; font-size: 40px; }
        .card-body { padding: 20px; }
        .category { font-size: 10px; text-transform: uppercase; color: #EC4899; letter-spacing: 1px; font-weight: bold; }
        .title { margin: 5px 0 10px 0; font-size: 16px; font-weight: bold; color: #333; }
        .desc { font-size: 13px; color: #666; line-height: 1.5; margin-bottom: 15px; }
        .read-more { text-decoration: none; color: white; background: linear-gradient(135deg, #EC4899 0%, #3B82F6 100%); padding: 8px 20px; border-radius: 20px; font-size: 12px; display: inline-block; }
        
        /* Responsif untuk HP */
        @media (max-width: 600px) { .article-grid { grid-template-columns: 1fr; } }
    </style>
</head>
<body>

<div class="edu-container">
    <a href="index.php" style="text-decoration:none; color:#EC4899; font-weight:bold; display:block; margin-bottom:20px;">← Kembali ke Dashboard</a>

    <h2>Pusat Edukasi 💡</h2>
    <p class="subtitle">Pelajari cara menjaga kesehatan mentalmu.</p>

    <div class="article-grid">
        <?php
        $query = mysqli_query($conn, "SELECT * FROM articles");
        while($row = mysqli_fetch_assoc($query)){
        ?>
            <div class="article-card">
                <div class="card-img">
                    <?php 
                        if($row['kategori'] == 'Video') echo '🎥'; 
                        else if($row['kategori'] == 'Tips') echo '✨'; 
                        else echo '📰'; 
                    ?>
                </div>
                <div class="card-body">
                    <span class="category"><?= $row['kategori']; ?></span>
                    <div class="title"><?= $row['judul']; ?></div>
                    <div class="desc"><?= $row['isi_singkat']; ?></div>
                    <a href="detail_artikel.php?id=<?= $row['id']; ?>" class="read-more">Baca Selengkapnya</a>
                </div>
            </div>
        <?php } ?>
    </div>
</div>

</body>
</html>