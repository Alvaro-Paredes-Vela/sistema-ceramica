<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Medida extends Model
{
    use HasFactory;

    protected $table = 'medidas';
    protected $primaryKey = 'id_medida';

    protected $fillable = ['ancho_cm', 'largo_cm'];

    public function productos()
    {
        return $this->hasMany(Producto::class, 'id_medida', 'id_medida');
    }
}
