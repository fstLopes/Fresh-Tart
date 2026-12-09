<?php
$edicao = isset($usuario['id']);
$rota = $edicao ? '/editar?id=' . (int) $usuario['id'] : '/adicionar';
include __DIR__ . '/../layout/header.php';
?>

<div class="page-layout">
    <?php include __DIR__ . '/../menu.php'; ?>

    <div class="content-panel">
        <div class="header-action">
            <h3><?= $edicao ? 'Editar usuário' : 'Cadastrar novo usuário' ?></h3>
        </div>

        <form action="<?= BASE_URL ?>/usuarios<?= $rota ?>" method="post" class="card-form">
            <div class="form-group">
                <label for="nome">Nome completo:</label>
                <input type="text" id="nome" name="nome" class="form-control" required
                    value="<?= htmlspecialchars(filter_input(INPUT_POST, 'nome') ?? ($usuario['nome'] ?? '')) ?>">
            </div>

            <div class="form-group">
                <label for="email">E-mail:</label>
                <input type="email" id="email" name="email" class="form-control" required
                    value="<?= htmlspecialchars(filter_input(INPUT_POST, 'email') ?? ($usuario['email'] ?? '')) ?>">
            </div>

            <div class="form-group">
                <label for="senha">Senha:</label>
                <input type="password" id="senha" name="senha" class="form-control" minlength="6" autocomplete="new-password"
                    <?= $edicao ? '' : 'required' ?>
                    placeholder="<?= $edicao ? 'Deixe em branco para manter a senha atual' : 'Mínimo de 6 caracteres' ?>">
            </div>

            <div class="mt-3 d-flex gap-2">
                <button type="submit" class="btn <?= $edicao ? 'btn-warning' : 'btn-success' ?>"><?= $edicao ? 'Atualizar' : 'Salvar' ?></button>
                <a href="<?= BASE_URL ?>/usuarios" class="btn btn-secondary">Voltar</a>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>
