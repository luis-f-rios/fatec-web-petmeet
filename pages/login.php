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
    <title>Acesse sua conta | PetMeet</title>
</head>
<body class="d-flex flex-column min-vh-100">
    <?php include "../includes/header.php"; ?>

    <?php
        //mensagem de erro gravada por submit_login.php (exibida uma vez)
        $msg = $_SESSION['msg'] ?? null;
        unset($_SESSION['msg']);
    ?>
    <main class="flex-grow-1 tag-wrap pb-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12 col-sm-10 col-md-7 col-lg-5">
                    <div class="tag-card">
                        <h1 class="h3 text-center">Acesse sua conta</h1>
                        <p class="text-center text-secondary mb-4">Entre para acompanhar seus pedidos de adoção.</p>

                        <?php if($msg){ ?>
                            <div class="alert alert-danger" role="alert"><?= htmlspecialchars($msg, ENT_QUOTES, 'UTF-8') ?></div>
                        <?php } ?>

                        <form action="../submit/submit_login.php" method="post">
                            <div class="mb-3">
                                <label class="form-label" for="input_email">E-mail</label>
                                <input class="form-control" type="email" name="input_email" id="input_email" placeholder="voce@email.com" autocomplete="email" required>
                            </div>

                            <div class="mb-4">
                                <label class="form-label" for="input_senha">Senha</label>
                                <input class="form-control" type="password" name="input_senha" id="input_senha" autocomplete="current-password" required>
                            </div>

                            <input class="btn btn-primary btn-lg w-100" type="submit" name="enviar_login" id="enviar_login" value="Acessar">
                        </form>

                        <p class="text-center mt-4 mb-0">Ainda não tem conta? <a href="cadastro.php">Criar conta</a></p>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <?php include "../includes/footer.php"; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script>
</body>
</html>
