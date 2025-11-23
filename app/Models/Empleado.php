<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Empleado extends Model
{
    use HasFactory;

    protected $table = 'empleados';

    protected $fillable = [
        'login',
        'password',
        'nombre',
        'paterno',
        'materno',
        'sueldo',
        'fechaIngreso',
        'fechaNacimiento',
        'sexo',
        'cargo',
    ];

    protected $hidden = [
        'password',
    ];

    protected $casts = [
        'fechaIngreso' => 'date',
        'fechaNacimiento' => 'date',
    ];

    // Método para establecer la contraseña hasheada
    public function setPasswordAttribute($value)
    {
        $this->attributes['password'] = Hash::make($value);
    }
}
