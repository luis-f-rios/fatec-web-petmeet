<?php
    require_once "../config/conecta.php";
    if(session_status() === PHP_SESSION_NONE){
        session_start();
    }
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
    <title>Crie sua conta | PetMeet</title>
</head>
<body class="d-flex flex-column min-vh-100">
    <?php include "../includes/header.php"; ?>

    <main class="flex-grow-1 tag-wrap pb-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12 col-sm-10 col-md-8 col-lg-6">
                    <div class="tag-card">
                        <h1 class="h3 text-center">Crie sua conta</h1>
                        <p class="text-center text-secondary mb-4">Com a conta você envia pedidos de adoção e acompanha as respostas das ONGs.</p>

                        <form action="../submit/submit_cadastro.php" method="post">
                            <div class="mb-3">
                                <label class="form-label" for="input_nome">Nome completo</label>
                                <input class="form-control" type="text" name="input_nome" id="input_nome" autocomplete="name" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label" for="input_email">E-mail</label>
                                <input class="form-control" type="email" name="input_email" id="input_email" placeholder="voce@email.com" autocomplete="email" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label" for="input_telefone">Telefone</label>
                                <input class="form-control" type="tel" name="input_telefone" id="input_telefone" placeholder="(16) 99999-0000" autocomplete="tel" required>
                            </div>

                            <div class="mb-4">
                                <label class="form-label" for="input_senha">Senha</label>
                                <input class="form-control" type="password" name="input_senha" id="input_senha" autocomplete="new-password" required>
                            </div>

                            <input class="btn btn-primary btn-lg w-100" type="submit" name="enviar_cadastro" id="enviar_cadastro" value="Criar conta">
                        </form>

                        <p class="text-center mt-4 mb-0">Já tem conta? <a href="login.php">Acessar</a></p>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <?php include "../includes/footer.php"; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script>
</body>
</html>
