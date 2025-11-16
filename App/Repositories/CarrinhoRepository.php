<?php

namespace App\Repositories;

use App\Models\Carrinho;
use App\Models\Joia;

class CarrinhoRepository
{
    protected $carrinho;
    protected $joia;

    public function __construct()
    {
        $this->carrinho = new Carrinho();
        $this->joia = new Joia();
    }

    public function obterItens($sessionId)
    {
        return $this->carrinho->itensCarrinho($sessionId);
    }

    public function adicionarItem($sessionId, $idJoia, $quantidade)
    {
        $joia = $this->joia->find($idJoia);
        
        if (!$joia || !$joia->ativo) {
            return ['success' => false, 'message' => 'Joia não encontrada ou inativa'];
        }

        if ($joia->estoque < $quantidade) {
            return ['success' => false, 'message' => 'Estoque insuficiente'];
        }

        $resultado = $this->carrinho->adicionarItem($sessionId, $idJoia, $quantidade, $joia->preco);
        
        if ($resultado) {
            return ['success' => true, 'message' => 'Item adicionado ao carrinho'];
        }
        
        return ['success' => false, 'message' => 'Erro ao adicionar item'];
    }

    public function atualizarQuantidade($idCarrinho, $quantidade)
    {
        $item = $this->carrinho->find($idCarrinho);
        
        if (!$item) {
            return ['success' => false, 'message' => 'Item não encontrado'];
        }

        $joia = $this->joia->find($item->id_joia);
        
        if ($joia->estoque < $quantidade) {
            return ['success' => false, 'message' => 'Estoque insuficiente'];
        }

        $resultado = $this->carrinho->atualizarQuantidade($idCarrinho, $quantidade);
        
        if ($resultado) {
            return ['success' => true, 'message' => 'Quantidade atualizada'];
        }
        
        return ['success' => false, 'message' => 'Erro ao atualizar quantidade'];
    }

    public function removerItem($idCarrinho)
    {
        return $this->carrinho->removerItem($idCarrinho);
    }

    public function limparCarrinho($sessionId)
    {
        return $this->carrinho->limparCarrinho($sessionId);
    }

    public function calcularTotal($sessionId)
    {
        return $this->carrinho->totalCarrinho($sessionId);
    }

    public function contarItens($sessionId)
    {
        return $this->carrinho->quantidadeItens($sessionId);
    }

    public function validarEstoque($sessionId)
    {
        $itens = $this->carrinho->itensCarrinho($sessionId);
        $erros = [];

        foreach ($itens as $item) {
            $joia = $this->joia->find($item->id_joia);
            
            if (!$joia || !$joia->ativo) {
                $erros[] = "Produto '{$item->nome}' não está mais disponível";
            } elseif ($joia->estoque < $item->quantidade) {
                $erros[] = "Estoque insuficiente para '{$item->nome}'. Disponível: {$joia->estoque}";
            }
        }

        return [
            'valido' => empty($erros),
            'erros' => $erros
        ];
    }
}
