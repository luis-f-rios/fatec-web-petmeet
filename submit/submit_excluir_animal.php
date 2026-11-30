<?php
    require_once "../auth/auth_login_admin.php"; //só administrador (nível 1)
    require_once "../config/conecta.php";

    if($_SERVER["REQUEST_METHOD"] !== "POST"){
        header("location: ../pages/index.php");
        exit;
    }

    $id = filter_var($_POST["id_animal"] ?? "", FILTER_VALIDATE_INT);
    if($id === false){
        header("location: ../pages/index.php");
        exit;
    }

    try {
        //busca o nome da imagem antes de apagar o registro
        $stmt = mysqli_stmt_init($con);
        mysqli_stmt_prepare($stmt, "SELECT imagem_animal FROM animal WHERE id_animal = ?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        $animal = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

        if($animal){
            $stmt = mysqli_stmt_init($con);
            mysqli_stmt_prepare($stmt, "DELETE FROM animal WHERE id_animal = ?");
            mysqli_stmt_bind_param($stmt, "i", $id);
            mysqli_stmt_execute($stmt);
            $qtd = mysqli_stmt_affected_rows($stmt);

            //remove o arquivo da pasta uploads
            if($qtd == 1 && !empty($animal["imagem_animal"])){
                $arquivo = "../uploads/animais/" . basename($animal["imagem_animal"]);
                if(is_file($arquivo)){
                    unlink($arquivo);
                }
            }
        }
    } catch(mysqli_sql_exception $e){
        //falha ao excluir: volta para a página inicial sem alterar nada
    }

    header("location: ../pages/index.php");
    exit;
?>