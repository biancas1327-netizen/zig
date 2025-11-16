<?php

namespace App\Models;

use System\Model\Model;

class CategoriaJoia extends Model
{
    protected $table = 'categorias_joias';
    protected $timestamps = true;

    public function __construct()
    {
        parent::__construct();
    }

    public function categoriasAtivas()
    {
        return $this->query(
            "SELECT * FROM categorias_joias WHERE ativo = 1 ORDER BY nome ASC"
        );
    }

    public function todasCategorias()
    {
        return $this->query(
            "SELECT * FROM categorias_joias ORDER BY nome ASC"
        );
    }

    public function getById($idCategoria)
    {
        return $this->find($idCategoria);
    }
}
