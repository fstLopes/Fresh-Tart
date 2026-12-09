<?php include __DIR__ . '/../layout/header.php'; ?>

<?php
$status = $curriculo['status'] ?? 'Novo';
$cor = CurriculoController::STATUS[$status] ?? 'secondary';

$idade = (new DateTime($curriculo['nascimento']))->diff(new DateTime())->y;

$decisoes = [
    'Aprovado'   => ['Aprovar', 'btn-success'],
    'Entrevista' => ['Chamar para entrevista', 'btn-warning'],
    'Recusado'   => ['Recusar', 'btn-danger'],
];
?>
<div class="page-layout">
    <?php include __DIR__ . '/../menu.php'; ?>

    <div class="content-panel">
        <div class="header-action">
            <h3>Currículo de <?= htmlspecialchars($curriculo['nome']) ?></h3>
            <a href="<?= BASE_URL ?>/curriculos" class="btn btn-outline-secondary btn-sm">← Voltar para a lista</a>
        </div>

        <p class="mb-4">
            Status atual: <span class="badge fs-6 text-bg-<?= $cor ?>"><?= htmlspecialchars($status) ?></span>
            <span class="text-muted small ms-2">Recebido em <?= date('d/m/Y \à\s H:i', strtotime($curriculo['criado_em'])) ?></span>
        </p>

        <div class="row g-4">
            <div class="col-lg-8">
                <dl class="row mb-0">
                    <dt class="col-sm-4">Nome completo</dt>
                    <dd class="col-sm-8"><?= htmlspecialchars($curriculo['nome']) ?></dd>

                    <dt class="col-sm-4">Nascimento</dt>
                    <dd class="col-sm-8"><?= date('d/m/Y', strtotime($curriculo['nascimento'])) ?> (<?= $idade ?> anos)</dd>

                    <dt class="col-sm-4">Telefone</dt>
                    <dd class="col-sm-8"><?= htmlspecialchars($curriculo['telefone']) ?></dd>

                    <dt class="col-sm-4">Endereço</dt>
                    <dd class="col-sm-8"><?= htmlspecialchars($curriculo['endereco']) ?></dd>

                    <dt class="col-sm-4">Documento</dt>
                    <dd class="col-sm-8"><?= htmlspecialchars($curriculo['documento']) ?></dd>

                    <dt class="col-sm-4">Escolaridade</dt>
                    <dd class="col-sm-8"><?= htmlspecialchars($curriculo['escolaridade']) ?></dd>

                    <dt class="col-sm-4">Experiência</dt>
                    <dd class="col-sm-8">
                        <?= $curriculo['experiencia'] !== null && $curriculo['experiencia'] !== ''
                            ? nl2br(htmlspecialchars($curriculo['experiencia']))
                            : '<span class="text-muted">Não informou</span>' ?>
                    </dd>

                    <dt class="col-sm-4">Arquivo</dt>
                    <dd class="col-sm-8">
                        <?php if ($curriculo['arquivo']): ?>
                            <a href="<?= BASE_URL ?>/curriculos/baixar?id=<?= $curriculo['id'] ?>" class="btn btn-primary btn-sm">
                                Baixar currículo
                            </a>
                            <span class="small text-muted ms-1"><?= htmlspecialchars($curriculo['arquivo_original'] ?? '') ?></span>
                        <?php else: ?>
                            <span class="text-muted">Não enviou arquivo</span>
                        <?php endif; ?>
                    </dd>
                </dl>
            </div>

            <div class="col-lg-4">
                <div class="card ft-card">
                    <div class="card-header">
                        <h4 class="h6 mb-0">Decisão</h4>
                    </div>
                    <div class="card-body d-grid gap-2">
                        <?php foreach ($decisoes as $novoStatus => [$texto, $classe]): ?>
                            <form method="post" action="<?= BASE_URL ?>/curriculos/status" class="d-grid">
                                <input type="hidden" name="id" value="<?= $curriculo['id'] ?>">
                                <input type="hidden" name="status" value="<?= $novoStatus ?>">
                                <button type="submit" class="btn <?= $classe ?>" <?= $status === $novoStatus ? 'disabled' : '' ?>>
                                    <?= $status === $novoStatus ? '✓ ' : '' ?><?= $texto ?>
                                </button>
                            </form>
                        <?php endforeach; ?>

                        <?php if ($status !== 'Novo'): ?>
                            <form method="post" action="<?= BASE_URL ?>/curriculos/status" class="d-grid">
                                <input type="hidden" name="id" value="<?= $curriculo['id'] ?>">
                                <input type="hidden" name="status" value="Novo">
                                <button type="submit" class="btn btn-outline-secondary btn-sm">Voltar para "Novo"</button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>
