<?php
    require_once "../config/conecta.php";
    require_once "../auth/auth_login_ong.php";
    require_once "../submit/consulta_editar_animal.php";
    include "../includes/header.php";

    $msg = $_SESSION["msg"] ?? null;
    unset($_SESSION["msg"]);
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
    <title>Editar animal | PetMeet</title>
</head>
<body class="d-flex flex-column min-vh-100">

    <main class="flex-grow-1 py-4 py-md-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12 col-md-10 col-lg-8">
                    <div class="tag-card">
                        <h1 class="h3 text-center mb-4">Editar <?= h($animal['nome_animal']) ?></h1>

                        <?php if($msg){ ?>
                            <div class="alert alert-danger" role="alert"><?= h($msg) ?></div>
                        <?php } ?>

                        <form action="../submit/submit_editar_animal.php" enctype="multipart/form-data" method="post">
                            <input type="hidden" name="id_animal" value="<?= (int) $animal['id_animal'] ?>">

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label" for="input_nome">Nome</label>
                                    <input class="form-control" type="text" name="input_nome" id="input_nome" value="<?= h($animal['nome_animal']) ?>" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label" for="input_especie">Espécie</label>
                                    <input class="form-control" type="text" name="input_especie" id="input_especie" value="<?= h($animal['especie_animal']) ?>" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label" for="input_raca">Raça</label>
                                    <input class="form-control" type="text" name="input_raca" id="input_raca" value="<?= h($animal['raca_animal']) ?>" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label" for="input_idade">Idade</label>
                                    <input class="form-control" type="number" min="0" max="50" name="input_idade" id="input_idade" value="<?= (int) $animal['idade_animal'] ?>" required>
                                </div>

                                <div class="col-md-6">
                                    <span class="form-label d-block fw-bold">Sexo</span>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="sexo" id="sexo_macho" value="Macho" <?= $animal['sexo_animal'] === 'Macho' ? 'checked' : '' ?> required>
                                        <label class="form-check-label" for="sexo_macho">Macho</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="sexo" id="sexo_femea" value="Fêmea" <?= $animal['sexo_animal'] === 'Fêmea' ? 'checked' : '' ?> required>
                                        <label class="form-check-label" for="sexo_femea">Fêmea</label>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <span class="form-label d-block fw-bold">Porte</span>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="porte" id="porte_grande" value="Grande" <?= $animal['porte_animal'] === 'Grande' ? 'checked' : '' ?> required>
                                        <label class="form-check-label" for="porte_grande">Grande</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="porte" id="porte_medio" value="Médio" <?= $animal['porte_animal'] === 'Médio' ? 'checked' : '' ?> required>
                                        <label class="form-check-label" for="porte_medio">Médio</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="porte" id="porte_pequeno" value="Pequeno" <?= $animal['porte_animal'] === 'Pequeno' ? 'checked' : '' ?> required>
                                        <label class="form-check-label" for="porte_pequeno">Pequeno</label>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <label class="form-label" for="input_status">Status</label>
                                    <select class="form-select" name="input_status" id="input_status" required>
                                        <option value="disponivel" <?= $animal['status_animal'] === 'disponivel' ? 'selected' : '' ?>>Disponível</option>
                                        <option value="reservado" <?= $animal['status_animal'] === 'reservado' ? 'selected' : '' ?>>Reservado</option>
                                        <option value="adotado" <?= $animal['status_animal'] === 'adotado' ? 'selected' : '' ?>>Adotado</option>
                                    </select>
                                </div>

                                <div class="col-12">
                                    <label class="form-label" for="input_descricao">Descrição</label>
                                    <textarea class="form-control" name="input_descricao" id="input_descricao" rows="4" required><?= h($animal['descricao_animal']) ?></textarea>
                                </div>

                                <div class="col-12">
                                    <label class="form-label" for="input_imagem">Foto</label>
                                    <div class="mb-2">
                                        <img src="../uploads/animais/<?= h($animal['imagem_animal']) ?>" alt="Foto atual de <?= h($animal['nome_animal']) ?>" class="border" style="max-width: 12rem; max-height: 9rem; object-fit: cover;">
                                    </div>
                                    <input class="form-control" type="file" name="input_imagem" id="input_imagem" accept="image/jpeg,image/png,image/webp">
                                    <div class="form-text">Escolha um arquivo só se quiser trocar a foto (JPG, PNG ou WEBP, até 2 MB)</div>
                                </div>
                            </div>

                            <div class="d-flex flex-column flex-sm-row gap-2 justify-content-end mt-4">
                                <a class="btn btn-outline-secondary btn-lg" href="index.php">Cancelar</a>
                                <input class="btn btn-primary btn-lg" type="submit" name="enviar_edicao" id="enviar_edicao" value="Salvar alterações">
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