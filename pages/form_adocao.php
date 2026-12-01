<?php
    require_once "../config/conecta.php";
    require_once "../auth/auth_login_usuario.php";
    require_once "../submit/consulta_form_adocao.php";
    include "../includes/header.php";

    if((int) $_SESSION["nivel_usuario"] !== 3){
        header("location: index.php");
        exit;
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
    <title>Pedir adoção | PetMeet</title>
</head>
<body class="d-flex flex-column min-vh-100">

    <main class="flex-grow-1 py-4 py-md-5">
        <div class="container">

            <div class="row g-4">
                <div class="col-lg-5">
                    <article class="card animal-card">
                        <div class="animal-photo">
                            <img src="../uploads/animais/<?= h($animal['imagem_animal']) ?>" alt="Foto de <?= h($animal['nome_animal']) ?>">
                        </div>
                        <div class="card-body">
                            <h2 class="h4"><?= h($animal['nome_animal']) ?></h2>
                            <p class="text-secondary small mb-2"><?= h($animal['especie_animal']) ?>, <?= h($animal['raca_animal']) ?></p>
                            <div class="d-flex flex-wrap gap-2 mb-3">
                                <span class="badge animal-tag"><?= h($animal['sexo_animal']) ?></span>
                                <span class="badge animal-tag"><?= h($animal['porte_animal']) ?></span>
                                <span class="badge animal-tag"><?= (int) $animal['idade_animal'] ?> <?= (int) $animal['idade_animal'] === 1 ? 'ano' : 'anos' ?></span>
                            </div>
                            <p><?= h($animal['descricao_animal']) ?></p>
                            <p class="text-secondary small mb-0">ONG: <?= h($animal['nome_ong']) ?></p>
                        </div>
                    </article>
                </div>

                <div class="col-lg-7">
                    <div class="tag-card">
                        <h1 class="h3 text-center">Pedido de adoção</h1>
                        <p class="text-center text-secondary mb-4">Sua mensagem será enviada à ONG responsável.</p>

                        <?php if($msg){ ?>
                            <div class="alert alert-danger" role="alert"><?= h($msg) ?></div>
                        <?php } ?>

                        <form action="../submit/submit_form_adocao.php" method="post">
                            <input type="hidden" name="id_animal" value="<?= (int) $animal['id_animal'] ?>">

                            <div class="mb-4">
                                <label class="form-label" for="input_mensagem">Por que você quer adotar <?= h($animal['nome_animal']) ?>?</label>
                                <textarea class="form-control" name="input_mensagem" id="input_mensagem" rows="6" maxlength="1000" required></textarea>
                            </div>

                            <div class="d-flex flex-column flex-sm-row gap-2 justify-content-end">
                                <a class="btn btn-outline-secondary btn-lg" href="index.php">Cancelar</a>
                                <input class="btn btn-primary btn-lg" type="submit" name="enviar_pedido" id="enviar_pedido" value="Enviar pedido">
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