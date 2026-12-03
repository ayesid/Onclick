<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Municipio extends Model
{
    use HasFactory;

    protected $fillable = ['codigo', 'nombre', 'departamento_id'];

    public function departamento()
    {
        return $this->belongsTo(Departamento::class);
    }

    public function persona()//uno a uno
    {
        return $this->hasOne('App\Models\Persona');
    }

    public function centroDeportivo(){
        return $this->hasMany('App\Models\CentroDeportivo');
    }

}
