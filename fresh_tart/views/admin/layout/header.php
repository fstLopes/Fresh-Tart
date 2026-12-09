<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel | A Fresh Tart</title>
    <link rel="icon" type="image/png" href="<?= BASE_URL ?>/views/img/favicon.png">
    <link rel="apple-touch-icon" href="<?= BASE_URL ?>/views/img/apple-touch-icon.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Josefin+Sans:wght@400;600&family=Libre+Baskerville:wght@400;700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/views/css/style.css">
</head>

<body>
    <header class="main-header">
        <div class="container">
            <div class="ft-topo">
                <div class="d-flex align-items-center gap-3">
                    <button class="ft-hamburguer" type="button" data-bs-toggle="offcanvas" data-bs-target="#menuPainel"
                        aria-controls="menuPainel" aria-label="Abrir menu">
                        <span></span>
                        <span></span>
                        <span></span>
                    </button>
                    <h2>A Fresh Tart <span>Painel</span></h2>
                </div>
                <nav>
                    <span class="d-none d-sm-inline">Olá, <?= htmlspecialchars(Auth::usuarioNome()) ?></span>
                    <a href="<?= BASE_URL ?>/logout">Sair</a>
                </nav>
            </div>
        </div>
    </header>
    <main class="container">
        <?php include __DIR__ . '/../../layout/flash.php'; ?>
