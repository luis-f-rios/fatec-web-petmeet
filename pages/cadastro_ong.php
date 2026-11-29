<?php
    require_once "../config/conecta.php";
    require_once "../auth/auth_login_admin.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
    <title>Crie sua conta</title>
</head>
<body>
    
    <form action="../submit/submit_cadastro_ong.php" method="post">
        <p>
        <label for="input_nome">Nome completo</label>
        <input type="text" name="input_nome" id="input_nome">
        </p>

        <p>
        <label for="input_email">E-mail</label>
        <input type="text" name="input_email" id="input_email">
        </p>

        <p>
        <label for="input_telefone">Telefone</label>
        <input type="text" name="input_telefone" id="input_telefone">
        </p>

        <p>
        <label for="input_endereco">Endereço</label>
        <input type="text" name="input_endereco" id="input_endereco">
        </p>

        <p>
        <label for="input_senha">Senha</label>
        <input type="password" name="input_senha" id="input_senha">
        </p>

        <p>
        <input type="submit" name="enviar_cadastro" id="enviar_cadastro" value="Criar conta">
        </p>
    </form>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script>
</body>
</html>