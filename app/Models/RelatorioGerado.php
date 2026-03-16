<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class RelatorioGerado extends Model
{
    use HasFactory;

    protected $table = 'relatorios_gerados';

    protected $fillable = [
        'solicitacao_id',
        'nome_arquivo',
        'caminho_arquivo',
        'tamanho_arquivo',
        'hash_arquivo',
        'expirado_em',
        'downloads_count'
    ];

    protected $casts = [
        'expirado_em' => 'datetime'
    ];

    /**
     * Relacionamento com a solicitação
     */
    public function solicitacao(): BelongsTo
    {
        return $this->belongsTo(SolicitacaoRelatorio::class, 'solicitacao_id');
    }

    /**
     * Incrementa o contador de downloads
     */
    public function incrementDownloads(): void
    {
        $this->increment('downloads_count');
    }

    /**
     * Verifica se o arquivo existe no storage
     */
    public function arquivoExiste(): bool
    {
        return Storage::exists($this->caminho_arquivo);
    }

    /**
     * Retorna a URL para download do arquivo
     */
    public function getUrlDownload(): string
    {
        return Storage::url($this->caminho_arquivo);
    }

    /**
     * Retorna o tamanho do arquivo formatado
     */
    public function getTamanhoFormatado(): string
    {
        if (!$this->tamanho_arquivo) {
            return 'N/A';
        }

        $bytes = (int) $this->tamanho_arquivo;
        $units = ['B', 'KB', 'MB', 'GB'];
        
        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }
        
        return round($bytes, 2) . ' ' . $units[$i];
    }

    /**
     * Verifica se o arquivo expirou
     */
    public function isExpirado(): bool
    {
        return $this->expirado_em && $this->expirado_em->isPast();
    }
}
