<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Articulo extends Model
{
    const DISPONIBLE = 'disponible';
    const APARTADO = 'apartado';
    const AGOTADO = 'agotado';

    protected $fillable = [
        'codigo',
        'nombre',
        'tipo',
        'estado'
    ];

    public function apartados()
    {
        return $this->belongsToMany(Apartado::class, 'detalle_apartados')
            ->using(DetalleApartado::class)
            ->withPivot('id', 'fecha_entrega_real', 'observaciones')
            ->withTimestamps();
    }
}
