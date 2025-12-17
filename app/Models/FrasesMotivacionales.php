<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FrasesMotivacionales extends Model
{
    protected $table = 'frases_motivacionales';
    protected $primaryKey = 'id';
    protected $fillable = ['texto']; //se pueden llenar masivamente
    protected $hidden = ['created_at'];//no quiero que se muestr en array o json

}
//no hay ninguna relacion