<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="page-layout">
    <?php include __DIR__ . '/../menu.php'; ?>

    <div class="content-panel">
        <div class="header-action">
            <h3>Categorias Cadastrados</h3>
            <a href="<?= BASE_URL ?>/categorias/adicionar" class="btn btn-success btn-sm">+ Nova Categoria</a>
        </div>

        <div class="table-responsive" tabindex="0" role="region" aria-label="Categorias cadastradas">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Nome Categoria</th>
                        <th scope="col">Descrição</th>
                        <th scope="col" class="text-center">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($categorias)): ?>
                        <?php foreach ($categorias as $Car): ?>
                            <tr>
                                <td><?= $Car['id'] ?></td>
                                <td><?= htmlspecialchars($Car['categoria']) ?></td>
                                <td><?= htmlspecialchars($Car['descricao']) ?></td>
                                <td class="text-center">
                                    <a href="<?= BASE_URL ?>/categorias/editar?id=<?= $Car['id'] ?>" class="btn btn-warning btn-sm">Editar</a>
    
                                    <a href="<?= BASE_URL ?>/categorias/excluir?id=<?= $Car['id'] ?>" 
                                       class="btn btn-danger btn-sm" 
                                       onclick="return confirm('Tem certeza que deseja excluir este usuário?');">
                                       Excluir
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" style="text-align: center;">Nenhum usuário cadastrado.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>