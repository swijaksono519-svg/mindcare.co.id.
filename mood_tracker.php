<?php
session_start();
include 'database.php';

// Cek apakah user sudah login? Kalau belum, tendang ke login.php
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$email_user = $_SESSION['user'];
$pesan = "";

// LOGIKA: Jika tombol "Simpan Mood" ditekan
if (isset($_POST['submit_mood'])) {
    $mood = $_POST['mood'];
    $penyebab = $_POST['penyebab'];
    $aktivitas = $_POST['aktivitas'];

    // Masukkan ke database
    $query = "INSERT INTO moods (email_user, mood, penyebab, aktivitas) 
              VALUES ('$email_user', '$mood', '$penyebab', '$aktivitas')";
    
    if (mysqli_query($conn, $query)) {
        $pesan = "Mood hari ini berhasil dicatat! ✨";
    } else {
        $pesan = "Gagal menyimpan: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mood Tracker - MindCare</title>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        /* CSS Khusus halaman ini */
        .mood-container { max-width: 600px; margin: 0 auto; }
        .card { background: white; padding: 20px; border-radius: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); margin-bottom: 20px; }
        textarea, select, input[type="text"] {
            width: 100%; padding: 12px; margin-top: 10px; margin-bottom: 20px;
            border: 1px solid #eee; border-radius: 10px; box-sizing: border-box; font-family: inherit;
        }
        .mood-options { display: flex; gap: 10px; justify-content: center; margin-bottom: 20px; }
        .mood-opt { cursor: pointer; font-size: 30px; transition: transform 0.2s; }
        .mood-opt:hover { transform: scale(1.2); }
        
        /* Radio button sembunyi, kita pakai label emojinya */
        input[type="radio"] { display: none; }
        input[type="radio"]:checked + label { transform: scale(1.3); text-shadow: 0 0 10px #FFB7B7; }

        .history-item { border-bottom: 1px solid #f0f0f0; padding: 10px 0; }
        .history-date { font-size: 10px; color: #aaa; }
        .back-btn { text-decoration: none; color: #EC4899; font-weight: bold; display: block; margin-bottom: 20px; }
    </style>
</head>
<body>

<div class="mood-container">
    <a href="index.php" class="back-btn">← Kembali ke Dashboard</a>

    <h2>Mood Tracker 📝</h2>
    <p class="subtitle">Bagaimana perasaanmu hari ini, El?</p>

    <?php if($pesan) { echo "<p style='color:#EC4899; text-align:center; background:linear-gradient(135deg, #FCE7F3 0%, #DBEAFE 100%); padding:15px; border-radius:15px; margin-bottom:20px; font-weight:bold;'>$pesan</p>"; } ?>

    <div class="card">
        <form action="" method="POST">
            <label style="font-weight:bold;">Pilih Emosi:</label>
            <div class="mood-options">
                <input type="radio" name="mood" value="Senang" id="m1" required><label for="m1" class="mood-opt">😄</label>
                <input type="radio" name="mood" value="Biasa" id="m2"><label for="m2" class="mood-opt">😐</label>
                <input type="radio" name="mood" value="Sedih" id="m3"><label for="m3" class="mood-opt">😢</label>
                <input type="radio" name="mood" value="Marah" id="m4"><label for="m4" class="mood-opt">😡</label>
                <input type="radio" name="mood" value="Cemas" id="m5"><label for="m5" class="mood-opt">😰</label>
            </div>

            <label style="font-weight:bold;">Apa penyebabnya?</label>
            <textarea name="penyebab" rows="3" placeholder="Ceritakan sedikit..."></textarea>

            <label style="font-weight:bold;">Aktivitas hari ini:</label>
            <input type="text" name="aktivitas" placeholder="Contoh: Bekerja, Olahraga, Tidur">

            <button type="submit" name="submit_mood" class="btn-book" style="width:100%;">Simpan Catatan</button>
        </form>
    </div>

    <h3>Riwayat Mood</h3>
    <div class="card">
        <?php
        // Ambil data mood milik user yang sedang login saja
        $history = mysqli_query($conn, "SELECT * FROM moods WHERE email_user='$email_user' ORDER BY tanggal DESC");
        
        if(mysqli_num_rows($history) > 0){
            while($row = mysqli_fetch_assoc($history)){
                echo "<div class='history-item'>";
                echo "<div><strong>" . $row['mood'] . "</strong> - " . $row['aktivitas'] . "</div>";
                echo "<div style='font-size:13px; color:#555; margin-top:5px;'>\"" . $row['penyebab'] . "\"</div>";
                echo "<div class='history-date'>" . $row['tanggal'] . "</div>";
                echo "</div>";
            }
        } else {
            echo "<p style='text-align:center; color:#aaa;'>Belum ada catatan mood.</p>";
        }
        ?>
    </div>
</div>

</body>
</html>