<?php
    function h($texto){
        return htmlspecialchars($texto ?? '', ENT_QUOTES, 'UTF-8');
    }

    $id_usuario = (int) $_SESSION["id_usuario"];

    $sql = "SELECT ad.id_adocao, a.nome_animal, a.especie_animal, u.nome_usuario AS nome_ong, ad.status_adocao, DATE_FORMAT(ad.data_adocao, '%d/%m/%Y %H:%i') AS data_formatada, ad.mensagem_adocao
            FROM adocao ad INNER JOIN animal a ON a.id_animal = ad.id_animal INNER JOIN usuario u ON u.id_usuario = a.id_usuario
            WHERE ad.id_usuario = ? ORDER BY ad.data_adocao DESC";
    $stmt = mysqli_stmt_init($con);
    mysqli_stmt_prepare($stmt, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id_usuario);
    mysqli_stmt_execute($stmt);
    $pedidos = mysqli_stmt_get_result($stmt);

    $cores = ["pendente" => "text-bg-warning", "aprovado" => "text-bg-success", "recusado" => "text-bg-danger"];
?>