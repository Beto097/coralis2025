<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class sucursal extends Model
{
    protected $table = "sucursal";

    public function configuracion()
    {
        return $this->hasOne(ConfiguracionSucursal::class, 'sucursal_id');
    }
}
