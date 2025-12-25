<?php
session_start();
session_destroy(); // Hancurkan sesi login
header("Location: login.php"); // Lempar balik ke halaman login
exit;
?>