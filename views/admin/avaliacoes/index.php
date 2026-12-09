<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="page-layout">
    <?php include __DIR__ . '/../menu.php'; ?>

    <div class="content-panel">
        <div class="header-action">
            <h3>Avaliações dos Clientes</h3>
            <a href="<?= BASE_URL ?>/avalie" target="_blank" class="btn btn-outline-secondary btn-sm">Ver formulário ↗</a>
        </div>

        <div class="table-responsive" tabindex="0" role="region" aria-label="Avaliações recebidas">
            <table class="table table-striped align-middle">
                <thead>
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Data</th>
                        <th scope="col">Nome</th>
                        <th scope="col">Nota</th>
                        <th scope="col">Avaliação</th>
                        <th scope="col" class="text-center">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($avaliacoes)): ?>
                        <?php foreach ($avaliacoes as $avaliacao): ?>
                            <tr>
                                <td><?= $avaliacao['id'] ?></td>
                                <td class="text-nowrap"><?= date('d/m/Y H:i', strtotime($avaliacao['criado_em'])) ?></td>
                                <td><?= htmlspecialchars($avaliacao['nome']) ?></td>
                                <td class="text-nowrap" title="<?= (int) $avaliacao['nota'] ?> de 5">
                                    <span style="color: #a07a2a;"><?= str_repeat('★', (int) $avaliacao['nota']) ?></span><?= str_repeat('☆', 5 - (int) $avaliacao['nota']) ?>
                                </td>
                                <td><?= nl2br(htmlspecialchars($avaliacao['texto'])) ?></td>
                                <td class="text-center">
                                    <a href="<?= BASE_URL ?>/avaliacoes/excluir?id=<?= $avaliacao['id'] ?>"
                                        class="btn btn-danger btn-sm"
                                        onclick="return confirm('Tem certeza que deseja excluir esta avaliação?');">
                                        Excluir
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" style="text-align: center;">Nenhuma avaliação recebida ainda.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>
