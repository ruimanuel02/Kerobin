<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Prato extends Model
{
    use HasFactory;

    protected $fillable = ['nome', 'preco', 'calorias', 'descricao', 'alimento_id'];

    // Cada prato pertence a UM alimento (categoria)
    public function alimento() {
        return $this->belongsTo(Alimento::class);
    }

    // Cada prato pode ter várias avaliações
    public function avaliacoes() {
        return $this->hasMany(Avaliacao::class);
    }

    // Média das avaliações
    public function mediaAvaliacao() {
        return $this->avaliacoes()->avg('nota');
    }
}
