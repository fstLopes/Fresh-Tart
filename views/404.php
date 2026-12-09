<?php include __DIR__ . '/admin/layout/header.php'; ?>

<div class="page-layout">
    <?php include __DIR__ . '/admin/menu.php'; ?>

    <div class="content-panel text-center">
        <div class="header-action justify-content-center">
            <h1 style="font-size: 48px; color: #e74c3c; margin: 0;">404</h1>
        </div>

        <h2>Página não encontrada</h2>
        <p>A rota solicitada não existe em nossa aplicação.</p>
        <a href="<?= BASE_URL ?>/" class="btn btn-primary">Voltar ao Início</a>
    </div>
</div>

<?php include __DIR__ . '/admin/layout/footer.php'; ?>
