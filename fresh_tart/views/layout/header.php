<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $tituloPagina ?? 'A Fresh Tart | Confeitaria' ?></title>
    <link rel="icon" type="image/png" href="<?= BASE_URL ?>/views/img/favicon.png">
    <link rel="apple-touch-icon" href="<?= BASE_URL ?>/views/img/apple-touch-icon.png">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Josefin+Sans:wght@400;600&family=Libre+Baskerville:wght@400;700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="<?= BASE_URL ?>/views/css/site.css?v=<?= filemtime(__DIR__ . '/../css/site.css') ?>">
</head>

<body class="<?= $classeBody ?? '' ?>">
    <?php
    $caminhoAtual = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $caminhoAtual = substr($caminhoAtual, strlen(BASE_URL));
    if ($caminhoAtual === '' || $caminhoAtual === false) {
        $caminhoAtual = '/';
    }

    $menuAtivo = '';
    if ($caminhoAtual === '/') {
        $menuAtivo = 'inicio';
    } elseif ($caminhoAtual === '/cardapio' || $caminhoAtual === '/produto') {
        $menuAtivo = 'cardapio';
    } elseif (strpos($caminhoAtual, '/carrinho') === 0) {
        $menuAtivo = 'carrinho';
    } elseif ($caminhoAtual === '/avalie') {
        $menuAtivo = 'avalie';
    } elseif ($caminhoAtual === '/trabalhe-conosco') {
        $menuAtivo = 'trabalhe';
    }

    $submenuInicio = [
        'inicio'     => ['Página inicial', '/'],
        'quem-sou'   => ['Quem sou',       '/#quem-sou'],
        'destaques'  => ['Destaques',      '/#destaques'],
        'avaliacoes' => ['Avaliações',     '/#avaliacoes'],
    ];

    $itensMenu = [
        'cardapio' => ['Cardápio',         '/cardapio'],
        'avalie'   => ['Nos avalie',       '/avalie'],
        'trabalhe' => ['Trabalhe conosco', '/trabalhe-conosco'],
    ];
    ?>

    <header class="ft-topo sticky-top">
        <div class="container pt-3">
            <nav class="navbar navbar-expand-md ft-menu mx-auto" aria-label="Menu principal">
                <a class="navbar-brand ft-menu-marca" href="<?= BASE_URL ?>/">
                    <img src="<?= BASE_URL ?>/views/img/logo.png" alt="A Fresh Tart" width="42" height="42">
                    <span class="d-md-none">A Fresh Tart</span>
                </a>

                <?php $itensNoCarrinho = Carrinho::quantidadeTotal(); ?>
                <a href="<?= BASE_URL ?>/carrinho" class="ft-sacola order-md-last ms-auto ms-md-2 me-1 me-md-0<?= $menuAtivo === 'carrinho' ? ' active' : '' ?>"
                    aria-label="Carrinho: <?= $itensNoCarrinho ?> <?= $itensNoCarrinho === 1 ? 'item' : 'itens' ?>" title="Carrinho">
                    <i class="bi bi-bag" aria-hidden="true"></i>
                    <span class="ft-sacola-contador" data-quantidade="<?= $itensNoCarrinho ?>" aria-hidden="true"><?= $itensNoCarrinho ?></span>
                </a>

                <button class="navbar-toggler ft-menu-botao" type="button" data-bs-toggle="collapse" data-bs-target="#menuSite"
                    aria-controls="menuSite" aria-expanded="false" aria-label="Abrir menu">
                    <i class="bi bi-list ft-icone-abrir" aria-hidden="true"></i>
                    <i class="bi bi-x-lg ft-icone-fechar" aria-hidden="true"></i>
                </button>

                <div class="collapse navbar-collapse" id="menuSite">
                    <ul class="navbar-nav mx-auto ft-menu-links">
                        <li class="nav-item dropdown ft-menu-inicio">
                            <a class="nav-link dropdown-toggle<?= $menuAtivo === 'inicio' ? ' active' : '' ?>" href="<?= BASE_URL ?>/"
                                role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <span class="ft-menu-texto">Início</span> <i class="bi bi-chevron-down ft-seta" aria-hidden="true"></i>
                            </a>
                            <ul class="dropdown-menu ft-submenu">
                                <?php foreach ($submenuInicio as $chave => $item): ?>
                                    <li>
                                        <a class="dropdown-item" href="<?= BASE_URL . $item[1] ?>" data-secao="<?= $chave ?>"><?= $item[0] ?></a>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </li>

                        <?php foreach ($itensMenu as $chave => $item): ?>
                            <li class="nav-item">
                                <a class="nav-link<?= $menuAtivo === $chave ? ' active' : '' ?>"
                                    href="<?= BASE_URL . $item[1] ?>"
                                    <?= $menuAtivo === $chave ? 'aria-current="page"' : '' ?>><?= $item[0] ?></a>
                            </li>
                        <?php endforeach; ?>
                    </ul>

                    <div class="ft-menu-admin-area">
                        <?php if (Auth::estaLogado()): ?>
                            <a class="btn btn-sm ft-menu-admin" href="<?= BASE_URL ?>/painel">
                                <i class="bi bi-speedometer2" aria-hidden="true"></i> Painel
                            </a>
                        <?php else: ?>
                            <a class="btn btn-sm ft-menu-admin" href="<?= BASE_URL ?>/login">
                                <i class="bi bi-person" aria-hidden="true"></i> Entrar
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </nav>
        </div>
    </header>
