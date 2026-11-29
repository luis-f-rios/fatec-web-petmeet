<?php
    //somente leitura da sessão para montar o menu (a sessão é iniciada pela página)
    $pagina_atual = basename($_SERVER['PHP_SELF']);
    $logado = session_status() === PHP_SESSION_ACTIVE && isset($_SESSION['id_usuario']);
    $nivel_menu = $logado ? (int) ($_SESSION['nivel_usuario'] ?? 0) : 0;
    $nomes_nivel = [1 => 'Administrador', 2 => 'ONG', 3 => 'Usuário'];
?>
<header class="site-header">
    <nav class="navbar navbar-expand-md" data-bs-theme="dark" aria-label="Menu principal">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="index.php">
                <svg class="brand-paw" viewBox="0 0 100 100" fill="currentColor" aria-hidden="true" focusable="false"><ellipse cx="50" cy="68" rx="24" ry="19"/><ellipse cx="22" cy="42" rx="9" ry="12" transform="rotate(-20 22 42)"/><ellipse cx="40" cy="26" rx="9" ry="13" transform="rotate(-6 40 26)"/><ellipse cx="60" cy="26" rx="9" ry="13" transform="rotate(6 60 26)"/><ellipse cx="78" cy="42" rx="9" ry="12" transform="rotate(20 78 42)"/></svg>
                <span>PetMeet</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuPrincipal" aria-controls="menuPrincipal" aria-expanded="false" aria-label="Abrir menu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="menuPrincipal">
                <ul class="navbar-nav me-auto mb-2 mb-md-0">
                    <li class="nav-item">
                        <a class="nav-link <?= $pagina_atual === 'index.php' ? 'active' : '' ?>" href="index.php">Início</a>
                    </li>
                    <?php if($nivel_menu === 1){ ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $pagina_atual === 'cadastro_ong.php' ? 'active' : '' ?>" href="cadastro_ong.php">Cadastrar ONG</a>
                    </li>
                    <?php } ?>

                    <?php if($nivel_menu === 2){ ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $pagina_atual === 'cadastro_animal.php' ? 'active' : '' ?>" href="cadastro_animal.php">Cadastrar Animal</a>
                    </li>
                    <?php } ?>
                </ul>
                <?php if($logado){ ?>
                    <div class="user-chip">
                        <span class="user-chip-name"><?= htmlspecialchars($_SESSION['nome_usuario'] ?? '', ENT_QUOTES, 'UTF-8') ?></span>
                        <span class="user-chip-role"><?= $nomes_nivel[$nivel_menu] ?? 'Usuário' ?></span>
                    </div>
                    <a href="../submit/submit_logout.php" class="btn btn-danger d-inline-flex align-items-center gap-2 ms-5">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 16 16" aria-hidden="true" focusable="false"><path fill-rule="evenodd" d="M10 12.5a.5.5 0 0 1-.5.5h-8a.5.5 0 0 1-.5-.5v-9a.5.5 0 0 1 .5-.5h8a.5.5 0 0 1 .5.5v2a.5.5 0 0 0 1 0v-2A1.5 1.5 0 0 0 9.5 2h-8A1.5 1.5 0 0 0 0 3.5v9A1.5 1.5 0 0 0 1.5 14h8a1.5 1.5 0 0 0 1.5-1.5v-2a.5.5 0 0 0-1 0z"/><path fill-rule="evenodd" d="M15.854 8.354a.5.5 0 0 0 0-.708l-3-3a.5.5 0 0 0-.708.708L14.293 7.5H5.5a.5.5 0 0 0 0 1h8.793l-2.147 2.146a.5.5 0 0 0 .708.708z"/></svg>
                        <span>Sair</span>
                    </a>
                <?php } else { ?>
                    <div class="d-flex gap-2">
                        <a class="btn btn-outline-light" href="login.php">Entrar</a>
                        <a class="btn btn-sun" href="cadastro.php">Criar conta</a>
                    </div>
                <?php } ?>
            </div>
        </div>
    </nav>
</header>
