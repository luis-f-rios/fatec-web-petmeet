<?php
    require_once "../config/conecta.php";
    require_once "../auth/auth_login_admin.php";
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
    <title>Cadastrar ONG | PetMeet</title>
</head>
<body class="d-flex flex-column min-vh-100">
    <?php include "../includes/header.php"; ?>

    <main class="flex-grow-1 tag-wrap pb-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12 col-md-10 col-lg-8">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="index.php">Início</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Cadastrar ONG</li>
                        </ol>
                    </nav>

                    <div class="tag-card">
                        <h1 class="h3 text-center">Cadastrar ONG</h1>
                        <p class="text-center text-secondary mb-4">A ONG usará o e-mail e a senha informados abaixo para entrar no sistema.</p>

                        <form action="../submit/submit_cadastro_ong.php" method="post">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label" for="input_nome">Nome da ONG</label>
                                    <input class="form-control" type="text" name="input_nome" id="input_nome" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label" for="input_email">E-mail de acesso</label>
                                    <input class="form-control" type="email" name="input_email" id="input_email" placeholder="contato@ong.org" autocomplete="off" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label" for="input_telefone">Telefone</label>
                                    <input class="form-control" type="tel" name="input_telefone" id="input_telefone" placeholder="(16) 3333-0000" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label" for="input_senha">Senha de acesso</label>
                                    <input class="form-control" type="password" name="input_senha" id="input_senha" autocomplete="new-password" required>
                                </div>

                                <div class="col-12">
                                    <label class="form-label" for="input_endereco">Endereço</label>
                                    <input class="form-control" type="text" name="input_endereco" id="input_endereco" placeholder="Rua, número, bairro, cidade" required>
                                </div>
                            </div>

                            <div class="d-flex flex-column flex-sm-row gap-2 justify-content-end mt-4">
                                <a class="btn btn-outline-secondary btn-lg" href="index.php">Cancelar</a>
                                <input class="btn btn-primary btn-lg" type="submit" name="enviar_cadastro" id="enviar_cadastro" value="Cadastrar ONG">
                            </div>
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
