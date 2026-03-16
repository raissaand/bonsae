<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Participacao extends Model
{
    protected $table = 'participacoes';
    public $timestamps = false;

    protected $fillable = [
        'aluno_id', 'atividade_id', 'turma_id', 'presenca',
        'horas', 'nota', 'conceito', 'status_avaliacao'
    ];

    protected $casts = [
        'presenca' => 'boolean',
        'horas' => 'decimal:2',
        'nota' => 'decimal:2'
    ];

    public function aluno()
    {
        return $this->belongsTo(Aluno::class);
    }

    public function atividade()
    {
        return $this->belongsTo(Atividade::class);
    }

    public function turma()
    {
        return $this->belongsTo(Turma::class);
    }
}
