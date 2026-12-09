<?php
class HomeController {

    public function index() {
        $produtos   = (new Produto())->listar();
        $categorias = (new Categoria())->listar();
        $usuarios   = (new Usuario())->listar();

        $totalProdutos   = count($produtos);
        $totalCategorias = count($categorias);
        $totalUsuarios   = count($usuarios);

        $ultimosProdutos = array_slice($produtos, 0, 5);

        $produtosPorCategoria = [];
        foreach ($categorias as $categoria) {
            $produtosPorCategoria[$categoria['id']] = ['nome' => $categoria['categoria'], 'total' => 0];
        }

        $semFoto = 0;
        $semCategoria = 0;
        foreach ($produtos as $produto) {
            if (empty($produto['imagem'])) {
                $semFoto++;
            }

            if (empty($produto['categoria_id'])) {
                $semCategoria++;
            } elseif (isset($produtosPorCategoria[$produto['categoria_id']])) {
                $produtosPorCategoria[$produto['categoria_id']]['total']++;
            }
        }

        require __DIR__ . '/../views/admin/index.php';
    }
}
