<?php

class SiteController
{
    public function index()
    {

        try {
            $avaliacoes = (new Avaliacao())->recentes(3);
        } catch (PDOException $e) {
            $avaliacoes = [];
        }

        try {
            $destaques = (new Produto())->destaques(4);
        } catch (PDOException $e) {
            $destaques = [];
        }

        require __DIR__ . '/../views/home/index.php';
    }

    const ORDEM_CARDAPIO = ['Tortas', 'Bolos', 'Doces', 'Veganos', 'Proteicos', 'Bebidas'];

    public function cardapio()
    {
        $categoriaModel = new Categoria();
        $produtoModel = new Produto();

        $categoriaAtual = filter_input(INPUT_GET, 'categoria', FILTER_VALIDATE_INT) ?: null;

        $categorias = $categoriaModel->listarOrdemCadastro();
        usort($categorias, function ($a, $b) {
            $posA = array_search($a['categoria'], self::ORDEM_CARDAPIO);
            $posB = array_search($b['categoria'], self::ORDEM_CARDAPIO);
            return ($posA === false ? 99 : $posA) <=> ($posB === false ? 99 : $posB);
        });

        $produtos = $produtoModel->listarPorCategoria();
        $secoes = [];
        foreach ($categorias as $categoria) {
            $itens = array_filter($produtos, function ($produto) use ($categoria) {
                return $produto['categoria_id'] == $categoria['id'];
            });

            if ($itens) {
                $secoes[] = ['categoria' => $categoria, 'produtos' => $itens];
            }
        }

        $semCategoria = array_filter($produtos, function ($produto) {
            return $produto['categoria_id'] === null;
        });
        if ($semCategoria) {
            $secoes[] = ['categoria' => ['id' => 0, 'categoria' => 'Outros'], 'produtos' => $semCategoria];
        }

        require __DIR__ . '/../views/produtos/index.php';
    }

    public function produto()
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        $produtoModel = new Produto();
        $produto = $id ? $produtoModel->buscarPorId($id) : false;

        if (!$produto) {
            http_response_code(404);
        }

        require __DIR__ . '/../views/produtos/ver.php';
    }

}
