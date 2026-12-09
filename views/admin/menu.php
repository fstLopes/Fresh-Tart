<?php

$caminhoAtual = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$caminhoAtual = substr($caminhoAtual, strlen(BASE_URL)) ?: '/';

$itensMenu = [
    '/painel'     => 'Início',
    '/produtos'   => 'Produtos',
    '/categorias' => 'Categorias',
    '/usuarios'   => 'Usuários',
    '/avaliacoes' => 'Avaliações',
    '/curriculos' => 'Currículos',
];
?>
<div class="offcanvas offcanvas-start ft-menu-painel" tabindex="-1" id="menuPainel" aria-labelledby="menuPainelTitulo">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title" id="menuPainelTitulo">Menu</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Fechar"></button>
    </div>

    <div class="offcanvas-body">
        <nav class="list-group list-group-flush" aria-label="Menu do painel">
            <?php foreach ($itensMenu as $rota => $texto): ?>
                <?php
                $ativo = strpos($caminhoAtual, $rota) === 0;
                ?>
                <a href="<?= BASE_URL . $rota ?>"
                    class="list-group-item list-group-item-action <?= $ativo ? 'active' : '' ?>"
                    <?= $ativo ? 'aria-current="page"' : '' ?>>
                    <?= $texto ?>
                </a>
            <?php endforeach; ?>

            <a href="<?= BASE_URL ?>/" target="_blank" class="list-group-item list-group-item-action">
                Ver site ↗
            </a>
        </nav>

        <a href="<?= BASE_URL ?>/logout" class="btn ft-btn-sair">Sair</a>
    </div>
</div>
