<?php
    require_once "../auth/auth_login_admin.php";

    require_once "../config/conecta.php";

    $retornos = [
        "usuario" => "../pages/relatorio_usuarios.php",
        "ong" => "../pages/relatorio_ongs.php",
        "animal" => "../pages/relatorio_animais.php",
        "adocao" => "../pages/relatorio_pedidos_adocao.php"
    ];

    $tipo = $_POST["tipo"];
    $id = filter_var($_POST["id"] ?? "", FILTER_VALIDATE_INT);

    if($_SERVER["REQUEST_METHOD"] !== "POST" || !isset($retornos[$tipo]) || $id === false){
        header("location: ../pages/index.php");
        exit;
    }

    //unico parametro inteiro e devolve linhas afetadas
    function executa($con, $sql, $id){
        $stmt = mysqli_stmt_init($con);
        mysqli_stmt_prepare($stmt, $sql);
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        return mysqli_stmt_affected_rows($stmt);
    }

    //mensagens de erro
    $ok = false;
    $texto = "Não foi possível excluir o registro.";

    try {
        mysqli_begin_transaction($con);

        if($tipo === "usuario"){
            //deixa os animais como disponivel que esse usuario reservou
            executa($con, "UPDATE animal SET status_animal = 'disponivel' WHERE status_animal = 'reservado' AND id_animal IN (SELECT id_animal FROM adocao WHERE id_usuario = ? AND status_adocao = 'pendente')", $id);
        
            $ok = executa($con, "DELETE FROM usuario WHERE id_usuario = ? AND nivel_usuario = 3", $id) === 1;
        }

        if($tipo === "ong"){
            $ok = executa($con, "DELETE FROM usuario WHERE id_usuario = ? AND nivel_usuario = 2", $id) === 1;
        }

        if($tipo === "animal"){
            $stmt = mysqli_stmt_init($con);
            mysqli_stmt_prepare($stmt, "SELECT imagem_animal FROM animal WHERE id_animal = ?");
            mysqli_stmt_bind_param($stmt, "i", $id);
            mysqli_stmt_execute($stmt);
            $animal = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

            $ok = executa($con, "DELETE FROM animal WHERE id_animal = ?", $id) === 1;
            $imagem = $animal["imagem_animal"] ?? "";
        }

        if($tipo === "adocao"){
            //se o pedido ainda estava pendenteo animal volta a ficar disponivel
            executa($con, "UPDATE animal SET status_animal = 'disponivel' WHERE status_animal = 'reservado' AND id_animal IN (SELECT id_animal FROM adocao WHERE id_adocao = ? AND status_adocao = 'pendente')", $id);
            $ok = executa($con, "DELETE FROM adocao WHERE id_adocao = ?", $id) === 1;
        }

        if($ok){
            mysqli_commit($con);
            $texto = "Registro excluído com sucesso.";

            if($tipo === "animal" && $imagem !== ""){
                $arquivo = "../uploads/animais/" . basename($imagem);
                if(is_file($arquivo)){
                    unlink($arquivo);
                }
            }
        } else {
            mysqli_rollback($con);
        }
    }catch(mysqli_sql_exception $e){
        mysqli_rollback($con);
        $ok = false;
        if($tipo === "ong"){
            $texto = "Esta ONG possui animais cadastrados, exclua os animais primeiro";
        }
    }

    $_SESSION["msg"] = $texto;
    $_SESSION["msg_tipo"] = $ok ? "success" : "danger";
    header("location: " . $retornos[$tipo]);
    exit;
?>