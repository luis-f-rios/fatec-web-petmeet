<?php
    session_start();
    require_once "../config/conecta.php";

    $nome = $_POST["input_nome"];
    $email = $_POST["input_email"];
    $telefone = $_POST["input_telefone"];
    $endereco = $_POST["input_endereco"];
    $senha = $_POST["input_senha"];
    $nivel = 2;

    //salt a partir do email
    $salt = hash("sha256", $email);
    //SHA-256(senha + salt)
    $senhaCriptografada = hash("sha256", $senha . $salt);

    $sql = "INSERT INTO usuario(nome_usuario, senha_usuario, salt_usuario, email_usuario, telefone_usuario, endereco_usuario, nivel_usuario) VALUES (?,?,?,?,?,?,?)";
    $stmt = mysqli_stmt_init($con);
    mysqli_stmt_prepare($stmt, $sql);
    mysqli_stmt_bind_param($stmt, "ssssssi", $nome, $senhaCriptografada, $salt, $email, $telefone, $endereco, $nivel);

    mysqli_stmt_execute($stmt);
    $qtd = mysqli_stmt_affected_rows($stmt);
    $ult = mysqli_insert_id($con);

    //cria sessão de login
    if($qtd == 1){
        session_regenerate_id(true);
        $_SESSION['id_usuario'] = $ult;
        $_SESSION['nome_usuario'] = $nome;
        $_SESSION['nivel_usuario'] = $nivel;
        header("location: ../pages/index.php");
        exit;
    }
?>