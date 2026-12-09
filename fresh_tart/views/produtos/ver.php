<?php $tituloPagina = ($produto ? $produto['produto'] : 'Produto não encontrado') . ' | A Fresh Tart'; ?>
<?php $classeBody = 'ft-pagina-estampa'; ?>
<?php include __DIR__ . '/../layout/header.php'; ?>

<main class="ft-detalhe py-5">
    <div class="container">
        <div class="ft-detalhe-card p-4 p-md-5">

            <?php if (!$produto): ?>
                <div class="text-center py-4">
                    <h1 class="ft-titulo ft-detalhe-nome">Produto não encontrado</h1>
                    <p class="ft-texto">Esse doce não está mais no cardápio.</p>
                    <a href="<?= BASE_URL ?>/cardapio" class="btn ft-btn-login">Ver o cardápio</a>
                </div>
            <?php else: ?>
                <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
                    <div>
                        <h1 class="ft-titulo ft-detalhe-nome mb-1"><?= htmlspecialchars($produto['produto']) ?></h1>
                        <?php if ($produto['categoria']): ?>
                            <a href="<?= BASE_URL ?>/cardapio?categoria=<?= $produto['categoria_id'] ?>"
                                class="ft-subtitulo ft-detalhe-categoria"><?= htmlspecialchars($produto['categoria']) ?></a>
                        <?php endif; ?>
                    </div>
                    <a href="<?= BASE_URL ?>/cardapio" class="btn ft-btn-login">&larr; Voltar ao cardápio</a>
                </div>

                <div class="row g-4 align-items-center">
                    <div class="col-md-6 text-center">
                        <?php if ($foto = Upload::url($produto['imagem'])): ?>
                            <img src="<?= $foto ?>" alt="<?= htmlspecialchars($produto['produto']) ?>" class="img-fluid ft-detalhe-foto">
                        <?php else: ?>
                            <span class="ft-foto-vazia mx-auto">Foto em breve</span>
                        <?php endif; ?>
                    </div>

                    <div class="col-md-6">
                        <p class="ft-detalhe-preco mb-3">R$ <?= number_format($produto['valor'], 2, ',', '.') ?></p>

                        <form method="post" action="<?= BASE_URL ?>/carrinho/adicionar" class="ft-form-adicionar d-flex flex-wrap align-items-center gap-3 mb-4">
                            <input type="hidden" name="id" value="<?= $produto['id'] ?>">
                            <input type="hidden" name="voltar" value="<?= htmlspecialchars($_SERVER['REQUEST_URI']) ?>">

                            <div class="input-group ft-qtd-escolha" role="group" aria-label="Quantidade">
                                <button type="button" class="btn ft-qtd-botao" data-qtd-passo="-1" aria-controls="qtdProduto" aria-label="Diminuir">
                                    <i class="bi bi-dash" aria-hidden="true"></i>
                                </button>
                                <input type="number" id="qtdProduto" name="quantidade" class="form-control text-center"
                                    value="1" min="1" max="<?= Carrinho::MAX_POR_ITEM ?>" aria-label="Quantidade">
                                <button type="button" class="btn ft-qtd-botao" data-qtd-passo="1" aria-controls="qtdProduto" aria-label="Aumentar">
                                    <i class="bi bi-plus" aria-hidden="true"></i>
                                </button>
                            </div>

                            <button type="submit" class="btn ft-btn-login ft-btn-adicionar-grande">
                                <span class="ft-txt-adicionar"><i class="bi bi-bag-plus" aria-hidden="true"></i> Adicionar ao carrinho</span>
                                <span class="ft-txt-adicionado"><i class="bi bi-check-lg" aria-hidden="true"></i> Adicionado</span>
                            </button>
                        </form>

                        <p class="ft-texto mb-0"><?= nl2br(htmlspecialchars($produto['descricao'])) ?></p>
                    </div>
                </div>
            <?php endif; ?>

        </div>
    </div>
</main>

<?php include __DIR__ . '/../layout/footer.php'; ?>
