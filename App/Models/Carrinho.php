<?php

namespace App\Models;

use System\Model\Model;

class Carrinho extends Model
{
    protected $table = 'carrinho';
    protected $timestamps = true;

    public function __construct()
    {
        parent::__construct();
    }

    public function itensCarrinho($sessionId)
    {
        return $this->query(
            "SELECT c.*, j.nome, j.imagem_principal, j.estoque, j.peso_gramas, j.pureza 
            FROM carrinho c 
            INNER JOIN joias j ON c.id_joia = j.id_joia 
            WHERE c.session_id = '{$sessionId}' 
            ORDER BY c.created_at DESC"
        );
    }

    public function itemExiste($sessionId, $idJoia)
    {
        $result = $this->query(
            "SELECT * FROM carrinho 
            WHERE session_id = '{$sessionId}' AND id_joia = {$idJoia}"
        );
        
        return !empty($result) ? $result[0] : null;
    }

    public function adicionarItem($sessionId, $idJoia, $quantidade, $precoUnitario)
    {
        $itemExistente = $this->itemExiste($sessionId, $idJoia);
        
        if ($itemExistente) {
            $novaQuantidade = $itemExistente->quantidade + $quantidade;
            return $this->update([
                'quantidade' => $novaQuantidade
            ], $itemExistente->id_carrinho);
        } else {
            return $this->insert([
                'session_id' => $sessionId,
                'id_joia' => $idJoia,
                'quantidade' => $quantidade,
                'preco_unitario' => $precoUnitario
            ]);
        }
    }

    public function atualizarQuantidade($idCarrinho, $quantidade)
    {
        return $this->update(['quantidade' => $quantidade], $idCarrinho);
    }

    public function removerItem($idCarrinho)
    {
        return $this->delete($idCarrinho);
    }

    public function limparCarrinho($sessionId)
    {
        return $this->query(
            "DELETE FROM carrinho WHERE session_id = '{$sessionId}'"
        );
    }

    public function totalCarrinho($sessionId)
    {
        $result = $this->query(
            "SELECT SUM(quantidade * preco_unitario) as total 
            FROM carrinho 
            WHERE session_id = '{$sessionId}'"
        );
        
        return $result[0]->total ?? 0;
    }

    public function quantidadeItens($sessionId)
    {
        $result = $this->query(
            "SELECT SUM(quantidade) as total_itens 
            FROM carrinho 
            WHERE session_id = '{$sessionId}'"
        );
        
        return $result[0]->total_itens ?? 0;
    }
}
