<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alimento extends Model
{
    protected $fillable = ['tipo'];

    // Um alimento pode ter vários pratos
    public function pratos()
    {
        return $this->hasMany(Prato::class);
    }
}
