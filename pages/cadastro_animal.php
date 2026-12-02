<?php
    require_once "../config/conecta.php";
    require_once "../auth/auth_login_ong.php";
    if(session_status() === PHP_SESSION_NONE){
        session_start();
    }
    include "../includes/header.php";
    
    $msg = $_SESSION['msg'] ?? null;
    unset($_SESSION['msg']);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,600..800&family=Nunito+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="../css/css.css" rel="stylesheet">
    <title>Cadastrar Animal</title>
</head>
<body class="d-flex flex-column min-vh-100">
    <main class="flex-grow-1 tag-wrap pb-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12 col-sm-10 col-md-8 col-lg-6">
                    <div class="tag-card">
                        <h1 class="h3 text-center">Cadastrar Animal</h1>

                        <?php if($msg){ ?>
                            <div class="alert alert-danger" role="alert"><?= htmlspecialchars($msg, ENT_QUOTES, 'UTF-8') ?></div>
                        <?php } ?>

                        <form action="../submit/submit_cadastro_animal.php" enctype="multipart/form-data" method="post">
                            <div class="mb-3">
                                <label class="form-label" for="input_nome">Nome</label>
                                <input class="form-control" type="text" name="input_nome" id="input_nome" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label" for="input_especie">Espécie</label>
                                <input class="form-control" type="text" name="input_especie" id="input_especie" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label" for="input_raca">Raça</label>
                                <input class="form-control" type="text" name="input_raca" id="input_raca" required>
                            </div>

                            <label class="form-label" for="sexo">Sexo</label>
                            <br>
                            <input type="radio" name="sexo" id="sexo_macho" value="Macho" class="me-2" required>Macho
                            <br>
                            <input type="radio" name="sexo" id="sexo_femea" value="Fêmea" class="me-2" required>Fêmea
                            <br><br>

                            <label class="form-label" for="porte">Porte</label>
                            <br>
                            <input type="radio" name="porte" id="porte_grande" value="Grande" class="me-2" required>Grande
                            <br>
                            <input type="radio" name="porte" id="porte_medio" value="Médio" class="me-2" required>Médio
                            <br>
                            <input type="radio" name="porte" id="porte_pequeno" value="Pequeno" class="me-2" required>Pequeno
                            <br><br>

                            <div class="mb-3">
                                <label class="form-label" for="input_idade">Idade</label>
                                <input class="form-control" type="number" name="input_idade" id="input_idade" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label" for="input_descricao">Descrição</label>
                                <input class="form-control" type="text" name="input_descricao" id="input_descricao" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label" for="input_imagem">Imagem</label>
                                <input class="form-control" type="file" name="input_imagem" id="input_imagem" required>
                            </div>

                            <input class="btn btn-primary btn-lg w-100" type="submit" name="enviar_cadastro" id="enviar_cadastro" value="Criar">
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <?php include "../includes/footer.php"; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script>
</body>
</html>
