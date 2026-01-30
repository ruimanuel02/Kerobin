<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Avaliacao extends Model
{
    public function cliente() {
    return $this->belongsTo(Cliente::class);
}

public function prato() {
    return $this->belongsTo(Prato::class);
}

}
