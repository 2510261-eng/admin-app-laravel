<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Workspace extends Model
{

protected $fillable = [
    'nombre',
    'descripcion',
    'user_id'
];


public function user()
{
    return $this->belongsTo(User::class);
}



public function pages()
{
    return $this->hasMany(Page::class);
}



public function tasks()
{
    return $this->hasMany(Task::class);
}


}
