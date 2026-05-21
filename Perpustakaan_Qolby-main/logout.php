<?php
    include "koneksi.php";
    session_start();
    session_destroy();
    session_unset();
    header("location:../Perpustakaan_Qolby-main/login.php");
    exit();
?>