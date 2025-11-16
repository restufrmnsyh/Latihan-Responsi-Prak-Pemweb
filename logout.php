<?php 
    session_start();
    $_SESSION = []; // hapus semua data session
    session_unset(); // hapus semua varibel session
    session_destroy(); // hapus session
    header("Location: view/login.php");
    exit();
?>