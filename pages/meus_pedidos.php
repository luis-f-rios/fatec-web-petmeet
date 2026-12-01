<?php
    require_once "../config/conecta.php";
    require_once "../auth/auth_login_usuario.php";
    require_once "../submit/consulta_meus_pedidos.php";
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
    <title>Meus pedidos | PetMeet</title>
</head>
<body class="d-flex flex-column min-vh-100">

    <main class="flex-grow-1 py-4 py-md-5">
        <div class="container">

            <h1 class="h3 mb-3">Meus pedidos de adoção</h1>

            <?php if(mysqli_num_rows($pedidos) === 0){ ?>
                <div class="alert alert-light border mb-0">Você ainda não fez nenhum pedido.</div>
            <?php } else { ?>
                <div class="card animal-card">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col">Animal</th>
                                    <th scope="col">ONG</th>
                                    <th scope="col">Data</th>
                                    <th scope="col">Status</th>
                                    <th scope="col">Sua mensagem</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($p = mysqli_fetch_assoc($pedidos)){ ?>
                                    <tr>
                                        <td>
                                            <span class="fw-semibold"><?= h($p["nome_animal"]) ?></span><br>
                                            <span class="text-secondary small"><?= h($p["especie_animal"]) ?></span>
                                        </td>
                                        <td><?= h($p["nome_ong"]) ?></td>
                                        <td><?= h($p["data_formatada"]) ?></td>
                                        <td><span class="badge <?= $cores[$p["status_adocao"]] ?? "text-bg-secondary" ?>"><?= h(ucfirst($p["status_adocao"])) ?></span></td>
                                        <td class="text-break" style="max-width: 22rem;"><?= h($p["mensagem_adocao"]) ?></td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php } ?>
        </div>
    </main>

    <?php include "../includes/footer.php"; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script>
</body>
</html>