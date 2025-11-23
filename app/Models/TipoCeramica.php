<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TipoCeramica extends Model
{
    use HasFactory;

    protected $table = 'tipo_ceramicas';
    protected $primaryKey = 'id_tipo_ceramica';

    protected $fillable = ['nombre'];

    public function productos()
    {
        return $this->hasMany(Producto::class, 'id_tipo_ceramica', 'id_tipo_ceramica');
    }
}
