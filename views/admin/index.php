<?php include __DIR__ . '/layout/header.php'; ?>
<?php include __DIR__ . '/menu.php'; ?>


<section class="ft-boas-vindas mb-4">
    <div>
        <p class="ft-sobretitulo mb-1">Painel administrativo</p>
        <h1>Olá, <?= htmlspecialchars(Auth::usuarioNome()) ?>!</h1>
        <p class="mb-0">Aqui você cuida do cardápio da Fresh Tart: produtos, categorias e quem pode entrar no painel.</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="<?= BASE_URL ?>/produtos/adicionar" class="btn btn-primary">+ Novo produto</a>
        <a href="<?= BASE_URL ?>/" target="_blank" class="btn btn-outline-secondary">Ver site ↗</a>
    </div>
</section>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card ft-card-numero h-100">
            <div class="card-body">
                <p class="ft-card-rotulo">Produtos</p>
                <p class="ft-card-total"><?= $totalProdutos ?></p>
                <div class="d-flex gap-2">
                    <a href="<?= BASE_URL ?>/produtos" class="btn btn-sm btn-warning">Ver todos</a>
                    <a href="<?= BASE_URL ?>/produtos/adicionar" class="btn btn-sm btn-primary">+ Adicionar</a>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card ft-card-numero h-100">
            <div class="card-body">
                <p class="ft-card-rotulo">Categorias</p>
                <p class="ft-card-total"><?= $totalCategorias ?></p>
                <div class="d-flex gap-2">
                    <a href="<?= BASE_URL ?>/categorias" class="btn btn-sm btn-warning">Ver todas</a>
                    <a href="<?= BASE_URL ?>/categorias/adicionar" class="btn btn-sm btn-primary">+ Adicionar</a>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card ft-card-numero h-100">
            <div class="card-body">
                <p class="ft-card-rotulo">Usuários do painel</p>
                <p class="ft-card-total"><?= $totalUsuarios ?></p>
                <div class="d-flex gap-2">
                    <a href="<?= BASE_URL ?>/usuarios" class="btn btn-sm btn-warning">Ver todos</a>
                    <a href="<?= BASE_URL ?>/usuarios/adicionar" class="btn btn-sm btn-primary">+ Adicionar</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php if ($semFoto > 0 || $semCategoria > 0): ?>
    <div class="alert ft-aviso mb-4" role="alert">
        <strong>Para revisar:</strong>
        <?php if ($semFoto > 0): ?>
            <?= $semFoto ?> produto(s) sem foto<?= $semCategoria > 0 ? ' e ' : '.' ?>
        <?php endif; ?>
        <?php if ($semCategoria > 0): ?>
            <?= $semCategoria ?> produto(s) sem categoria.
        <?php endif; ?>
        No site eles aparecem com "Foto em breve" ou no fim do cardápio.
        <a href="<?= BASE_URL ?>/produtos" class="alert-link">Abrir produtos</a>
    </div>
<?php endif; ?>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="card ft-card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="h5 mb-0">Últimos produtos</h3>
                <a href="<?= BASE_URL ?>/produtos" class="small">Ver todos</a>
            </div>
            <ul class="list-group list-group-flush">
                <?php if (!empty($ultimosProdutos)): ?>
                    <?php foreach ($ultimosProdutos as $produto): ?>
                        <li class="list-group-item d-flex align-items-center gap-3">
                            <?php if ($foto = Upload::url($produto['imagem'])): ?>
                                <img src="<?= $foto ?>" alt="" class="ft-miniatura">
                            <?php else: ?>
                                <span class="ft-miniatura ft-miniatura-vazia">Sem foto</span>
                            <?php endif; ?>

                            <div class="flex-grow-1 ft-produto-info">
                                <div class="fw-semibold text-truncate"><?= htmlspecialchars($produto['produto']) ?></div>
                                <div class="small text-muted"><?= htmlspecialchars($produto['categoria'] ?? 'Sem categoria') ?></div>
                            </div>

                            <span class="text-nowrap">R$ <?= number_format($produto['valor'], 2, ',', '.') ?></span>
                            <a href="<?= BASE_URL ?>/produtos/editar?id=<?= $produto['id'] ?>" class="btn btn-sm btn-warning">Editar</a>
                        </li>
                    <?php endforeach; ?>
                <?php else: ?>
                    <li class="list-group-item text-center py-4">
                        Nenhum produto cadastrado ainda.
                        <a href="<?= BASE_URL ?>/produtos/adicionar">Cadastrar o primeiro</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card ft-card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="h5 mb-0">Produtos por categoria</h3>
                <a href="<?= BASE_URL ?>/categorias" class="small">Ver categorias</a>
            </div>
            <div class="card-body">
                <?php if (!empty($produtosPorCategoria)): ?>
                    <?php foreach ($produtosPorCategoria as $item): ?>
                        <?php
                        $porcentagem = $totalProdutos > 0 ? round($item['total'] / $totalProdutos * 100) : 0;
                        ?>
                        <div class="mb-3">
                            <div class="d-flex justify-content-between small mb-1">
                                <span><?= htmlspecialchars($item['nome']) ?></span>
                                <span><?= $item['total'] ?></span>
                            </div>
                            <div class="progress" role="progressbar" aria-label="<?= htmlspecialchars($item['nome']) ?>"
                                aria-valuenow="<?= $porcentagem ?>" aria-valuemin="0" aria-valuemax="100">
                                <div class="progress-bar ft-barra" style="width: <?= $porcentagem ?>%"></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-center my-3">
                        Nenhuma categoria cadastrada ainda.
                        <a href="<?= BASE_URL ?>/categorias/adicionar">Criar a primeira</a>
                    </p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/layout/footer.php'; ?>
