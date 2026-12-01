<?php
    require_once "../auth/auth_login_usuario.php";
    require_once "../config/conecta.php";

    if((int) $_SESSION["nivel_usuario"] !== 3 || $_SERVER["REQUEST_METHOD"] !== "POST"){
        header("location: ../pages/index.php");
        exit;
    }

    $id_animal = filter_var($_POST["id_animal"] ?? "", FILTER_VALIDATE_INT);
    $mensagem = trim($_POST["input_mensagem"] ?? "");
    $id_usuario = (int) $_SESSION["id_usuario"];

    if($id_animal === false){
        header("location: ../pages/index.php");
        exit;
    }

    if($mensagem === "" || strlen($mensagem) > 1000){
        $_SESSION["msg"] = "Escreva uma mensagem de até 1000 caracteres.";
        header("location: ../pages/pedir_adocao.php?id=" . $id_animal);
        exit;
    }

    $sucesso = false;
    $motivo = "Não foi possível enviar o pedido.";

    try {
        mysqli_begin_transaction($con);

        //reserva o animal somente se ele ainda estiver disponivel
        $stmt = mysqli_stmt_init($con);
        mysqli_stmt_prepare($stmt, "UPDATE animal SET status_animal = 'reservado' WHERE id_animal = ? AND status_animal = 'disponivel'");
        mysqli_stmt_bind_param($stmt, "i", $id_animal);
        mysqli_stmt_execute($stmt);

        if(mysqli_stmt_affected_rows($stmt) !== 1){
            mysqli_rollback($con);
            $motivo = "Este animal não está mais disponível.";
        } else {
            //registra o pedido
            $stmt = mysqli_stmt_init($con);
            mysqli_stmt_prepare($stmt, "INSERT INTO adocao(mensagem_adocao, id_animal, id_usuario) VALUES (?,?,?)");
            mysqli_stmt_bind_param($stmt, "sii", $mensagem, $id_animal, $id_usuario);
            mysqli_stmt_execute($stmt);

            mysqli_commit($con);
            $sucesso = true;
        }
    } catch(mysqli_sql_exception $e){
        mysqli_rollback($con);
    }

    if($sucesso){
        header("location: ../pages/meus_pedidos.php");
    } else {
        $_SESSION["msg"] = $motivo;
        header("location: ../pages/index.php");
    }
    exit;
?>