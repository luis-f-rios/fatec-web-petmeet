<?php
    require_once "../config/conecta.php";
    require_once "../auth/auth_login_admin.php";
    require_once "../submit/consulta_usuarios.php";
    include "../includes/header.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,600..800&family=Nunito+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="../css/css.css" rel="stylesheet">
    <title>Usuários</title>
</head>
<body class="d-flex flex-column min-vh-100">
    <main class="flex-grow-1 py-4 py-md-5">
        <div class="container">
            
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-end gap-2 mb-3">
                <div>
                    <h1 class="h3 mb-1">Relatório de usuários</h1>
                    <span class="">Total: <?= mysqli_num_rows($usuarios) ?></span>
                </div>
            </div>

            <div class="card animal-card">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th scope="col">Código</th>
                                <th scope="col">Nome</th>
                                <th scope="col">E-mail</th>
                                <th scope="col">Telefone</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($u = mysqli_fetch_assoc($usuarios)){ ?>
                                <tr>
                                    <td><?= (int) $u["id_usuario"] ?></td>
                                    <td class="fw-semibold"><?= h($u["nome_usuario"]) ?></td>
                                    <td><?= h($u["email_usuario"]) ?></td>
                                    <td><?= h($u["telefone_usuario"]) !== "" ? h($u["telefone_usuario"]) : "-" ?></td>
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
</body>
</html>