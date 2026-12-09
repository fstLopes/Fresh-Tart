<?php

class CarrinhoController
{
    public function index()
    {
        $carrinho = $this->montar();
        require __DIR__ . '/../views/carrinho/index.php';
    }

    public function adicionar()
    {
        $this->exigirPost();

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        $quantidade = filter_input(INPUT_POST, 'quantidade', FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1, 'max_range' => Carrinho::MAX_POR_ITEM, 'default' => 1]
        ]) ?: 1;

        $produto = $id ? (new Produto())->buscarPorId($id) : false;

        if ($produto) {
            Carrinho::adicionar($id, $quantidade);
            $mensagem = $produto['produto'] . ' foi para o carrinho.';
        } else {
            $mensagem = 'Esse produto não está mais no cardápio.';
        }

        if ($this->veioDoJavascript()) {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode([
                'ok'         => (bool) $produto,
                'mensagem'   => $mensagem,
                'quantidade' => Carrinho::quantidadeTotal(),
            ]);
            exit;
        }

        $this->redirecionar($_POST['voltar'] ?? '/carrinho');
    }

    public function atualizar()
    {
        $this->exigirPost();

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        $itens = Carrinho::itens();

        if ($id && isset($itens[$id])) {
            $passo = ($_POST['acao'] ?? '') === 'menos' ? -1 : 1;
            Carrinho::definir($id, $itens[$id] + $passo);
        }

        $this->redirecionar('/carrinho');
    }

    public function remover()
    {
        $this->exigirPost();

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        if ($id) {
            Carrinho::remover($id);
        }

        $this->redirecionar('/carrinho');
    }

    public function finalizar()
    {
        $this->exigirPost();

        $carrinho = $this->montar();
        if (!$carrinho['itens']) {
            $this->redirecionar('/carrinho');
        }

        $agora = new DateTime('now', new DateTimeZone('America/Sao_Paulo'));

        $_SESSION['pedido_confirmado'] = [
            'numero' => random_int(1000, 9999),
            'data'   => $agora->format('d/m/Y') . ' às ' . $agora->format('H:i'),
            'itens'  => $carrinho['itens'],
            'total'  => $carrinho['total'],
        ];
        Carrinho::limpar();

        $this->redirecionar('/carrinho/confirmado');
    }

    public function confirmado()
    {
        $pedido = $_SESSION['pedido_confirmado'] ?? null;
        if (!$pedido) {
            $this->redirecionar('/carrinho');
        }

        require __DIR__ . '/../views/carrinho/confirmado.php';
    }


    private function montar(): array
    {
        $quantidades = Carrinho::itens();
        $produtos = (new Produto())->buscarPorIds(array_keys($quantidades));

        $porId = [];
        foreach ($produtos as $produto) {
            $porId[$produto['id']] = $produto;
        }

        $itens = [];
        $total = 0;
        foreach ($quantidades as $id => $quantidade) {
            if (!isset($porId[$id])) {
                Carrinho::remover($id);
                continue;
            }

            $produto = $porId[$id];
            $subtotal = $produto['valor'] * $quantidade;
            $total += $subtotal;

            $itens[] = [
                'id'         => $id,
                'produto'    => $produto['produto'],
                'categoria'  => $produto['categoria'],
                'imagem'     => $produto['imagem'],
                'valor'      => (float) $produto['valor'],
                'quantidade' => $quantidade,
                'subtotal'   => $subtotal,
            ];
        }

        return ['itens' => $itens, 'total' => $total, 'unidades' => Carrinho::quantidadeTotal()];
    }

    private function exigirPost(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirecionar('/carrinho');
        }
    }

    private function veioDoJavascript(): bool
    {
        return ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'fetch';
    }

    private function redirecionar(string $caminho): void
    {
        if (strpos($caminho, BASE_URL . '/') === 0) {
            $caminho = substr($caminho, strlen(BASE_URL));
        }
        if ($caminho === '' || $caminho[0] !== '/' || strpos($caminho, '//') === 0 || strpos($caminho, '\\') !== false) {
            $caminho = '/carrinho';
        }

        header('Location: ' . BASE_URL . $caminho);
        exit;
    }
}
