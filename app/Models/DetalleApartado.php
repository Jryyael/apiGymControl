<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Support\Carbon;

class DetalleApartado extends Pivot
{
    protected $table = 'detalle_apartados';

    public $incrementing = true;

    protected $fillable = [
        'apartado_id',
        'articulo_id',
        'fecha_entrega_real',
        'observaciones'
    ];

    public function apartado()
    {
        return $this->belongsTo(Apartado::class);
    }

    public function articulo()
    {
        return $this->belongsTo(Articulo::class);
    }

    public function getDiasRetrasoAttribute()
    {
        $esperada = Carbon::parse($this->apartado->fecha_entrega_esperada)->startOfDay();
        $fin = $this->fecha_entrega_real ?? Carbon::today();
        return max(0, (int) $esperada->diffInDays(Carbon::parse($fin)->startOfDay(), false));
    }
}
