<?php
    if(!function_exists("h")){
        function h($texto){
            return htmlspecialchars($texto ?? '', ENT_QUOTES, 'UTF-8');
        }
    }

    $sql = "SELECT id_usuario, nome_usuario, email_usuario, telefone_usuario, endereco_usuario FROM usuario WHERE nivel_usuario = 2 ORDER BY nome_usuario ASC";
    $stmt = mysqli_stmt_init($con);
    mysqli_stmt_prepare($stmt, $sql);
    mysqli_stmt_execute($stmt);
    $ongs = mysqli_stmt_get_result($stmt);
?>