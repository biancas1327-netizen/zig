<?php

namespace App\Models;

use System\Model\Model;

class PedidoJoia extends Model
{
    protected $table = 'pedidos_joias';
    protected $timestamps = true;

    public function __construct()
    {
        parent::__construct();
    }

    public function todosPedidos($idEmpresa, $filtros = [])
    {
        $where = ["id_empresa = {$idEmpresa}"];
        
        if (!empty($filtros['status'])) {
            $status = $this->escape($filtros['status']);
            $where[] = "status_pedido = '{$status}'";
        }
        
        if (!empty($filtros['data_inicio'])) {
            $where[] = "DATE(created_at) >= '{$filtros['data_inicio']}'";
        }
        
        if (!empty($filtros['data_fim'])) {
            $where[] = "DATE(created_at) <= '{$filtros['data_fim']}'";
        }
        
        $whereClause = implode(' AND ', $where);
        
        return $this->query(
            "SELECT * FROM pedidos_joias 
            WHERE {$whereClause} 
            ORDER BY created_at DESC"
        );
    }

    public function getPedidoCompleto($idPedido)
    {
        $pedido = $this->find($idPedido);
        
        if ($pedido) {
            $pedido->itens = $this->query(
                "SELECT * FROM itens_pedido_joias WHERE id_pedido = {$idPedido}"
            );
        }
        
        return $pedido;
    }

    public function criarPedido($dados)
    {
        $numeroPedido = 'PED-' . date('Ymd') . '-' . rand(1000, 9999);
        
        $dados['numero_pedido'] = $numeroPedido;
        $dados['created_at'] = date('Y-m-d H:i:s');
        
        return $this->insert($dados);
    }

    public function adicionarItem($idPedido, $item)
    {
        $item['id_pedido'] = $idPedido;
        $item['subtotal'] = $item['quantidade'] * $item['preco_unitario'];
        
        return $this->query(
            "INSERT INTO itens_pedido_joias 
            (id_pedido, id_joia, nome_joia, quantidade, preco_unitario, subtotal) 
            VALUES 
            ({$item['id_pedido']}, {$item['id_joia']}, '{$item['nome_joia']}', 
            {$item['quantidade']}, {$item['preco_unitario']}, {$item['subtotal']})"
        );
    }

    public function atualizarStatus($idPedido, $novoStatus)
    {
        return $this->update(['status_pedido' => $novoStatus], $idPedido);
    }

    public function estatisticasPedidos($idEmpresa)
    {
        $stats = $this->query(
            "SELECT 
                COUNT(*) as total_pedidos,
                SUM(CASE WHEN status_pedido = 'pendente' THEN 1 ELSE 0 END) as pendentes,
                SUM(CASE WHEN status_pedido = 'confirmado' THEN 1 ELSE 0 END) as confirmados,
                SUM(CASE WHEN status_pedido = 'entregue' THEN 1 ELSE 0 END) as entregues,
                SUM(total) as valor_total
            FROM pedidos_joias 
            WHERE id_empresa = {$idEmpresa}"
        );
        
        return $stats[0] ?? null;
    }

    public function pedidosRecentes($idEmpresa, $limite = 10)
    {
        return $this->query(
            "SELECT * FROM pedidos_joias 
            WHERE id_empresa = {$idEmpresa} 
            ORDER BY created_at DESC 
            LIMIT {$limite}"
        );
    }
}
