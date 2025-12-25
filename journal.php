<?php
session_start();
include 'database.php';

// Cek Login
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$email_user = $_SESSION['user'];
$pesan = "";

// LOGIKA: Simpan Jurnal
if (isset($_POST['simpan_jurnal'])) {
    $judul = $_POST['judul'];
    $isi = $_POST['isi'];

    $query = "INSERT INTO journals (email_user, judul, isi_jurnal) VALUES ('$email_user', '$judul', '$isi')";
    
    if (mysqli_query($conn, $query)) {
        $pesan = "Jurnal berhasil disimpan. Lega rasanya sudah menulis! 🌸";
    } else {
        $pesan = "Gagal menyimpan: " . mysqli_error($conn);
    }
}

// LOGIKA: Hapus Jurnal
if (isset($_GET['hapus'])) {
    $id_hapus = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM journals WHERE id='$id_hapus' AND email_user='$email_user'");
    header("Location: journal.php"); 
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Self-Help Journal - MindCare</title>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        .journal-container { max-width: 700px; margin: 0 auto; }
        .input-card { background: white; padding: 30px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        
        /* Override Input agar lebih soft */
        input[type="text"], textarea {
            width: 100%; padding: 15px; margin-top: 10px; margin-bottom: 20px;
            border: 2px solid #FFF0F3; /* Pink sangat muda */
            border-radius: 15px; box-sizing: border-box; 
            font-family: 'Nunito', sans-serif; font-size: 14px;
            background: #FFFBFD;
        }
        input:focus, textarea:focus {
            outline: none; border-color: #FFB7B7; background: white;
        }
        
        /* Tampilan List Jurnal (Sekarang Pink) */
        .journal-item {
            background: #FFF5F7; /* Pink Muda */
            border-left: 6px solid #EC4899; /* Garis Magenta Modern */
            padding: 25px; margin-top: 25px; border-radius: 15px; position: relative;
            box-shadow: 0 5px 15px rgba(0,0,0,0.03);
            transition: transform 0.2s;
        }
        .journal-item:hover { transform: translateY(-3px); }

        .j-date { font-size: 12px; color: #EC4899; margin-bottom: 5px; font-weight: 700; letter-spacing: 0.5px; }
        .j-title { font-weight: 800; font-size: 18px; color: #0F172A; margin-bottom: 10px; }
        .j-content { line-height: 1.6; color: #666; white-space: pre-line; }
        
        /* Tombol Hapus */
        .btn-delete {
            position: absolute; top: 25px; right: 25px; text-decoration: none;
            color: #ff7675; font-size: 11px; border: 1px solid #ff7675; 
            padding: 5px 12px; border-radius: 20px; font-weight: bold;
            transition: all 0.2s;
        }
        .btn-delete:hover { background: #ff7675; color: white; }
    </style>
</head>
<body>

<div class="journal-container">
    <a href="index.php" style="text-decoration:none; color:#EC4899; font-weight:800; display:block; margin-bottom:20px; transition:0.2s;">
        ← Kembali ke Dashboard
    </a>

    <h2>Self-Help Journal 📖</h2>
    <p class="subtitle">Tuliskan apa yang ada di pikiranmu. Tidak ada yang akan menghakimi.</p>

    <?php if($pesan) { echo "<div style='background:linear-gradient(135deg, #FCE7F3 0%, #DBEAFE 100%); color:#EC4899; padding:15px; border-radius:15px; margin-bottom:20px; font-weight:bold; text-align:center;'>$pesan</div>"; } ?>

    <div class="input-card">
        <form action="" method="POST">
            <label style="font-weight:800; color:#555; font-size:14px;">Judul Cerita:</label>
            <input type="text" name="judul" placeholder="Contoh: Hari yang melelahkan..." required>

            <label style="font-weight:800; color:#555; font-size:14px;">Isi Pikiranmu:</label>
            <textarea name="isi" rows="6" placeholder="Tumpahkan semuanya disini..." required></textarea>

            <button type="submit" name="simpan_jurnal" style="box-shadow: 0 10px 20px rgba(255, 183, 183, 0.5);">
                Simpan ke Jurnal ✨
            </button>
        </form>
    </div>

    <h3 style="margin-top:40px; color:#0F172A; border-bottom:2px solid #E0E7FF; padding-bottom:15px;">Catatan Terdahulu</h3>
    
    <?php
    $result = mysqli_query($conn, "SELECT * FROM journals WHERE email_user='$email_user' ORDER BY tanggal DESC");
    
    if(mysqli_num_rows($result) > 0){
        while($row = mysqli_fetch_assoc($result)){
            echo "<div class='journal-item'>";
            echo "<div class='j-date'>📅 " . date('d M Y, H:i', strtotime($row['tanggal'])) . "</div>";
            echo "<div class='j-title'>" . htmlspecialchars($row['judul']) . "</div>";
            echo "<div class='j-content'>" . nl2br(htmlspecialchars($row['isi_jurnal'])) . "</div>";
            
            // Tombol hapus
            echo "<a href='journal.php?hapus=" . $row['id'] . "' class='btn-delete' onclick='return confirm(\"Yakin mau hapus?\")'>Hapus</a>";
            echo "</div>";
        }
    } else {
        echo "<div style='text-align:center; padding:30px; color:#aaa; border: 2px dashed #eee; border-radius:15px; margin-top:20px;'>
                <div style='font-size:30px; margin-bottom:10px;'>📝</div>
                Belum ada tulisan. Mulailah hari ini!
              </div>";
    }
    ?>

</div>

</body>
</html>