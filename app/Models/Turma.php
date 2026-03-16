<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Turma extends Model
{
    protected $table = 'turmas';
    public $timestamps = false;

    protected $fillable = ['nome'];

    public function professores()
    {
        return $this->belongsToMany(Professor::class, 'professor_turma');
    }

    public function atividades()
    {
        return $this->hasMany(Atividade::class);
    }

    public function participacoes()
    {
        return $this->hasMany(Participacao::class);
    }
}
