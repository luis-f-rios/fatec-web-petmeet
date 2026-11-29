<?php
    require_once "../auth/auth_login_ong.php";
    require_once "../config/conecta.php";

    if($_SERVER["REQUEST_METHOD"] !== "POST"){
        header("location: ../pages/cadastro_animal.php");
        exit;
    }

    $nome = $_POST["input_nome"];
    $especie = $_POST["input_especie"];
    $raca = $_POST["input_raca"];
    $sexo = $_POST["sexo"];
    $porte = $_POST["porte"];
    $idade = $_POST["input_idade"];
    $descricao = $_POST["input_descricao"];
    $id_ong = (int) $_SESSION["id_usuario"];

    $erro = "";
    if($nome === "" || $especie === "" || $raca === "" || $descricao === ""){
        $erro = "Preencha todos os campos.";
    } elseif(!in_array($sexo, ["Macho", "Fêmea"], true)){
        $erro = "Selecione o sexo do animal.";
    } elseif(!in_array($porte, ["Grande", "Médio", "Pequeno"], true)){
        $erro = "Selecione o porte do animal.";
    } elseif(filter_var($idade, FILTER_VALIDATE_INT, ["options" => ["min_range" => 0, "max_range" => 150]]) === false){
        $erro = "Informe uma idade válida.";
    }

    $arquivo = $_FILES["input_imagem"];
    $ext = "";
    if($erro === ""){
        if(!$arquivo || $arquivo["error"] !== UPLOAD_ERR_OK){
            $erro = "Não foi possível enviar a imagem.";
        } elseif($arquivo["size"] > 2 * 1024 * 1024){
            $erro = "A imagem deve ter no máximo 2 MB.";
        } else {
            $permitidos = [IMAGETYPE_JPEG => "jpg", IMAGETYPE_PNG => "png", IMAGETYPE_WEBP => "webp"];
            $info = @getimagesize($arquivo["tmp_name"]);
            if($info === false || !isset($permitidos[$info[2]])){
                $erro = "Envie uma imagem JPG, PNG ou WEBP.";
            } else {
                $ext = $permitidos[$info[2]];
            }
        }
    }

    if($erro !== ""){
        $_SESSION["msg"] = $erro;
        header("location: " . "../pages/cadastro_animal.php");
        exit;
    }

    $pasta = "../uploads/animais/";
    if(!is_dir($pasta)){
        mkdir($pasta, 0755, true);
    }
    $nome_arquivo = bin2hex(random_bytes(16)) . "." . $ext;

    if(!move_uploaded_file($arquivo["tmp_name"], $pasta . $nome_arquivo)){
        $_SESSION["msg"] = "Erro ao salvar a imagem.";
        header("location: " . "../pages/cadastro_animal.php");
        exit;
    }

    $qtd = 0;
    try {
        $sql = "INSERT INTO animal(nome_animal, especie_animal, raca_animal, sexo_animal, porte_animal, idade_animal, descricao_animal, imagem_animal, id_usuario) VALUES (?,?,?,?,?,?,?,?,?)";
        $stmt = mysqli_stmt_init($con);
        mysqli_stmt_prepare($stmt, $sql);
        mysqli_stmt_bind_param($stmt, "sssssissi", $nome, $especie, $raca, $sexo, $porte, $idade, $descricao, $nome_arquivo, $id_ong);
        mysqli_stmt_execute($stmt);
        $qtd = mysqli_stmt_affected_rows($stmt);
    } catch(mysqli_sql_exception $e){
        $qtd = 0;
    }

    if($qtd == 1){
        header("location: ../pages/index.php");
        exit;
    } else {
        unlink($pasta . $nome_arquivo); //não deixa imagem órfa
        $_SESSION["msg"] = "Erro ao cadastrar o animal.";
        header("location: " . "../pages/cadastro_animal.php");
        exit;
    }
?>