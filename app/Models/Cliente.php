<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    use HasFactory;

    // Nome da tabela (opcional, só se não seguir o padrão plural)
    protected $table = 'clientes';

    // Campos que podem ser preenchidos em massa (mass assignment)
    protected $fillable = [
        'nome',
        'email',
        'password',
        'morada',
        'nif',
    ];
    public function avaliacoes() { 
        return $this->hasMany(Avaliacao::class);
     }
}

