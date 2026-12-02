<?php
    require_once "../auth/auth_login_ong.php";
    require_once "../config/conecta.php";

    if($_SERVER["REQUEST_METHOD"] !== "POST"){
        header("location: ../pages/index.php");
        exit;
    }

    $id = filter_var($_POST["id_animal"] ?? "", FILTER_VALIDATE_INT);
    $id_ong = (int) $_SESSION["id_usuario"];

    if($id === false){
        header("location: ../pages/index.php");
        exit;
    }

    $pagina_form = "../pages/editar_animal.php?id=" . $id;

    //animal precisa existir e pertencer a essa ONG
    $stmt = mysqli_stmt_init($con);
    mysqli_stmt_prepare($stmt, "SELECT imagem_animal FROM animal WHERE id_animal = ? AND id_usuario = ?");
    mysqli_stmt_bind_param($stmt, "ii", $id, $id_ong);
    mysqli_stmt_execute($stmt);
    $atual = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    if(!$atual){
        $_SESSION["msg"] = "Animal não encontrado.";
        header("location: ../pages/index.php");
        exit;
    }

    $nome = trim($_POST["input_nome"] ?? "");
    $especie = trim($_POST["input_especie"] ?? "");
    $raca = trim($_POST["input_raca"] ?? "");
    $sexo = $_POST["sexo"] ?? "";
    $porte = $_POST["porte"] ?? "";
    $idade = $_POST["input_idade"] ?? "";
    $descricao = trim($_POST["input_descricao"] ?? "");
    $status = $_POST["input_status"] ?? "";

    $erro = "";
    if($nome === "" || $especie === "" || $raca === "" || $descricao === ""){
        $erro = "Preencha todos os campos";
    } elseif(!in_array($sexo, ["Macho", "Fêmea"], true)){
        $erro = "Selecione o sexo do animal";
    } elseif(!in_array($porte, ["Grande", "Médio", "Pequeno"], true)){
        $erro = "Selecione o porte do animal";
    } elseif(!in_array($status, ["disponivel", "reservado", "adotado"], true)){
        $erro = "Selecione um status válido";
    } elseif(filter_var($idade, FILTER_VALIDATE_INT, ["options" => ["min_range" => 0, "max_range" => 100]]) === false){
        $erro = "Informe uma idade de até 100";
    }
    $idade = (int) $idade;

    //foto opcional
    $arquivo = $_FILES["input_imagem"] ?? null;
    $enviou_imagem = $arquivo && $arquivo["error"] !== UPLOAD_ERR_NO_FILE;
    $ext = "";

    if($erro === "" && $enviou_imagem){
        if($arquivo["error"] !== UPLOAD_ERR_OK){
            $erro = "Não foi possível enviar a imagem.";
        } elseif($arquivo["size"] > 2 * 1024 * 1024){
            $erro = "A imagem deve ter no máximo 2 MB";
        } else {
            $permitidos = [IMAGETYPE_JPEG => "jpg", IMAGETYPE_PNG => "png", IMAGETYPE_WEBP => "webp"];
            $info = @getimagesize($arquivo["tmp_name"]);
            if($info === false || !isset($permitidos[$info[2]])){
                $erro = "Envie uma imagem JPG, PNG ou WEBP";
            } else {
                $ext = $permitidos[$info[2]];
            }
        }
    }

    if($erro !== ""){
        $_SESSION["msg"] = $erro;
        header("location: " . $pagina_form);
        exit;
    }

    //salva a nova foto se nao mantem a atual
    $pasta = "../uploads/animais/";
    $imagem = $atual["imagem_animal"];

    if($enviou_imagem){
        if(!is_dir($pasta)){
            mkdir($pasta, 0755, true);
        }
        $imagem = bin2hex(random_bytes(16)) . "." . $ext;

        if(!move_uploaded_file($arquivo["tmp_name"], $pasta . $imagem)){
            $_SESSION["msg"] = "Erro ao salvar a imagem";
            header("location: " . $pagina_form);
            exit;
        }
    }

    //atualiza
    $ok = false;
    try {
        $sql = "UPDATE animal SET nome_animal = ?, especie_animal = ?, raca_animal = ?, sexo_animal = ?, porte_animal = ?, idade_animal = ?, descricao_animal = ?, imagem_animal = ?, status_animal = ?
                WHERE id_animal = ? AND id_usuario = ?";
        $stmt = mysqli_stmt_init($con);
        mysqli_stmt_prepare($stmt, $sql);
        mysqli_stmt_bind_param($stmt, "sssssisssii", $nome, $especie, $raca, $sexo, $porte, $idade, $descricao, $imagem, $status, $id, $id_ong);
        mysqli_stmt_execute($stmt);
        $ok = true;
    } catch(mysqli_sql_exception $e){
        $ok = false;
    }

    if($ok){
        if($enviou_imagem && $atual["imagem_animal"] !== ""){
            $antiga = $pasta . basename($atual["imagem_animal"]);
            if(is_file($antiga)){
                unlink($antiga);
            }
        }
        header("location: ../pages/index.php#animais");
        exit;
    } else {
        if($enviou_imagem){
            unlink($pasta . $imagem);
        }
        $_SESSION["msg"] = "Erro ao salvar as alterações";
        header("location: " . $pagina_form);
        exit;
    }
?>