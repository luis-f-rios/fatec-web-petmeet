<?php
    function h($texto){
        return htmlspecialchars($texto ?? '', ENT_QUOTES, 'UTF-8');
    }

    $id = filter_var($_GET["id"] ?? "", FILTER_VALIDATE_INT);
    $animal = null;
    if($id !== false){
        $sql = "SELECT a.id_animal, a.nome_animal, a.especie_animal, a.raca_animal, a.sexo_animal, a.porte_animal, a.idade_animal, a.descricao_animal, a.imagem_animal, u.nome_usuario AS nome_ong
                FROM animal a
                INNER JOIN usuario u ON u.id_usuario = a.id_usuario
                WHERE a.id_animal = ? AND a.status_animal = 'disponivel'";
        $stmt = mysqli_stmt_init($con);
        mysqli_stmt_prepare($stmt, $sql);
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        $animal = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    }

    if(!$animal){
        $_SESSION["msg"] = "Este animal não está disponível.";
        header("location: index.php");
        exit;
    }

    $msg = $_SESSION["msg"] ?? null;
    unset($_SESSION["msg"]);
?>