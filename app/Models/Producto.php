<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Producto extends Model
{
    use HasFactory;

    protected $table = 'productos';
    protected $primaryKey = 'id_producto';

    protected $fillable = [
        'nombre',
        'precio_caja',
        'piezas_por_caja',
        'imagen',
        'activo',
        'id_categoria',
        'id_tipo_ceramica',
        'id_medida',
    ];

    protected $casts = [
        'activo' => 'boolean',
        'precio_caja' => 'decimal:2',
    ];

    // Relaciones
    public function categoria()
    {
        return $this->belongsTo(Categoria::class, 'id_categoria', 'id_categoria');
    }

    public function tipoCeramica()
    {
        return $this->belongsTo(TipoCeramica::class, 'id_tipo_ceramica', 'id_tipo_ceramica');
    }

    public function medida()
    {
        return $this->belongsTo(Medida::class, 'id_medida', 'id_medida');
    }

    public function detallePedidos()
    {
        return $this->hasMany(DetallePedido::class, 'id_producto', 'id_producto');
    }

    public function inventario()
    {
        return $this->hasOne(Inventario::class, 'id_producto', 'id_producto');
    }
}
