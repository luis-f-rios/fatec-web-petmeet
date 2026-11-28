<?php
    if(session_status() === PHP_SESSION_NONE){
        session_start();
    }
    if(!isset($_SESSION['id_usuario'])){
        header("location: ../pages/login.php");
        exit;
    }
?>