<?php
$tituloPagina = 'Pedido confirmado | A Fresh Tart';
?>
<?php include __DIR__ . '/../layout/header.php'; ?>

<main>
    <section class="ft-hero ft-hero-cardapio ft-hero-form">
        <div class="container">
            <div class="w-100 py-4">
                <h1 class="ft-titulo ft-hero-titulo">Pedido confirmado</h1>
            </div>
        </div>
    </section>

    <div class="ft-onda" aria-hidden="true"></div>

    <section class="ft-secao-cardapio ft-azul">
        <div class="container">
            <div class="ft-carrinho-caixa ft-pedido mx-auto p-4 p-md-5">
                <div class="text-center mb-4">
                    <i class="bi bi-check-circle ft-pedido-icone" aria-hidden="true"></i>
                    <h2 class="ft-titulo ft-carrinho-titulo mt-3 mb-2">Obrigado! Recebemos seu pedido.</h2>
                    <p class="ft-texto mb-1">Pedido nº <strong><?= $pedido['numero'] ?></strong>, feito em <?= $pedido['data'] ?>.</p>
                    <p class="ft-carrinho-aviso mb-0">O pagamento é feito na retirada, na loja.</p>
                </div>

                <h3 class="ft-subtitulo ft-pedido-subtitulo">Resumo</h3>
                <table class="table ft-pedido-tabela align-middle mb-4">
                    <thead>
                        <tr>
                            <th scope="col">Produto</th>
                            <th scope="col" class="text-center">Qtd.</th>
                            <th scope="col" class="text-end">Valor</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($pedido['itens'] as $item): ?>
                            <tr>
                                <td>
                                    <?= htmlspecialchars($item['produto']) ?>
                                    <small class="d-block ft-carrinho-unitario"><?= Carrinho::reais($item['valor']) ?> cada</small>
                                </td>
                                <td class="text-center"><?= $item['quantidade'] ?></td>
                                <td class="text-end"><?= Carrinho::reais($item['subtotal']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr class="ft-carrinho-total">
                            <th scope="row" colspan="2">Total</th>
                            <td class="text-end"><?= Carrinho::reais($pedido['total']) ?></td>
                        </tr>
                    </tfoot>
                </table>

                <div class="d-flex flex-wrap justify-content-center gap-2">
                    <a href="<?= BASE_URL ?>/cardapio" class="btn ft-btn-login px-4">Voltar ao cardápio</a>
                    <a href="<?= BASE_URL ?>/" class="btn ft-menu-admin px-4">Página inicial</a>
                </div>
            </div>
        </div>
    </section>

</main>

<?php
$rodapeClasse = 'ft-rodape-inicio';
include __DIR__ . '/../layout/footer.php';
