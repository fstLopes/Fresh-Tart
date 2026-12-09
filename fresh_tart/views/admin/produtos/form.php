<?php
$edicao = isset($produtos['id']);
$rota = $edicao ? '/editar?id=' . (int) $produtos['id'] : '/adicionar';
$categoriaSelecionada = filter_input(INPUT_POST, 'categoria_id') ?? ($produtos['categoria_id'] ?? '');
$foto = Upload::url($produtos['imagem'] ?? null);
include __DIR__ . '/../layout/header.php';
?>

<div class="page-layout">
    <?php include __DIR__ . '/../menu.php'; ?>

    <div class="content-panel">
        <div class="header-action">
            <h3><?= $edicao ? 'Editar produto' : 'Cadastrar novo produto' ?></h3>
        </div>

        <form action="<?= BASE_URL ?>/produtos<?= $rota ?>" method="post" enctype="multipart/form-data" class="card-form">
            <div class="form-group">
                <label for="produto">Nome do produto:</label>
                <input type="text" id="produto" name="produto" class="form-control" required
                    value="<?= htmlspecialchars(filter_input(INPUT_POST, 'produto') ?? ($produtos['produto'] ?? '')) ?>">
            </div>

            <div class="form-group">
                <label for="valor">Valor:</label>
                <input type="number" id="valor" name="valor" class="form-control" step="0.01" min="0" required
                    value="<?= htmlspecialchars(filter_input(INPUT_POST, 'valor') ?? ($produtos['valor'] ?? '')) ?>">
            </div>

            <div class="form-group">
                <label for="categoria_id">Categoria:</label>
                <select id="categoria_id" name="categoria_id" class="form-select">
                    <option value="">Sem categoria</option>
                    <?php foreach ($categorias as $categoria): ?>
                        <option value="<?= (int) $categoria['id'] ?>" <?= (string) $categoriaSelecionada === (string) $categoria['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($categoria['categoria']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="descricao">Descrição:</label>
                <textarea id="descricao" name="descricao" rows="3" class="form-control" required><?= htmlspecialchars(filter_input(INPUT_POST, 'descricao') ?? ($produtos['descricao'] ?? '')) ?></textarea>
            </div>

            <div class="form-group">
                <label for="imagem">Foto (opcional):</label>
                <?php if ($foto): ?>
                    <div class="mb-2">
                        <img src="<?= $foto ?>" alt="Foto atual" class="img-thumbnail" style="max-height: 120px;">
                    </div>
                <?php endif; ?>
                <input type="file" id="imagem" name="imagem" accept="image/jpeg,image/png,image/webp,image/gif" class="form-control">
                <small class="text-muted">
                    <?= $edicao ? 'Escolha um arquivo só se quiser trocar a foto. ' : '' ?>JPG, PNG, WEBP ou GIF, até 50 MB.
                </small>
            </div>

            <div class="mt-3 d-flex gap-2">
                <button type="submit" class="btn <?= $edicao ? 'btn-warning' : 'btn-success' ?>"><?= $edicao ? 'Atualizar' : 'Salvar' ?></button>
                <a href="<?= BASE_URL ?>/produtos" class="btn btn-secondary">Voltar</a>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>
