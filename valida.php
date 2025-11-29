<?php
    session_start();
    if (!isset($_SESSION['user'])) {
        header("location:login.php?msg=Acesso negado, faça login.");
        exit;
    }
?>