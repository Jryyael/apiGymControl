<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Apartado extends Model
{
    protected $fillable = [
        'socio_id',
        'fecha_apartado',
        'fecha_entrega_esperada'
    ];

    public function socio()
    {
        return $this->belongsTo(Socio::class);
    }

    public function articulos()
    {
        return $this->belongsToMany(Articulo::class, 'detalle_apartados')
            ->using(DetalleApartado::class)
            ->withPivot('id', 'fecha_entrega_real', 'observaciones')
            ->withTimestamps();
    }

    public function detalles()
    {
        return $this->hasMany(DetalleApartado::class);
    }
}
