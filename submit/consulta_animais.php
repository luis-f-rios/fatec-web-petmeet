<?php
    if(!function_exists("h")){
        function h($texto){
            return htmlspecialchars($texto ?? '', ENT_QUOTES, 'UTF-8');
        }
    }

    // Campos permitidos para ordenação
    $ordens = [
        "codigo" => "a.id_animal",
        "nome" => "a.nome_animal",
        "especie" => "a.especie_animal",
        "raca" => "a.raca_animal",
        "sexo" => "a.sexo_animal",
        "porte" => "a.porte_animal",
        "idade" => "a.idade_animal",
        "status" => "a.status_animal",
        "ong" => "u.nome_usuario"
    ];

    // Recebe e valida a coluna
    $ordemAtual = $_GET["ordem"] ?? "nome";

    if(!array_key_exists($ordemAtual, $ordens)){
        $ordemAtual = "nome";
    }

    // Recebe e valida a direção
    $direcaoAtual = strtoupper($_GET["direcao"] ?? "ASC");

    if($direcaoAtual !== "ASC" && $direcaoAtual !== "DESC"){
        $direcaoAtual = "ASC";
    }

    // Monta a consulta
    $sql = "SELECT a.id_animal, a.nome_animal, a.especie_animal,
                   a.raca_animal, a.sexo_animal, a.porte_animal,
                   a.idade_animal, a.status_animal,
                   u.nome_usuario AS nome_ong
            FROM animal a
            INNER JOIN usuario u ON u.id_usuario = a.id_usuario
            ORDER BY " . $ordens[$ordemAtual] . " " . $direcaoAtual;

    $stmt = mysqli_stmt_init($con);
    mysqli_stmt_prepare($stmt, $sql);
    mysqli_stmt_execute($stmt);

    $animais = mysqli_stmt_get_result($stmt);
?>