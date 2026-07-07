<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Acuse extends Model
{
	protected $table='acuses';

    public function institucion(){
           return $this->belongsTo(Institucion::class,'institucion_id','id');
    }

    public function periodo(){
           return $this->belongsTo(Periodo::class,'periodo_id','id');
    }

    public function servidorespublicos(){
           return $this->hasMany(ServidoresPublico::class,'acuse_id','id');
    }

    public function personasfisicas(){
           return $this->hasMany(PersonasFisica::class,'acuse_id','id');
    }

    public function personasmorales(){
           return $this->hasMany(PersonasMoral::class,'acuse_id','id');
    }

}
