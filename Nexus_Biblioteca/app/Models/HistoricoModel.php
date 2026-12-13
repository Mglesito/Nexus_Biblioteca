<?php

namespace App\Models;

use CodeIgniter\Model;

class HistoricoModel extends Model
{
    protected $table            = 'historico';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id',
        'data_hora',
        'acao',
        'cpf_aluno',
        'nome_aluno',
        'registro_livro',
        'titulo_livro',
        'descricao',
    ];

    protected bool $allowEmptyInserts = true;
    protected bool $updateOnlyChanged = true;

    // Dates
    protected $useTimestamps = false;
    protected $dateFormat    = 'datetime';

    /**
     * Registra uma nova ação no histórico do sistema.
     */
    public function registrarAcao(
        string $acao,
        ?string $cpfAluno = null,
        ?string $nomeAluno = null,
        ?string $registroLivro = null,
        ?string $tituloLivro = null,
        ?string $descricao = null
    ) {
        return $this->insert([
            'data_hora'      => date('Y-m-d H:i:s'),
            'acao'           => $acao,
            'cpf_aluno'      => $cpfAluno,
            'nome_aluno'     => $nomeAluno,
            'registro_livro' => $registroLivro,
            'titulo_livro'   => $tituloLivro,
            'descricao'      => $descricao,
        ]);
    }

    /**
     * Retorna a lista de movimentações em ordem decrescente de data/hora.
     */
    public function listarHistorico()
    {
        return $this->orderBy('data_hora', 'DESC')
            ->orderBy('id', 'DESC')
            ->findAll();
    }
}
