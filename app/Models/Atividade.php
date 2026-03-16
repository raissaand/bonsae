<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Atividade extends Model
{
    protected $table = 'atividades';
    public $timestamps = false;

    protected $fillable = ['nome', 'tipo', 'turma_id'];

    public function turma()
    {
        return $this->belongsTo(Turma::class);
    }

    public function participacoes()
    {
        return $this->hasMany(Participacao::class);
    }
}
