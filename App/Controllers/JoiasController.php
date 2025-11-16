<?php

namespace App\Controllers;

use App\Models\Produto;
use System\Controller\Controller;
use System\Get\Get;
use System\Post\Post;
use System\Session\Session;

class JoiasController extends Controller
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
        $produto = new Produto();
        
        // Buscar produtos em destaque (limitado a 6)
        $produtosDestaque = $produto->select()
            ->limit(6)
            ->orderBy('id', 'DESC')
            ->get();

        $this->view('joias/home', $this->layout, compact('produtosDestaque'));
    }

    public function sobre()
    {
        $this->view('joias/sobre', $this->layout);
    }

    public function contato()
    {
        $this->view('joias/contato', $this->layout);
    }

    public function enviarContato()
    {
        $nome = $this->post->data('nome');
        $email = $this->post->data('email');
        $telefone = $this->post->data('telefone');
        $mensagem = $this->post->data('mensagem');

        // Aqui você pode adicionar lógica para enviar email ou salvar no banco
        // Por enquanto, vamos apenas retornar sucesso
        
        Session::flash('mensagem', 'Mensagem enviada com sucesso! Entraremos em contato em breve.');
        Session::flash('tipo', 'success');

        return $this->json([
            'success' => true,
            'message' => 'Mensagem enviada com sucesso!'
        ]);
    }
}
