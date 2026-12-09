<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="page-layout">
    <?php include __DIR__ . '/../menu.php'; ?>

    <div class="content-panel">
        <div class="header-action">
            <h3>Currículos Recebidos</h3>
            <a href="<?= BASE_URL ?>/trabalhe-conosco" target="_blank" class="btn btn-outline-secondary btn-sm">Ver formulário ↗</a>
        </div>

        <div class="table-responsive" tabindex="0" role="region" aria-label="Currículos recebidos">
            <table class="table table-striped align-middle">
                <thead>
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Data</th>
                        <th scope="col">Nome</th>
                        <th scope="col">Telefone</th>
                        <th scope="col">Escolaridade</th>
                        <th scope="col">Status</th>
                        <th scope="col" class="text-center">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($curriculos)): ?>
                        <?php foreach ($curriculos as $curriculo): ?>
                            <?php
                            $status = $curriculo['status'] ?? 'Novo';
                            $cor = CurriculoController::STATUS[$status] ?? 'secondary';
                            ?>
                            <tr>
                                <td><?= $curriculo['id'] ?></td>
                                <td class="text-nowrap"><?= date('d/m/Y H:i', strtotime($curriculo['criado_em'])) ?></td>
                                <td><?= htmlspecialchars($curriculo['nome']) ?></td>
                                <td class="text-nowrap"><?= htmlspecialchars($curriculo['telefone']) ?></td>
                                <td><?= htmlspecialchars($curriculo['escolaridade']) ?></td>
                                <td><span class="badge text-bg-<?= $cor ?>"><?= htmlspecialchars($status) ?></span></td>
                                <td class="text-center text-nowrap">
                                    <a href="<?= BASE_URL ?>/curriculos/ver?id=<?= $curriculo['id'] ?>" class="btn btn-primary btn-sm">Abrir</a>

                                    <a href="<?= BASE_URL ?>/curriculos/excluir?id=<?= $curriculo['id'] ?>"
                                        class="btn btn-danger btn-sm"
                                        onclick="return confirm('Tem certeza que deseja excluir este currículo? O arquivo também será apagado.');">
                                        Excluir
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" style="text-align: center;">Nenhum currículo recebido ainda.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>
