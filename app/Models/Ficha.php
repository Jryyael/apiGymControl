<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ficha extends Model
{
    protected $fillable = [
        'socio_id',
        'peso',
        'estatura',
        'observaciones'
    ];

    public function socio()
    {
        return $this->belongsTo(Socio::class);
    }
}
