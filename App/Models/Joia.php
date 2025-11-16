<?php

namespace App\Models;

use System\Model\Model;

class Joia extends Model
{
    protected $table = 'joias';
    protected $timestamps = true;

    public function __construct()
    {
        parent::__construct();
    }

    public function todasJoias($idEmpresa, $filtros = [])
    {
        $where = ["id_empresa = {$idEmpresa}", "ativo = 1"];
        
        if (!empty($filtros['categoria'])) {
            $where[] = "id_categoria = {$filtros['categoria']}";
        }
        
        if (!empty($filtros['busca'])) {
            $busca = $this->escape($filtros['busca']);
            $where[] = "(nome LIKE '%{$busca}%' OR descricao LIKE '%{$busca}%')";
        }
        
        if (!empty($filtros['preco_min'])) {
            $where[] = "preco >= {$filtros['preco_min']}";
        }
        
        if (!empty($filtros['preco_max'])) {
            $where[] = "preco <= {$filtros['preco_max']}";
        }
        
        $whereClause = implode(' AND ', $where);
        
        return $this->query(
            "SELECT j.*, c.nome as categoria_nome 
            FROM joias j 
            LEFT JOIN categorias_joias c ON j.id_categoria = c.id_categoria 
            WHERE {$whereClause} 
            ORDER BY j.destaque DESC, j.created_at DESC"
        );
    }

    public function joiasDestaque($idEmpresa, $limite = 6)
    {
        return $this->query(
            "SELECT j.*, c.nome as categoria_nome 
            FROM joias j 
            LEFT JOIN categorias_joias c ON j.id_categoria = c.id_categoria 
            WHERE j.id_empresa = {$idEmpresa} AND j.ativo = 1 AND j.destaque = 1 
            ORDER BY j.created_at DESC 
            LIMIT {$limite}"
        );
    }

    public function joiasPorCategoria($idEmpresa, $idCategoria)
    {
        return $this->query(
            "SELECT j.*, c.nome as categoria_nome 
            FROM joias j 
            LEFT JOIN categorias_joias c ON j.id_categoria = c.id_categoria 
            WHERE j.id_empresa = {$idEmpresa} AND j.id_categoria = {$idCategoria} AND j.ativo = 1 
            ORDER BY j.created_at DESC"
        );
    }

    public function getJoiaComCategoria($idJoia)
    {
        $result = $this->query(
            "SELECT j.*, c.nome as categoria_nome 
            FROM joias j 
            LEFT JOIN categorias_joias c ON j.id_categoria = c.id_categoria 
            WHERE j.id_joia = {$idJoia}"
        );
        
        return !empty($result) ? $result[0] : null;
    }

    public function joiasAdmin($idEmpresa, $busca = null)
    {
        $whereBusca = '';
        if ($busca) {
            $busca = $this->escape($busca);
            $whereBusca = "AND (j.nome LIKE '%{$busca}%' OR j.codigo_barras LIKE '%{$busca}%')";
        }
        
        return $this->query(
            "SELECT j.*, c.nome as categoria_nome 
            FROM joias j 
            LEFT JOIN categorias_joias c ON j.id_categoria = c.id_categoria 
            WHERE j.id_empresa = {$idEmpresa} {$whereBusca}
            ORDER BY j.created_at DESC"
        );
    }

    public function decrementaEstoque($idJoia, $quantidade)
    {
        $joia = $this->find($idJoia);
        if ($joia && $quantidade <= $joia->estoque) {
            $novoEstoque = $joia->estoque - $quantidade;
            $this->update(['estoque' => $novoEstoque], $idJoia);
            return true;
        }
        return false;
    }

    public function incrementaEstoque($idJoia, $quantidade)
    {
        $joia = $this->find($idJoia);
        if ($joia) {
            $novoEstoque = $joia->estoque + $quantidade;
            $this->update(['estoque' => $novoEstoque], $idJoia);
            return true;
        }
        return false;
    }

    public function verificaEstoque($idJoia, $quantidade)
    {
        $joia = $this->find($idJoia);
        return $joia && $joia->estoque >= $quantidade;
    }
}
