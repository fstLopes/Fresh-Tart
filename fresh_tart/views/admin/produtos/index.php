<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="page-layout">
    <?php include __DIR__ . '/../menu.php'; ?>

    <div class="content-panel">
        <div class="header-action">
            <h3>Produtos Cadastrados</h3>
            <a href="<?= BASE_URL ?>/produtos/adicionar" class="btn btn-success btn-sm">+ Novo Produto</a>
        </div>

        <div class="table-responsive" tabindex="0" role="region" aria-label="Produtos cadastrados">
            <table class="table table-striped align-middle">
                <thead>
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Foto</th>
                        <th scope="col">Nome do Produto</th>
                        <th scope="col">Categoria</th>
                        <th scope="col">Valor</th>
                        <th scope="col">Descrição</th>
                        <th scope="col" class="text-center">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($produtos)): ?>
                        <?php foreach ($produtos as $produto): ?>
                            <tr>
                                <td><?= $produto['id'] ?></td>
                                <td>
                                    <?php if ($foto = Upload::url($produto['imagem'])): ?>
                                        <img src="<?= $foto ?>" alt="" style="width: 56px; height: 56px; object-fit: cover; border-radius: 8px;">
                                    <?php else: ?>
                                        <span class="text-muted small">Sem foto</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= htmlspecialchars($produto['produto']) ?></td>
                                <td><?= htmlspecialchars($produto['categoria'] ?? 'Sem categoria') ?></td>
                                <td>R$ <?= number_format($produto['valor'], 2, ',', '.') ?></td>
                                <td><?= htmlspecialchars($produto['descricao']) ?></td>
                                <td class="text-center">
                                    <a href="<?= BASE_URL ?>/produtos/editar?id=<?= $produto['id'] ?>" class="btn btn-warning btn-sm">Editar</a>
    
                                    <a href="<?= BASE_URL ?>/produtos/excluir?id=<?= $produto['id'] ?>"
                                        class="btn btn-danger btn-sm"
                                        onclick="return confirm('Tem certeza que deseja excluir este produto?');">
                                        Excluir
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" style="text-align: center;">Nenhum produto cadastrado.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>
