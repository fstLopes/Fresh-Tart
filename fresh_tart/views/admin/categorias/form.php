<?php
$edicao = isset($categorias['id']);
$rota = $edicao ? '/editar?id=' . (int) $categorias['id'] : '/adicionar';
include __DIR__ . '/../layout/header.php';
?>

<div class="page-layout">
    <?php include __DIR__ . '/../menu.php'; ?>

    <div class="content-panel">
        <div class="header-action">
            <h3><?= $edicao ? 'Editar categoria' : 'Cadastrar nova categoria' ?></h3>
        </div>

        <form action="<?= BASE_URL ?>/categorias<?= $rota ?>" method="post" class="card-form">
            <div class="form-group">
                <label for="categoria">Nome da categoria:</label>
                <input type="text" id="categoria" name="categoria" class="form-control" required
                    value="<?= htmlspecialchars(filter_input(INPUT_POST, 'categoria') ?? ($categorias['categoria'] ?? '')) ?>">
            </div>

            <div class="form-group">
                <label for="descricao">Descrição:</label>
                <input type="text" id="descricao" name="descricao" class="form-control" required
                    value="<?= htmlspecialchars(filter_input(INPUT_POST, 'descricao') ?? ($categorias['descricao'] ?? '')) ?>">
            </div>

            <div class="mt-3 d-flex gap-2">
                <button type="submit" class="btn <?= $edicao ? 'btn-warning' : 'btn-success' ?>"><?= $edicao ? 'Atualizar' : 'Salvar' ?></button>
                <a href="<?= BASE_URL ?>/categorias" class="btn btn-secondary">Voltar</a>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>
