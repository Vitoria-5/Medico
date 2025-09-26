<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Medico extends Model
{
    use HasFactory;
    protected $fillable = [
        'nome',
        'especialidade',
        'CRM',
        'data_nascimento',
        'CPF',
        'email_telefone',
        'horarios'
    ];
}
