<?php
    function h($texto){
        return htmlspecialchars($texto ?? '', ENT_QUOTES, 'UTF-8');
    }

    $msg = $_SESSION["msg"] ?? null;
    unset($_SESSION["msg"]);

    //animais do mais novo para o mais antigo
    //inner join pra relacionar animal e ong que adicionou ele
    $sql = "SELECT a.id_animal, a.nome_animal, a.especie_animal, a.raca_animal, a.sexo_animal, a.porte_animal, a.idade_animal, a.descricao_animal, a.imagem_animal, a.status_animal, a.id_usuario, u.nome_usuario AS nome_ong
        FROM animal a INNER JOIN usuario u ON u.id_usuario = a.id_usuario ORDER BY (a.status_animal = 'disponivel') DESC, a.id_animal DESC";
    $stmt = mysqli_stmt_init($con);
    mysqli_stmt_prepare($stmt, $sql);
    mysqli_stmt_execute($stmt);
    $animais = mysqli_stmt_get_result($stmt);
?>