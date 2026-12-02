<?php
    require_once "../config/conecta.php";
    require_once "../submit/consulta_todos_animais_index.php";
    if(session_status() === PHP_SESSION_NONE){
        session_start();
    }

    include "../includes/header.php";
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
    <title>Início | PetMeet</title>
</head>
<body class="d-flex flex-column min-vh-100">
    <main class="flex-grow-1 py-4 py-md-5">
        <div class="container">

            <?php if($msg){ ?>
                <div class="alert alert-warning" role="alert"><?= h($msg) ?></div>
            <?php } ?>

            <section id="animais" class="pt-2">
                <h2 class="mb-5">Animais para adoção</h2>

                <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
                    <?php if(mysqli_num_rows($animais) === 0){ ?>
                        <div class="col-12">
                            <div class="alert alert-light border text-center mb-0">Nenhum animal disponível no momento</div>
                        </div>
                    <?php } ?>

                    <?php while($animal = mysqli_fetch_assoc($animais)){ ?>
                        <!--ver se o animal esta disponivel-->
                        <?php $disponivel = ($animal['status_animal'] === 'disponivel'); ?>

                        <div class="col">
                            <article class="card animal-card h-100 <?= $disponivel ? '' : 'indisponivel' ?>">
                                <div class="animal-photo">
                                    <img src="../uploads/animais/<?= h($animal['imagem_animal']) ?>" alt="Foto de <?= h($animal['nome_animal']) ?>">
                                </div>
                                <div class="card-body d-flex flex-column">
                                    <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                                        <h3 class="h5 mb-0"><?= h($animal['nome_animal']) ?></h3>

                                        <span class="badge <?= $disponivel ? 'animal-status' : ($cores_status[$animal['status_animal']] ?? 'text-bg-secondary') ?>">
                                            <?= $disponivel ? 'Disponível' : h(ucfirst($animal['status_animal'])) ?>
                                        </span>

                                    </div>
                                    <p class="text-secondary small mb-2"><?= h($animal['especie_animal']) ?>, <?= h($animal['raca_animal']) ?></p>
                                    <div class="d-flex flex-wrap gap-2 mb-3">
                                        <span class="badge animal-tag"><?= h($animal['sexo_animal']) ?></span>
                                        <span class="badge animal-tag"><?= h($animal['porte_animal']) ?></span>
                                        <span class="badge animal-tag"><?= (int) $animal['idade_animal'] ?> <?= (int) $animal['idade_animal'] === 1 ? 'ano' : 'anos' ?></span>
                                    </div>
                                    <p class="animal-desc mb-2"><?= h($animal['descricao_animal']) ?></p>
                                    <p class="text-secondary small mb-3">ONG: <?= h($animal['nome_ong']) ?></p>

                                    <?php if(!$disponivel){ ?>
                                        <button type="button" class="btn btn-primary w-100 mt-auto" disabled>Quero adotar</button>
                                    <?php } elseif(!$logado){ ?>
                                        <a class="btn btn-primary w-100 mt-auto" href="login.php">Quero adotar</a>
                                    <?php } elseif($nivel_menu === 3){ ?>
                                        <a class="btn btn-primary w-100 mt-auto" href="form_adocao.php?id=<?= (int) $animal['id_animal'] ?>">Quero adotar</a>
                                    <?php } ?>
                                    
                                    <!--so ong pode editar animal-->
                                    <?php if($nivel_menu === 2 && (int) $animal['id_usuario'] === (int) $_SESSION['id_usuario']){ ?>
                                        <a class="btn btn-outline-primary w-100 mt-auto" href="editar_animal.php?id=<?= (int) $animal['id_animal'] ?>">Editar animal</a>
                                    <?php } ?>

                                    <!--verifica pra so admin ver o botao de excluir e envia id_animal para prox arquivo-->
                                    <?php if($nivel_menu === 1){ ?>
                                        <form action="../submit/submit_excluir_animal.php" method="post" class="mt-2">
                                            <input type="hidden" name="id_animal" value="<?= (int) $animal["id_animal"] ?>">
                                            <button type="submit" class="btn btn-outline-danger w-100">Remover</button>
                                        </form>
                                    <?php } ?>
                                </div>
                            </article>
                        </div>
                    <?php } ?>
                </div>

        </div>
    </main>

    <?php include "../includes/footer.php"; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script>
</body>
</html>
