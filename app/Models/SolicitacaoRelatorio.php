<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class SolicitacaoRelatorio extends Model
{
    use HasFactory;

    protected $fillable = [
        'tipo_relatorio',
        'formato',
        'parametros',
        'status',
        'usuario_id',
        'erro_mensagem',
        'progresso',
        'iniciado_em',
        'concluido_em'
    ];

    protected $casts = [
        'parametros' => 'array',
        'iniciado_em' => 'datetime',
        'concluido_em' => 'datetime'
    ];

    /**
     * Relacionamento com o relatório gerado
     */
    public function relatorioGerado(): HasOne
    {
        return $this->hasOne(RelatorioGerado::class, 'solicitacao_id');
    }

    /**
     * Scope para solicitações pendentes
     */
    public function scopePendentes($query)
    {
        return $query->where('status', 'pendente');
    }

    /**
     * Scope para solicitações em processamento
     */
    public function scopeProcessando($query)
    {
        return $query->where('status', 'processando');
    }

    /**
     * Scope para solicitações concluídas
     */
    public function scopeConcluidas($query)
    {
        return $query->where('status', 'concluido');
    }

    /**
     * Verifica se a solicitação está concluída
     */
    public function isConcluida(): bool
    {
        return $this->status === 'concluido';
    }

    /**
     * Verifica se a solicitação está em processamento
     */
    public function isProcessando(): bool
    {
        return $this->status === 'processando';
    }

    /**
     * Verifica se a solicitação falhou
     */
    public function isErro(): bool
    {
        return $this->status === 'erro';
    }
}
