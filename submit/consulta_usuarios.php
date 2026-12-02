
<?php
    if(!function_exists("h")){
        function h($texto){
            return htmlspecialchars($texto ?? '', ENT_QUOTES, 'UTF-8');
        }
    }

    // Campos permitidos para ordenação
    $ordens = [
        "codigo" => "id_usuario",
        "nome" => "nome_usuario",
        "email" => "email_usuario",
        "telefone" => "telefone_usuario"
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
    $sql = "SELECT id_usuario, nome_usuario, email_usuario,
                   telefone_usuario, nivel_usuario
            FROM usuario
            WHERE nivel_usuario = 3
            ORDER BY " . $ordens[$ordemAtual] . " " . $direcaoAtual;

    $stmt = mysqli_stmt_init($con);
    mysqli_stmt_prepare($stmt, $sql);
    mysqli_stmt_execute($stmt);

    $usuarios = mysqli_stmt_get_result($stmt);
?>
