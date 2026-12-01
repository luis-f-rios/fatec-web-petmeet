<?php
    function h($texto){
        return htmlspecialchars($texto ?? '', ENT_QUOTES, 'UTF-8');
    }

    //ordem alfabetica pelo nome
    $sql = "SELECT id_usuario, nome_usuario, email_usuario, telefone_usuario, nivel_usuario FROM usuario WHERE nivel_usuario = 3 ORDER BY nome_usuario ASC";
    $stmt = mysqli_stmt_init($con);
    mysqli_stmt_prepare($stmt, $sql);
    mysqli_stmt_execute($stmt);
    $usuarios = mysqli_stmt_get_result($stmt);
?>