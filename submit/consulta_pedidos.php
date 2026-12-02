
<?php
    if(!function_exists("h")){
        function h($texto){
            return htmlspecialchars($texto ?? '', ENT_QUOTES, 'UTF-8');
        }
    }

    // Campos permitidos para ordenação
    $ordens = [
        "codigo" => "ad.id_adocao",
        "animal" => "a.nome_animal",
        "adotante" => "u.nome_usuario",
        "email" => "u.email_usuario",
        "data" => "ad.data_adocao",
        "status" => "ad.status_adocao"
    ];

    // Recebe e valida a coluna
    $ordemAtual = $_GET["ordem"] ?? "animal";

    if(!array_key_exists($ordemAtual, $ordens)){
        $ordemAtual = "animal";
    }

    // Recebe e valida a direção
    $direcaoAtual = strtoupper($_GET["direcao"] ?? "ASC");

    if($direcaoAtual !== "ASC" && $direcaoAtual !== "DESC"){
        $direcaoAtual = "ASC";
    }

    // Monta a consulta
    $sql = "SELECT ad.id_adocao, a.nome_animal,
                   u.nome_usuario AS nome_adotante,
                   u.email_usuario, ad.status_adocao,
                   DATE_FORMAT(ad.data_adocao, '%d/%m/%Y %H:%i') AS data_formatada,
                   ad.mensagem_adocao
            FROM adocao ad
            INNER JOIN animal a ON a.id_animal = ad.id_animal
            INNER JOIN usuario u ON u.id_usuario = ad.id_usuario
            ORDER BY " . $ordens[$ordemAtual] . " " . $direcaoAtual;

    $stmt = mysqli_stmt_init($con);
    mysqli_stmt_prepare($stmt, $sql);
    mysqli_stmt_execute($stmt);

    $adocoes = mysqli_stmt_get_result($stmt);
?>
