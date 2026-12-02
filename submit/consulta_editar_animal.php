<?php
    function h($texto){
        return htmlspecialchars($texto ?? '', ENT_QUOTES, 'UTF-8');
    }

    $id = filter_var($_GET["id"] ?? "", FILTER_VALIDATE_INT);
    $id_ong = (int) $_SESSION["id_usuario"];
    $animal = null;

    //so carrega o animal se ele for dessa ong
    if($id !== false){
        $sql = "SELECT id_animal, nome_animal, especie_animal, raca_animal, sexo_animal, porte_animal, idade_animal, descricao_animal, imagem_animal, status_animal
                FROM animal WHERE id_animal = ? AND id_usuario = ?";
        $stmt = mysqli_stmt_init($con);
        mysqli_stmt_prepare($stmt, $sql);
        mysqli_stmt_bind_param($stmt, "ii", $id, $id_ong);
        mysqli_stmt_execute($stmt);
        $animal = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    }

    if(!$animal){
        $_SESSION["msg"] = "Animal não encontrado.";
        header("location: index.php");
        exit;
    }
?>