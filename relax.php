<?php
session_start();
// Cek Login
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Relaxation - MindCare</title>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        .relax-container { max-width: 800px; margin: 0 auto; }
        
        /* Grid Video Responsive */
        .video-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
        }

        /* Kartu Video */
        .video-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: var(--shadow-soft);
            transition: transform 0.3s;
        }
        .video-card:hover { transform: translateY(-5px); box-shadow: var(--shadow-hover); }

        /* Agar video YouTube responsif (rasio 16:9) */
        .video-wrapper {
            position: relative;
            padding-bottom: 56.25%; 
            height: 0;
            background: #000;
        }
        .video-wrapper iframe {
            position: absolute; top: 0; left: 0; width: 100%; height: 100%; border: 0;
        }

        .video-info { padding: 20px; }
        .v-title { font-weight: 800; color: #0F172A; margin-bottom: 5px; }
        .v-desc { font-size: 13px; color: #666; }
    </style>
</head>
<body>

<div class="relax-container">
    <a href="index.php" class="back-btn">← Kembali ke Dashboard</a>

    <h2>Ruang Relaksasi 🧘‍♀️</h2>
    <p class="subtitle">Ambil napas dalam-dalam, istirahatkan pikiranmu sejenak.</p>

    <div class="video-grid">
        <div class="video-card">
            <div class="video-wrapper">
                <iframe src="https://www.youtube.com/embed/inpok4MKVLM" allowfullscreen></iframe>
            </div>
            <div class="video-info">
                <div class="v-title">5 Menit Meditasi</div>
                <div class="v-desc">Panduan singkat untuk menenangkan kecemasan.</div>
            </div>
        </div>

        <div class="video-card">
            <div class="video-wrapper">
                <iframe src="https://www.youtube.com/embed/mPZkdNFkNps" allowfullscreen></iframe>
            </div>
            <div class="video-info">
                <div class="v-title">Suara Hujan & Alam</div>
                <div class="v-desc">Fokus belajar atau tidur lebih nyenyak.</div>
            </div>
        </div>

        <div class="video-card">
            <div class="video-wrapper">
                <iframe src="https://www.youtube.com/embed/aNXKjGFUlMs" allowfullscreen></iframe>
            </div>
            <div class="video-info">
                <div class="v-title">Teknik Pernapasan</div>
                <div class="v-desc">Ikuti pola visual untuk mengatur napas.</div>
            </div>
        </div>
        
        <div class="video-card">
            <div class="video-wrapper">
                <iframe src="https://www.youtube.com/embed/jfKfPfyJRdk" allowfullscreen></iframe>
            </div>
            <div class="video-info">
                <div class="v-title">Lofi Hip Hop</div>
                <div class="v-desc">Musik santai untuk menemani harimu.</div>
            </div>
        </div>
    </div>

    <div class="card" style="margin-top: 40px; background: #FFF9C4; border-left: 5px solid #FBC02D;">
        <h3 style="font-size: 18px; margin-bottom: 10px;">💡 Tips Relaksasi Instan</h3>
        <ul style="padding-left: 20px; color: #555; margin: 0;">
            <li>Metode 4-7-8: Tarik napas (4 detik), Tahan (7 detik), Hembuskan (8 detik).</li>
            <li>Minum segelas air putih perlahan.</li>
            <li>Jauhkan HP selama 10 menit.</li>
        </ul>
    </div>

</div>

</body>
</html>