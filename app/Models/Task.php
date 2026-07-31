<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{

    protected $fillable = [

        'workspace_id',
        'titulo',
        'descripcion',
        'estado',
        'fecha_limite'

    ];


    public function workspace()
    {
        return $this->belongsTo(Workspace::class);
    }

}
