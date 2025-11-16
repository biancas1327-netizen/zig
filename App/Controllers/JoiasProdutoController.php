<?php

namespace App\Controllers;

use App\Models\Produto;
use System\Controller\Controller;
use System\Get\Get;
use System\Post\Post;

class JoiasProdutoController extends Controller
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

    public function catalogo()
    {
        $produto = new Produto();
        
        // Buscar parâmetros de filtro
        $categoria = $this->get->data('categoria');
        $busca = $this->get->data('busca');
        $ordenar = $this->get->data('ordenar') ?? 'recentes';

        $query = $produto->select();

        // Aplicar filtros
        if ($busca) {
            $query->where('nome', 'LIKE', "%{$busca}%");
        }

        // Aplicar ordenação
        switch ($ordenar) {
            case 'menor-preco':
                $query->orderBy('preco', 'ASC');
                break;
            case 'maior-preco':
                $query->orderBy('preco', 'DESC');
                break;
            case 'nome':
                $query->orderBy('nome', 'ASC');
                break;
            default:
                $query->orderBy('id', 'DESC');
        }

        $produtos = $query->get();

        $this->view('joias/catalogo', $this->layout, compact('produtos', 'busca', 'ordenar'));
    }

    public function detalhes($idProduto)
    {
        $produto = new Produto();
        $produtoDetalhes = $produto->find($idProduto);

        if (!$produtoDetalhes) {
            header('Location: /joias/catalogo');
            exit;
        }

        // Buscar produtos relacionados
        $produtosRelacionados = $produto->select()
            ->where('id', '!=', $idProduto)
            ->limit(4)
            ->orderBy('id', 'DESC')
            ->get();

        $this->view('joias/produto-detalhes', $this->layout, compact('produtoDetalhes', 'produtosRelacionados'));
    }

    public function buscar()
    {
        $termo = $this->get->data('termo');
        $produto = new Produto();

        $resultados = $produto->select()
            ->where('nome', 'LIKE', "%{$termo}%")
            ->orWhere('descricao', 'LIKE', "%{$termo}%")
            ->limit(10)
            ->get();

        return $this->json([
            'success' => true,
            'produtos' => $resultados
        ]);
    }
}
