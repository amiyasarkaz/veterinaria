<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dueno extends Model
{
    protected $table = 'duenos';
    protected $primaryKey = 'id_persona';

    protected $fillable = [
        'nombre',
        'apellido'
    ];

    public function animales()
    {
        return $this->hasMany(Animal::class, 'id_persona');
    }
}
