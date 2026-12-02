<?php
    require_once "../auth/auth_login_ong.php";
    require_once "../config/conecta.php";

    if($_SERVER["REQUEST_METHOD"] !== "POST"){
        header("location: ../pages/pedidos_ong.php");
        exit;
    }

    $id_adocao = filter_var($_POST["id_adocao"] ?? "", FILTER_VALIDATE_INT);
    $acao = $_POST["acao"] ?? "";
    $id_ong = (int) $_SESSION["id_usuario"];

    if($id_adocao === false || !in_array($acao, ["aceitar", "recusar"], true)){
        header("location: ../pages/pedidos_ong.php");
        exit;
    }

    function executa($con, $sql, $tipos, ...$params){
        $stmt = mysqli_stmt_init($con);
        mysqli_stmt_prepare($stmt, $sql);
        mysqli_stmt_bind_param($stmt, $tipos, ...$params);
        mysqli_stmt_execute($stmt);
        return $stmt;
    }

    $ok = false;
    $texto = "Não foi possível responder ao pedido";

    try {
        //o pedido precisa ser de um animal dessa ong e ainda estar pendente
        $stmt = executa($con, "SELECT ad.id_animal FROM adocao ad INNER JOIN animal a ON a.id_animal = ad.id_animal WHERE ad.id_adocao = ? AND a.id_usuario = ? AND ad.status_adocao = 'pendente'", "ii", $id_adocao, $id_ong);
        $pedido = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

        if(!$pedido){
            $texto = "Pedido não encontrado ou já respondido.";
        } else {
            $id_animal = (int) $pedido["id_animal"];
            $novo_status_pedido = ($acao === "aceitar") ? "aprovado" : "recusado";
            $novo_status_animal = ($acao === "aceitar") ? "adotado" : "disponivel";

            mysqli_begin_transaction($con);

            executa($con, "UPDATE adocao SET status_adocao = ? WHERE id_adocao = ?", "si", $novo_status_pedido, $id_adocao);
            executa($con, "UPDATE animal SET status_animal = ? WHERE id_animal = ? AND id_usuario = ?", "sii", $novo_status_animal, $id_animal, $id_ong);

            //ao aceitar os outros pedidos pendentes do mesmo animal são recusados
            if($acao === "aceitar"){
                executa($con, "UPDATE adocao SET status_adocao = 'recusado' WHERE id_animal = ? AND status_adocao = 'pendente'", "i", $id_animal);
            }

            mysqli_commit($con);
            $ok = true;
            $texto = ($acao === "aceitar") ? "pedido aceito animal agora está como adotado" : "pedido recusado o animal voltou a ficar disponível";
        }
    } catch(mysqli_sql_exception $e){
        mysqli_rollback($con);
        $ok = false;
    }

    $_SESSION["msg"] = $texto;
    $_SESSION["msg_tipo"] = $ok ? "success" : "danger";
    header("location: ../pages/pedidos_ong.php");
    exit;
?>