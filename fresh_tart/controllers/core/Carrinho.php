<?php

class Carrinho
{
    const MAX_POR_ITEM = 20;

    public static function itens(): array
    {
        return $_SESSION['carrinho'] ?? [];
    }

    public static function adicionar(int $id, int $quantidade = 1): void
    {
        $atual = self::itens()[$id] ?? 0;
        self::definir($id, $atual + $quantidade);
    }

    public static function definir(int $id, int $quantidade): void
    {
        if ($quantidade <= 0) {
            self::remover($id);
            return;
        }
        $_SESSION['carrinho'][$id] = min($quantidade, self::MAX_POR_ITEM);
    }

    public static function remover(int $id): void
    {
        unset($_SESSION['carrinho'][$id]);
    }

    public static function limpar(): void
    {
        unset($_SESSION['carrinho']);
    }

    public static function quantidadeTotal(): int
    {
        return array_sum(self::itens());
    }

    public static function reais(float $valor): string
    {
        return 'R$ ' . number_format($valor, 2, ',', '.');
    }
}
