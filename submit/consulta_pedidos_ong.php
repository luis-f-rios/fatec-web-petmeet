<?php
    $id_ong = $_SESSION["id_usuario"];

    //busca os pedidos dos animais cadastrados pela ong
    $sql = "SELECT adocao.*, animal.nome_animal, usuario.nome_usuario
            FROM adocao INNER JOIN animal ON adocao.id_animal = animal.id_animal
            INNER JOIN usuario ON adocao.id_usuario = usuario.id_usuario WHERE animal.id_usuario = ?
            ORDER BY adocao.data_adocao DESC";

    $stmt = mysqli_prepare($con, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id_ong);
    mysqli_stmt_execute($stmt);
    $pedidos = mysqli_stmt_get_result($stmt);
?>