<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="page-layout">
    <?php include __DIR__ . '/../menu.php'; ?>

    <div class="content-panel">
        <div class="header-action">
            <h3>Usuários Cadastrados</h3>
            <a href="<?= BASE_URL ?>/usuarios/adicionar" class="btn btn-success btn-sm">+ Novo Usuário</a>
        </div>

        <div class="table-responsive" tabindex="0" role="region" aria-label="Usuários cadastrados">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Nome</th>
                        <th scope="col">E-mail</th>
                        <th scope="col" class="text-center">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($usuarios)): ?>
                        <?php foreach ($usuarios as $user): ?>
                            <tr>
                                <td><?= $user['id'] ?></td>
                                <td><?= htmlspecialchars($user['nome']) ?></td>
                                <td><?= htmlspecialchars($user['email']) ?></td>
                                <td class="text-center">
                                    <a href="<?= BASE_URL ?>/usuarios/editar?id=<?= $user['id'] ?>" class="btn btn-warning btn-sm">Editar</a>
    
                                    <a href="<?= BASE_URL ?>/usuarios/excluir?id=<?= $user['id'] ?>" 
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