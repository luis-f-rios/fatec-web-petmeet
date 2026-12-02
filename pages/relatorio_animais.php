<?php
    require_once "../config/conecta.php";
    require_once "../auth/auth_login_admin.php";
    require_once "../submit/consulta_animais.php";
    include "../includes/header.php";

    $msg = $_SESSION["msg"] ?? null;
    $msg_tipo = $_SESSION["msg_tipo"] ?? "danger";
    unset($_SESSION["msg"], $_SESSION["msg_tipo"]);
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
    <title>Animaiss</title>
</head>
<body class="d-flex flex-column min-vh-100">

    <main class="flex-grow-1 py-4 py-md-5">
        <div class="container">

            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-end gap-2 mb-3">
                <div>
                    <h1 class="h3 mb-1">Relatório de Animais</h1>
                    <span class="">Total: <?= mysqli_num_rows($animais) ?></span>
                </div>
            </div>

            <?php if($msg){ ?>
                <div class="alert alert-<?= $msg_tipo === 'success' ? 'success' : 'danger' ?>" role="alert"><?= htmlspecialchars($msg, ENT_QUOTES, 'UTF-8') ?></div>
            <?php } ?>

            <div class="card animal-card">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>
                                    <a href="?ordem=codigo&direcao=<?= ($ordemAtual == 'codigo' && $direcaoAtual == 'ASC') ? 'DESC' : 'ASC' ?>" class="text-dark text-decoration-none">
                                        Código <?= $ordemAtual == 'codigo' ? ($direcaoAtual == 'ASC' ? '↑' : '↓') : '' ?>
                                    </a>
                                </th>
                                <th>
                                    <a href="?ordem=nome&direcao=<?= ($ordemAtual == 'nome' && $direcaoAtual == 'ASC') ? 'DESC' : 'ASC' ?>" class="text-dark text-decoration-none">
                                        Nome <?= $ordemAtual == 'nome' ? ($direcaoAtual == 'ASC' ? '↑' : '↓') : '' ?>
                                    </a>
                                </th>
                                <th>
                                    <a href="?ordem=especie&direcao=<?= ($ordemAtual == 'especie' && $direcaoAtual == 'ASC') ? 'DESC' : 'ASC' ?>" class="text-dark text-decoration-none">
                                        Espécie <?= $ordemAtual == 'especie' ? ($direcaoAtual == 'ASC' ? '↑' : '↓') : '' ?>
                                    </a>
                                </th>
                                <th>
                                    <a href="?ordem=raca&direcao=<?= ($ordemAtual == 'raca' && $direcaoAtual == 'ASC') ? 'DESC' : 'ASC' ?>" class="text-dark text-decoration-none">
                                        Raça <?= $ordemAtual == 'raca' ? ($direcaoAtual == 'ASC' ? '↑' : '↓') : '' ?>
                                    </a>
                                </th>
                                <th>
                                    <a href="?ordem=sexo&direcao=<?= ($ordemAtual == 'sexo' && $direcaoAtual == 'ASC') ? 'DESC' : 'ASC' ?>" class="text-dark text-decoration-none">
                                        Sexo <?= $ordemAtual == 'sexo' ? ($direcaoAtual == 'ASC' ? '↑' : '↓') : '' ?>
                                    </a>
                                </th>
                                <th>
                                    <a href="?ordem=porte&direcao=<?= ($ordemAtual == 'porte' && $direcaoAtual == 'ASC') ? 'DESC' : 'ASC' ?>" class="text-dark text-decoration-none">
                                        Porte <?= $ordemAtual == 'porte' ? ($direcaoAtual == 'ASC' ? '↑' : '↓') : '' ?>
                                    </a>
                                </th>
                                <th>
                                    <a href="?ordem=idade&direcao=<?= ($ordemAtual == 'idade' && $direcaoAtual == 'ASC') ? 'DESC' : 'ASC' ?>" class="text-dark text-decoration-none">
                                        Idade <?= $ordemAtual == 'idade' ? ($direcaoAtual == 'ASC' ? '↑' : '↓') : '' ?>
                                    </a>
                                </th>
                                <th>
                                    <a href="?ordem=status&direcao=<?= ($ordemAtual == 'status' && $direcaoAtual == 'ASC') ? 'DESC' : 'ASC' ?>" class="text-dark text-decoration-none">
                                        Status <?= $ordemAtual == 'status' ? ($direcaoAtual == 'ASC' ? '↑' : '↓') : '' ?>
                                    </a>
                                </th>
                                <th>
                                    <a href="?ordem=ong&direcao=<?= ($ordemAtual == 'ong' && $direcaoAtual == 'ASC') ? 'DESC' : 'ASC' ?>" class="text-dark text-decoration-none">
                                        ONG <?= $ordemAtual == 'ong' ? ($direcaoAtual == 'ASC' ? '↑' : '↓') : '' ?>
                                    </a>
                                </th>
                                <th><span class="visually-hidden">Ações</span></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($a = mysqli_fetch_assoc($animais)){ ?>
                                <tr>
                                    <td><?= (int) $a["id_animal"] ?></td>
                                    <td class="fw-semibold"><?= h($a["nome_animal"]) ?></td>
                                    <td><?= h($a["especie_animal"]) ?></td>
                                    <td><?= h($a["raca_animal"]) !== "" ? h($a["raca_animal"]) : "-" ?></td>
                                    <td><?= h($a["sexo_animal"]) ?></td>
                                    <td><?= h($a["porte_animal"]) ?></td>
                                    <td><?= $a["idade_animal"] !== null ? (int) $a["idade_animal"] : "-" ?></td>
                                    <td><span class="badge animal-tag"><?= h(ucfirst($a["status_animal"])) ?></span></td>
                                    <td><?= h($a["nome_ong"]) ?></td>
                                    <!--botao de excluir-->
                                    <td class="text-end">
                                        <form action="../submit/submit_excluir_relatorio.php" method="post">
                                            <input type="hidden" name="tipo" value="animal">
                                            <input type="hidden" name="id" value="<?= (int) $a['id_animal'] ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Excluir</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>

    <?php include "../includes/footer.php"; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script>
</body>
</html>