<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    use HasFactory;

    protected $table = 'productos';

    protected function casts(): array
    {
        return [
            'id' => 'string',
            'codigo' => 'string',
            'nombre' => 'string',
            'precio' => 'float',
            'stock' => 'integer',
        ];
    }
}