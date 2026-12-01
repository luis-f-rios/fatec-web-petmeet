<?php
    if(!function_exists("h")){
        function h($texto){
            return htmlspecialchars($texto ?? '', ENT_QUOTES, 'UTF-8');
        }
    }

    $sql = "SELECT a.id_animal, a.nome_animal, a.especie_animal, a.raca_animal, a.sexo_animal, a.porte_animal, a.idade_animal, a.status_animal, u.nome_usuario AS nome_ong
            FROM animal a INNER JOIN usuario u ON u.id_usuario = a.id_usuario ORDER BY a.nome_animal ASC";
    $stmt = mysqli_stmt_init($con);
    mysqli_stmt_prepare($stmt, $sql);
    mysqli_stmt_execute($stmt);
    $animais = mysqli_stmt_get_result($stmt);
?>