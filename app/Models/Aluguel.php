<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Usuario;
use App\Models\Carro;

class Aluguel extends Model
{
    use HasFactory;

    protected $table = 'alugueis';

    protected $fillable = [
        'usuario_id',
        'carro_id',
        'data_inicio',
        'data_fim'
    ];

    // Relacionamento
    public function usuario()
    {
        return $this->belongsTo(Usuario::class);
    }

    public function carro()
    {
        return $this->belongsTo(Carro::class);
    }
}
