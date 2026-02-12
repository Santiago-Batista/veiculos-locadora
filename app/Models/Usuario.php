<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Aluguel;

class Usuario extends Model
{
    use HasFactory;

    protected $table = 'usuarios'; 

    protected $fillable = [
        'nome',
        'email',
        'senha',
        'status',
    ];

    protected $hidden = [
        'senha', 
    ];


    public function alugueis()
    {
        return $this->hasMany(Aluguel::class);
    }
}