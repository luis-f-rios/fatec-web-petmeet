<?php
    if(!function_exists("h")){
        function h($texto){
            return htmlspecialchars($texto ?? '', ENT_QUOTES, 'UTF-8');
        }
    }

    $sql = "SELECT ad.id_adocao, a.nome_animal, u.nome_usuario AS nome_adotante, u.email_usuario, ad.status_adocao, DATE_FORMAT(ad.data_adocao, '%d/%m/%Y %H:%i') AS data_formatada, ad.mensagem_adocao
            FROM adocao ad INNER JOIN animal a ON a.id_animal = ad.id_animal INNER JOIN usuario u ON u.id_usuario = ad.id_usuario ORDER BY a.nome_animal ASC, u.nome_usuario ASC";
    $stmt = mysqli_stmt_init($con);
    mysqli_stmt_prepare($stmt, $sql);
    mysqli_stmt_execute($stmt);
    $adocoes = mysqli_stmt_get_result($stmt);
?>