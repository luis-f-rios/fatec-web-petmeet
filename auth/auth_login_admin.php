<?php
    if(session_status() === PHP_SESSION_NONE){
        session_start();
    }
    if(!isset($_SESSION['id_usuario'])){
        header("location: ../pages/login.php");
        exit;
    }
    if((int) ($_SESSION['nivel_usuario'] ?? 0) !== 1){
        header("location: ../pages/index.php");
        exit;
    }
?>