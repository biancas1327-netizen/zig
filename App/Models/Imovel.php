<?php

namespace App\Models;

use System\Model\Model;

class Imovel extends Model
{
    protected $table = 'imoveis';
    protected $timestamps = true;

    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Busca todos os imóveis com filtros opcionais
     */
    public function buscarImoveis($filtros = [])
    {
        $where = ["deleted_at IS NULL"];
        
        if (!empty($filtros['tipo'])) {
            $tipo = $this->escape($filtros['tipo']);
            $where[] = "tipo = '{$tipo}'";
        }
        
        if (!empty($filtros['finalidade'])) {
            $finalidade = $this->escape($filtros['finalidade']);
            $where[] = "(finalidade = '{$finalidade}' OR finalidade = 'venda_aluguel')";
        }
        
        if (!empty($filtros['cidade'])) {
            $cidade = $this->escape($filtros['cidade']);
            $where[] = "cidade LIKE '%{$cidade}%'";
        }
        
        if (!empty($filtros['estado'])) {
            $estado = $this->escape($filtros['estado']);
            $where[] = "estado = '{$estado}'";
        }
        
        if (isset($filtros['preco_min']) && $filtros['preco_min'] !== '') {
            $where[] = "preco >= " . floatval($filtros['preco_min']);
        }
        
        if (isset($filtros['preco_max']) && $filtros['preco_max'] !== '') {
            $where[] = "preco <= " . floatval($filtros['preco_max']);
        }
        
        if (isset($filtros['quartos']) && $filtros['quartos'] > 0) {
            $where[] = "quartos >= " . intval($filtros['quartos']);
        }
        
        if (isset($filtros['status'])) {
            $status = $this->escape($filtros['status']);
            $where[] = "status = '{$status}'";
        }
        
        if (isset($filtros['destaque']) && $filtros['destaque'] == 1) {
            $where[] = "destaque = 1";
        }
        
        $whereClause = implode(' AND ', $where);
        $orderBy = isset($filtros['ordem']) ? $filtros['ordem'] : 'data_cadastro DESC';
        
        return $this->query(
            "SELECT * FROM {$this->table} 
            WHERE {$whereClause} 
            ORDER BY {$orderBy}"
        );
    }

    /**
     * Busca imóvel por ID com suas imagens
     */
    public function buscarPorIdComImagens($id)
    {
        $id = intval($id);
        
        $imovel = $this->query(
            "SELECT * FROM {$this->table} 
            WHERE id = {$id} AND deleted_at IS NULL"
        );
        
        if (!empty($imovel)) {
            $imovel = $imovel[0];
            
            // Buscar imagens
            $imagens = $this->query(
                "SELECT * FROM imovel_imagens 
                WHERE id_imovel = {$id} 
                ORDER BY principal DESC, ordem ASC"
            );
            
            $imovel['imagens'] = $imagens ?: [];
            
            // Buscar características
            $caracteristicas = $this->query(
                "SELECT caracteristica FROM imovel_caracteristicas 
                WHERE id_imovel = {$id}"
            );
            
            $imovel['caracteristicas'] = $caracteristicas ?: [];
            
            return $imovel;
        }
        
        return null;
    }

    /**
     * Busca imóveis em destaque
     */
    public function buscarDestaques($limite = 6)
    {
        return $this->query(
            "SELECT i.*, 
            (SELECT caminho_imagem FROM imovel_imagens 
             WHERE id_imovel = i.id AND principal = 1 
             LIMIT 1) as imagem_principal
            FROM {$this->table} i
            WHERE i.destaque = 1 
            AND i.status = 'disponivel' 
            AND i.deleted_at IS NULL
            ORDER BY i.data_cadastro DESC
            LIMIT {$limite}"
        );
    }

    /**
     * Busca cidades disponíveis
     */
    public function buscarCidades()
    {
        return $this->query(
            "SELECT DISTINCT cidade, estado 
            FROM {$this->table} 
            WHERE deleted_at IS NULL 
            ORDER BY cidade ASC"
        );
    }

    /**
     * Conta imóveis por filtros
     */
    public function contarImoveis($filtros = [])
    {
        $where = ["deleted_at IS NULL"];
        
        if (!empty($filtros['tipo'])) {
            $tipo = $this->escape($filtros['tipo']);
            $where[] = "tipo = '{$tipo}'";
        }
        
        if (!empty($filtros['status'])) {
            $status = $this->escape($filtros['status']);
            $where[] = "status = '{$status}'";
        }
        
        $whereClause = implode(' AND ', $where);
        
        $result = $this->query(
            "SELECT COUNT(*) as total FROM {$this->table} WHERE {$whereClause}"
        );
        
        return $result[0]['total'] ?? 0;
    }
}
