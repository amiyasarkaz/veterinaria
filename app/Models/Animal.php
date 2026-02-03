<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Animal extends Model
{
    protected $table = 'animales';
    protected $primaryKey = 'id_animal';

    protected $fillable = [
        'nombre',
        'tipo',
        'peso',
        'enfermedad',
        'comentarios',
        'id_persona'
    ];

    public function dueno()
    {
        return $this->belongsTo(Dueno::class, 'id_persona');
    }
}
