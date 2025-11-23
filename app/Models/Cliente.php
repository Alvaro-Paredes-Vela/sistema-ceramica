<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Cliente extends Model
{
    use HasFactory;

    protected $table = 'clientes';

    protected $fillable = [
        'nombre',
        'paterno',
        'materno',
        'correo',
        'telefono',
        'direccion',
        'foto',
    ];

    public function pedidos()
    {
        return $this->hasMany(Pedido::class, 'id_cliente', 'id');
        //                        ↑ tabla     ↑ clave foránea  ↑ clave primaria del cliente
    }
}
