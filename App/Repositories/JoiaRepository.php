<?php

namespace App\Repositories;

use App\Models\Joia;
use App\Models\CategoriaJoia;

class JoiaRepository
{
    protected $joia;
    protected $categoria;

    public function __construct()
    {
        $this->joia = new Joia();
        $this->categoria = new CategoriaJoia();
    }

    public function listarJoias($idEmpresa, $filtros = [])
    {
        return $this->joia->todasJoias($idEmpresa, $filtros);
    }

    public function joiasDestaque($idEmpresa, $limite = 6)
    {
        return $this->joia->joiasDestaque($idEmpresa, $limite);
    }

    public function joiasPorCategoria($idEmpresa, $idCategoria)
    {
        return $this->joia->joiasPorCategoria($idEmpresa, $idCategoria);
    }

    public function buscarJoia($idJoia)
    {
        return $this->joia->getJoiaComCategoria($idJoia);
    }

    public function salvarJoia($dados)
    {
        return $this->joia->insert($dados);
    }

    public function atualizarJoia($dados, $idJoia)
    {
        return $this->joia->update($dados, $idJoia);
    }

    public function excluirJoia($idJoia)
    {
        return $this->joia->update(['ativo' => 0], $idJoia);
    }

    public function ativarJoia($idJoia)
    {
        return $this->joia->update(['ativo' => 1], $idJoia);
    }

    public function listarCategorias()
    {
        return $this->categoria->categoriasAtivas();
    }

    public function estatisticasJoias($idEmpresa)
    {
        $total = $this->joia->query(
            "SELECT COUNT(*) as total FROM joias WHERE id_empresa = {$idEmpresa} AND ativo = 1"
        );

        $valorEstoque = $this->joia->query(
            "SELECT SUM(preco * estoque) as valor_total FROM joias 
            WHERE id_empresa = {$idEmpresa} AND ativo = 1"
        );

        $pesoTotal = $this->joia->query(
            "SELECT SUM(peso_gramas * estoque) as peso_total FROM joias 
            WHERE id_empresa = {$idEmpresa} AND ativo = 1"
        );

        return [
            'total_joias' => $total[0]->total ?? 0,
            'valor_estoque' => $valorEstoque[0]->valor_total ?? 0,
            'peso_total' => $pesoTotal[0]->peso_total ?? 0
        ];
    }

    public function joiasMaisVendidas($idEmpresa, $limite = 10)
    {
        return $this->joia->query(
            "SELECT j.*, COUNT(ip.id_joia) as total_vendas, SUM(ip.quantidade) as quantidade_vendida
            FROM joias j
            INNER JOIN itens_pedido_joias ip ON j.id_joia = ip.id_joia
            INNER JOIN pedidos_joias p ON ip.id_pedido = p.id_pedido
            WHERE j.id_empresa = {$idEmpresa} AND p.status_pedido != 'cancelado'
            GROUP BY j.id_joia
            ORDER BY quantidade_vendida DESC
            LIMIT {$limite}"
        );
    }
}
