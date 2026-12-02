
<?php
    require_once "../auth/auth_login_ong.php";
    require_once "../config/conecta.php";
    require_once "../submit/consulta_pedidos_ong.php";
    include "../includes/header.php";

    //mensagem de resultado da resposta ao pedido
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

    <title>Pedidos recebidos | PetMeet</title>
</head>

<body class="d-flex flex-column min-vh-100">

    <main class="flex-grow-1 py-4">
        <div class="container">

            <h1 class="h3 mb-4">Pedidos de adoção recebidos</h1>

            <?php if($msg){ ?>
                <div class="alert alert-<?= $msg_tipo === 'success' ? 'success' : 'danger' ?>" role="alert"><?= htmlspecialchars($msg, ENT_QUOTES, 'UTF-8') ?></div>
            <?php } ?>

            <?php if(mysqli_num_rows($pedidos) == 0){ ?>

                <div class="alert alert-light border">ainda não há pedidos</div>

            <?php } else { ?>

                <div class="table-responsive">
                    <table class="table table-hover align-middle">

                        <thead class="table-light">
                            <tr>
                                <th>Animal</th>
                                <th>Interessado</th>
                                <th>Data</th>
                                <th>Mensagem</th>
                                <th>Status</th>
                                <th><span class="visually-hidden">Ações</span></th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php while($p = mysqli_fetch_assoc($pedidos)){ ?>

                                <tr>
                                    <td>
                                        <?= htmlspecialchars($p["nome_animal"], ENT_QUOTES, 'UTF-8') ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($p["nome_usuario"], ENT_QUOTES, 'UTF-8') ?>
                                    </td>

                                    <td>
                                        <?= date("d/m/Y H:i", strtotime($p["data_adocao"])) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($p["mensagem_adocao"], ENT_QUOTES, 'UTF-8') ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($p["status_adocao"], ENT_QUOTES, 'UTF-8') ?>
                                    </td>
                                    <td>
                                        <?php if($p["status_adocao"] === "pendente"){ ?>
                                            <form action="../submit/submit_responder_pedido.php" method="post" class="d-flex gap-2">
                                                <input type="hidden" name="id_adocao" value="<?= (int) $p["id_adocao"] ?>">
                                                <button type="submit" name="acao" value="aceitar" class="btn btn-sm btn-success">Aceitar</button>
                                                <button type="submit" name="acao" value="recusar" class="btn btn-sm btn-outline-danger">Recusar</button>
                                            </form>
                                        <?php } else { ?>
                                            -
                                        <?php } ?>
                                    </td>
                                </tr>

                            <?php } ?>

                        </tbody>
                    </table>
                </div>

            <?php } ?>

        </div>
    </main>

    <?php include "../includes/footer.php"; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
