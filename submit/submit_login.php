<?php
    session_start();
    require_once "../config/conecta.php";

    $email = $_POST["input_email"];
    $senha = $_POST["input_senha"];

    $sql = "SELECT id_usuario, nome_usuario, senha_usuario, salt_usuario, nivel_usuario FROM usuario WHERE email_usuario = ?";
    $stmt = mysqli_stmt_init($con);
    mysqli_stmt_prepare($stmt, $sql);
    mysqli_stmt_bind_param($stmt, "s", $email);

    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($res);//array com a linha ou null se não achou

    //refaz SHA-256 com o salt guardado no banco e compara
    if($user && hash_equals($user['senha_usuario'], hash("sha256", $senha . $user['salt_usuario']))){
        //cria sessao de login
        session_regenerate_id(true);
        $_SESSION['id_usuario'] = $user['id_usuario'];
        $_SESSION['nome_usuario'] = $user['nome_usuario'];
        $_SESSION['nivel_usuario'] = $user['nivel_usuario'];
        header("location: ../pages/index.php");
        exit;
    } else {
        $_SESSION['msg'] = "E-mail ou senha incorretos";
        header("location: ../pages/login.php");
        exit;
    }
?>