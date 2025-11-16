<?php

namespace App\Controllers;

use App\Models\Produto;
use System\Controller\Controller;
use System\Get\Get;
use System\Post\Post;
use System\Session\Session;

class CarrinhoController extends Controller
{
    protected $post;
    protected $get;
    protected $layout;

    public function __construct()
    {
        parent::__construct();
        $this->layout = 'joias-layout';
        $this->post = new Post();
        $this->get = new Get();
    }

    public function index()
    {
        $carrinho = Session::get('carrinho_joias') ?? [];
        $itens = [];
        $total = 0;

        if (!empty($carrinho)) {
            $produto = new Produto();
            
            foreach ($carrinho as $idProduto => $quantidade) {
                $produtoData = $produto->find($idProduto);
                if ($produtoData) {
                    $subtotal = $produtoData->preco * $quantidade;
                    $itens[] = [
                        'produto' => $produtoData,
                        'quantidade' => $quantidade,
                        'subtotal' => $subtotal
                    ];
                    $total += $subtotal;
                }
            }
        }

        $this->view('joias/carrinho', $this->layout, compact('itens', 'total'));
    }

    public function adicionar()
    {
        $idProduto = $this->post->data('id_produto');
        $quantidade = $this->post->data('quantidade') ?? 1;

        $carrinho = Session::get('carrinho_joias') ?? [];

        if (isset($carrinho[$idProduto])) {
            $carrinho[$idProduto] += $quantidade;
        } else {
            $carrinho[$idProduto] = $quantidade;
        }

        Session::set('carrinho_joias', $carrinho);

        return $this->json([
            'success' => true,
            'message' => 'Produto adicionado ao carrinho!',
            'total_itens' => array_sum($carrinho)
        ]);
    }

    public function atualizar()
    {
        $idProduto = $this->post->data('id_produto');
        $quantidade = $this->post->data('quantidade');

        $carrinho = Session::get('carrinho_joias') ?? [];

        if ($quantidade > 0) {
            $carrinho[$idProduto] = $quantidade;
        } else {
            unset($carrinho[$idProduto]);
        }

        Session::set('carrinho_joias', $carrinho);

        return $this->json([
            'success' => true,
            'message' => 'Carrinho atualizado!',
            'total_itens' => array_sum($carrinho)
        ]);
    }

    public function remover()
    {
        $idProduto = $this->post->data('id_produto');

        $carrinho = Session::get('carrinho_joias') ?? [];
        unset($carrinho[$idProduto]);

        Session::set('carrinho_joias', $carrinho);

        return $this->json([
            'success' => true,
            'message' => 'Produto removido do carrinho!',
            'total_itens' => array_sum($carrinho)
        ]);
    }

    public function limpar()
    {
        Session::delete('carrinho_joias');

        return $this->json([
            'success' => true,
            'message' => 'Carrinho limpo!'
        ]);
    }

    public function totalItens()
    {
        $carrinho = Session::get('carrinho_joias') ?? [];
        $total = array_sum($carrinho);

        return $this->json([
            'success' => true,
            'total_itens' => $total
        ]);
    }
}
