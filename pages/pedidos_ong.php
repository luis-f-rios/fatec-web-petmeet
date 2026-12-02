
<?php
    // Verifica se o usuário é uma ONG
    require_once "../auth/auth_login_ong.php";

    // Conecta ao banco
    require_once "../config/conecta.php";

    // Identifica a ONG logada
    $id_ong = $_SESSION["id_usuario"];

    // Busca os pedidos dos animais cadastrados pela ONG
    $sql = "SELECT adocao.*, animal.nome_animal, usuario.nome_usuario
            FROM adocao
            INNER JOIN animal ON adocao.id_animal = animal.id_animal
            INNER JOIN usuario ON adocao.id_usuario = usuario.id_usuario
            WHERE animal.id_usuario = ?
            ORDER BY adocao.data_adocao DESC";

    $stmt = mysqli_prepare($con, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id_ong);
    mysqli_stmt_execute($stmt);
    $pedidos = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../css/css.css" rel="stylesheet">

    <title>Pedidos recebidos | PetMeet</title>
</head>

<body class="d-flex flex-column min-vh-100">

    <?php include "../includes/header.php"; ?>

    <main class="flex-grow-1 py-4">
        <div class="container">

            <h1 class="h3 mb-4">Pedidos de adoção recebidos</h1>

            <?php if(mysqli_num_rows($pedidos) == 0){ ?>

                <div class="alert alert-light border">
                    Você ainda não recebeu nenhum pedido de adoção.
                </div>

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
