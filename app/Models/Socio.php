<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Socio extends Model
{
    protected $fillable = [
        'clave',
        'nombre',
        'telefono'
    ];

    public function ficha()
    {
        return $this->hasOne(Ficha::class);
    }

    public function apartados()
    {
        return $this->hasMany(Apartado::class);
    }
}
