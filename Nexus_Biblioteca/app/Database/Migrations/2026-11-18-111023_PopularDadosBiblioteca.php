<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class PopularDadosBiblioteca extends Migration
{
    public function up()
    {
        $senhaPadrao = password_hash('senha123', PASSWORD_DEFAULT);

        // -------------------------------------------------------------
        // 1. POPULAR USUÁRIOS
        // -------------------------------------------------------------
        $usuarios = [
            // Bibliotecário (tipo_usuario = 2)
            [
                'cpf'          => '11111111111',
                'email'        => 'bibliotecario@walterramos.edu.br',
                'senha'        => $senhaPadrao,
                'tipo_usuario' => 2,
            ],
            // Suporte / Administrador (tipo_usuario = 3)
            [
                'cpf'          => '22222222222',
                'email'        => 'suporte@walterramos.edu.br',
                'senha'        => $senhaPadrao,
                'tipo_usuario' => 3,
            ],
            // Alunos (tipo_usuario = 1)
            [
                'cpf'          => '33333333333',
                'email'        => 'anaclara@aluno.ce.gov.br',
                'senha'        => $senhaPadrao,
                'tipo_usuario' => 1,
            ],
            [
                'cpf'          => '44444444444',
                'email'        => 'lucas.gabriel@aluno.ce.gov.br',
                'senha'        => $senhaPadrao,
                'tipo_usuario' => 1,
            ],
            [
                'cpf'          => '55555555555',
                'email'        => 'beatriz.santos@aluno.ce.gov.br',
                'senha'        => $senhaPadrao,
                'tipo_usuario' => 1,
            ],
            [
                'cpf'          => '66666666666',
                'email'        => 'guilherme.alves@aluno.ce.gov.br',
                'senha'        => $senhaPadrao,
                'tipo_usuario' => 1,
            ],
            [
                'cpf'          => '77777777777',
                'email'        => 'juliana.pires@aluno.ce.gov.br',
                'senha'        => $senhaPadrao,
                'tipo_usuario' => 1,
            ],
        ];
        $this->db->table('usuario')->insertBatch($usuarios);

        // -------------------------------------------------------------
        // 2. POPULAR BIBLIOTECÁRIO
        // -------------------------------------------------------------
        $this->db->table('bibliotecario')->insert([
            'cpf'  => '11111111111',
            'nome' => 'Carlos Eduardo da Silva',
        ]);

        // -------------------------------------------------------------
        // 3. POPULAR SUPORTE
        // -------------------------------------------------------------
        $this->db->table('suporte')->insert([
            'cpf'  => '22222222222',
            'nome' => 'Mariana Albuquerque Souza',
        ]);

        // -------------------------------------------------------------
        // 4. POPULAR ALUNOS
        // -------------------------------------------------------------
        $alunos = [
            [
                'cpf'          => '33333333333',
                'nome'         => 'Ana Clara Mendes Rocha',
                'ano'          => '3º Ano',
                'turma'        => 'Informática 3A',
                'curso'        => 'Informática para Internet',
                'endereco'     => 'Rua das Flores, 120',
                'bairro'       => 'Messejana',
                'contato'      => '(85) 98765-4321',
                'data_entrada' => '2024-02-01',
            ],
            [
                'cpf'          => '44444444444',
                'nome'         => 'Lucas Gabriel Ferreira Lima',
                'ano'          => '2º Ano',
                'turma'        => 'Redes 2B',
                'curso'        => 'Redes de Computadores',
                'endereco'     => 'Av. Washington Soares, 4500',
                'bairro'       => 'Edson Queiroz',
                'contato'      => '(85) 99123-4567',
                'data_entrada' => '2025-02-01',
            ],
            [
                'cpf'          => '55555555555',
                'nome'         => 'Beatriz Oliveira Santos',
                'ano'          => '1º Ano',
                'turma'        => 'Enfermagem 1A',
                'curso'        => 'Enfermagem',
                'endereco'     => 'Rua Barão do Rio Branco, 890',
                'bairro'       => 'Centro',
                'contato'      => '(85) 98888-1122',
                'data_entrada' => '2026-02-01',
            ],
            [
                'cpf'          => '66666666666',
                'nome'         => 'Guilherme Castro Alves',
                'ano'          => '3º Ano',
                'turma'        => 'Administração 3A',
                'curso'        => 'Administração',
                'endereco'     => 'Rua Costa Barros, 300',
                'bairro'       => 'Aldeota',
                'contato'      => '(85) 99444-5566',
                'data_entrada' => '2024-02-01',
            ],
            [
                'cpf'          => '77777777777',
                'nome'         => 'Juliana Martins Pires',
                'ano'          => '2º Ano',
                'turma'        => 'Informática 2B',
                'curso'        => 'Informática para Internet',
                'endereco'     => 'Av. Bezerra de Menezes, 1024',
                'bairro'       => 'São Gerardo',
                'contato'      => '(85) 99777-3344',
                'data_entrada' => '2025-02-01',
            ],
        ];
        $this->db->table('aluno')->insertBatch($alunos);

        // -------------------------------------------------------------
        // 5. POPULAR TOMBOS (LIVRO DE TOMBO)
        // -------------------------------------------------------------
        $tombos = [
            [
                'registro'       => 'T-2026-0001',
                'data_entrada'   => '2026-01-15',
                'autor'          => 'Machado de Assis',
                'titulo'         => 'Dom Casmurro',
                'volume'         => '1',
                'exemplar'       => '01',
                'edicao'         => '3ª edição',
                'ano'            => '2021',
                'local'          => 'Rio de Janeiro',
                'tipo_aquisicao' => 'Compra',
                'codigo_genero'  => 'Romance Clássico',
            ],
            [
                'registro'       => 'T-2026-0002',
                'data_entrada'   => '2026-01-15',
                'autor'          => 'George Orwell',
                'titulo'         => '1984',
                'volume'         => '1',
                'exemplar'       => '01',
                'edicao'         => '1ª edição',
                'ano'            => '2020',
                'local'          => 'São Paulo',
                'tipo_aquisicao' => 'Compra',
                'codigo_genero'  => 'Ficção Distópica',
            ],
            [
                'registro'       => 'T-2026-0003',
                'data_entrada'   => '2026-01-20',
                'autor'          => 'Paulo Coelho',
                'titulo'         => 'O Alquimista',
                'volume'         => '1',
                'exemplar'       => '01',
                'edicao'         => '10ª edição',
                'ano'            => '2018',
                'local'          => 'Rio de Janeiro',
                'tipo_aquisicao' => 'Doação',
                'codigo_genero'  => 'Literatura Brasileira',
            ],
            [
                'registro'       => 'T-2026-0004',
                'data_entrada'   => '2026-02-05',
                'autor'          => 'Robert C. Martin',
                'titulo'         => 'Código Limpo: Habilidades Práticas do Agile Software',
                'volume'         => '1',
                'exemplar'       => '01',
                'edicao'         => '1ª edição',
                'ano'            => '2019',
                'local'          => 'Rio de Janeiro',
                'tipo_aquisicao' => 'Compra',
                'codigo_genero'  => 'Tecnologia / TI',
            ],
            [
                'registro'       => 'T-2026-0005',
                'data_entrada'   => '2026-02-10',
                'autor'          => 'Aditya Y. Bhargava',
                'titulo'         => 'Entendendo Algoritmos',
                'volume'         => '1',
                'exemplar'       => '01',
                'edicao'         => '1ª edição',
                'ano'            => '2017',
                'local'          => 'São Paulo',
                'tipo_aquisicao' => 'Compra',
                'codigo_genero'  => 'Tecnologia / TI',
            ],
            [
                'registro'       => 'T-2026-0006',
                'data_entrada'   => '2026-02-15',
                'autor'          => 'Yuval Noah Harari',
                'titulo'         => 'Sapiens: Uma Breve História da Humanidade',
                'volume'         => '1',
                'exemplar'       => '01',
                'edicao'         => '5ª edição',
                'ano'            => '2020',
                'local'          => 'Porto Alegre',
                'tipo_aquisicao' => 'Doação',
                'codigo_genero'  => 'História / Não-ficção',
            ],
            [
                'registro'       => 'T-2026-0007',
                'data_entrada'   => '2026-03-01',
                'autor'          => 'Antoine de Saint-Exupéry',
                'titulo'         => 'O Pequeno Príncipe',
                'volume'         => '1',
                'exemplar'       => '01',
                'edicao'         => '4ª edição',
                'ano'            => '2022',
                'local'          => 'São Paulo',
                'tipo_aquisicao' => 'Compra',
                'codigo_genero'  => 'Fábula / Clássico',
            ],
            [
                'registro'       => 'T-2026-0008',
                'data_entrada'   => '2026-03-05',
                'autor'          => 'José de Alencar',
                'titulo'         => 'Iracema',
                'volume'         => '1',
                'exemplar'       => '01',
                'edicao'         => '2ª edição',
                'ano'            => '2021',
                'local'          => 'Fortaleza',
                'tipo_aquisicao' => 'Doação',
                'codigo_genero'  => 'Literatura Cearense',
            ],
            [
                'registro'       => 'T-2026-0009',
                'data_entrada'   => '2026-03-10',
                'autor'          => 'George Orwell',
                'titulo'         => 'A Revolução dos Bichos',
                'volume'         => '1',
                'exemplar'       => '01',
                'edicao'         => '3ª edição',
                'ano'            => '2020',
                'local'          => 'São Paulo',
                'tipo_aquisicao' => 'Compra',
                'codigo_genero'  => 'Sátira Política',
            ],
            [
                'registro'       => 'T-2026-0010',
                'data_entrada'   => '2026-03-15',
                'autor'          => 'Robert C. Martin',
                'titulo'         => 'Arquitetura Limpa: Guia para Design de Software',
                'volume'         => '1',
                'exemplar'       => '01',
                'edicao'         => '1ª edição',
                'ano'            => '2019',
                'local'          => 'Rio de Janeiro',
                'tipo_aquisicao' => 'Compra',
                'codigo_genero'  => 'Tecnologia / TI',
            ],
        ];
        $this->db->table('tombo')->insertBatch($tombos);

        // -------------------------------------------------------------
        // 6. POPULAR LIVROS (ACERVO)
        // -------------------------------------------------------------
        $livros = [
            [
                'registro'   => 'T-2026-0001',
                'autor'      => 'Machado de Assis',
                'titulo'     => 'Dom Casmurro',
                'exemplar'   => '1',
                'status'     => 'Disponível — bom estado',
                'emprestado' => 1, // Emprestado atualmente
            ],
            [
                'registro'   => 'T-2026-0002',
                'autor'      => 'George Orwell',
                'titulo'     => '1984',
                'exemplar'   => '1',
                'status'     => 'Disponível — bom estado',
                'emprestado' => 1, // Emprestado (em atraso)
            ],
            [
                'registro'   => 'T-2026-0003',
                'autor'      => 'Paulo Coelho',
                'titulo'     => 'O Alquimista',
                'exemplar'   => '1',
                'status'     => 'Disponível — bom estado',
                'emprestado' => 0,
            ],
            [
                'registro'   => 'T-2026-0004',
                'autor'      => 'Robert C. Martin',
                'titulo'     => 'Código Limpo: Habilidades Práticas do Agile Software',
                'exemplar'   => '1',
                'status'     => 'Disponível — bom estado',
                'emprestado' => 1, // Emprestado atualmente
            ],
            [
                'registro'   => 'T-2026-0005',
                'autor'      => 'Aditya Y. Bhargava',
                'titulo'     => 'Entendendo Algoritmos',
                'exemplar'   => '1',
                'status'     => 'Disponível — bom estado',
                'emprestado' => 0,
            ],
            [
                'registro'   => 'T-2026-0006',
                'autor'      => 'Yuval Noah Harari',
                'titulo'     => 'Sapiens: Uma Breve História da Humanidade',
                'exemplar'   => '1',
                'status'     => 'Disponível — bom estado',
                'emprestado' => 0,
            ],
            [
                'registro'   => 'T-2026-0007',
                'autor'      => 'Antoine de Saint-Exupéry',
                'titulo'     => 'O Pequeno Príncipe',
                'exemplar'   => '1',
                'status'     => 'Disponível — bom estado',
                'emprestado' => 0,
            ],
            [
                'registro'   => 'T-2026-0008',
                'autor'      => 'José de Alencar',
                'titulo'     => 'Iracema',
                'exemplar'   => '1',
                'status'     => 'Disponível — estado regular',
                'emprestado' => 0,
            ],
            [
                'registro'   => 'T-2026-0009',
                'autor'      => 'George Orwell',
                'titulo'     => 'A Revolução dos Bichos',
                'exemplar'   => '1',
                'status'     => 'Disponível — bom estado',
                'emprestado' => 0,
            ],
            [
                'registro'   => 'T-2026-0010',
                'autor'      => 'Robert C. Martin',
                'titulo'     => 'Arquitetura Limpa: Guia para Design de Software',
                'exemplar'   => '1',
                'status'     => 'Disponível — bom estado',
                'emprestado' => 0,
            ],
        ];
        $this->db->table('livro')->insertBatch($livros);

        // -------------------------------------------------------------
        // 7. POPULAR EMPRÉSTIMOS
        // -------------------------------------------------------------
        $hoje = date('Y-m-d');
        $emprestimos = [
            // Empréstimo 1: Ativo e no prazo (Ana Clara)
            [
                'registro'        => 'T-2026-0001',
                'cpf'             => '33333333333',
                'data_emprestimo' => date('Y-m-d', strtotime('-5 days')),
                'data_devolucao'  => date('Y-m-d', strtotime('+9 days')),
                'devolvido'       => 0,
            ],
            // Empréstimo 2: ATIVO E EM ATRASO (Lucas Gabriel - excelente para testar alertas de atraso)
            [
                'registro'        => 'T-2026-0002',
                'cpf'             => '44444444444',
                'data_emprestimo' => date('Y-m-d', strtotime('-25 days')),
                'data_devolucao'  => date('Y-m-d', strtotime('-11 days')),
                'devolvido'       => 0,
            ],
            // Empréstimo 3: Ativo e no prazo (Beatriz Oliveira)
            [
                'registro'        => 'T-2026-0004',
                'cpf'             => '55555555555',
                'data_emprestimo' => date('Y-m-d', strtotime('-3 days')),
                'data_devolucao'  => date('Y-m-d', strtotime('+11 days')),
                'devolvido'       => 0,
            ],
            // Empréstimo 4: Já devolvido no passado (Ana Clara)
            [
                'registro'        => 'T-2026-0003',
                'cpf'             => '33333333333',
                'data_emprestimo' => date('Y-m-d', strtotime('-40 days')),
                'data_devolucao'  => date('Y-m-d', strtotime('-26 days')),
                'devolvido'       => 1,
            ],
            // Empréstimo 5: Já devolvido no passado (Guilherme Castro)
            [
                'registro'        => 'T-2026-0007',
                'cpf'             => '66666666666',
                'data_emprestimo' => date('Y-m-d', strtotime('-30 days')),
                'data_devolucao'  => date('Y-m-d', strtotime('-16 days')),
                'devolvido'       => 1,
            ],
        ];
        $this->db->table('emprestimo')->insertBatch($emprestimos);

        // -------------------------------------------------------------
        // 8. POPULAR HISTÓRICO DE MOVIMENTAÇÕES
        // -------------------------------------------------------------
        $historico = [
            [
                'data_hora'      => date('Y-m-d H:i:s', strtotime('-40 days 10:15:00')),
                'acao'           => 'CADASTRO_TOMBO',
                'cpf_aluno'      => null,
                'nome_aluno'     => null,
                'registro_livro' => 'T-2026-0001',
                'titulo_livro'   => 'Dom Casmurro',
                'descricao'      => 'Novo tombo cadastrado',
            ],
            [
                'data_hora'      => date('Y-m-d H:i:s', strtotime('-40 days 10:30:00')),
                'acao'           => 'CADASTRO_TOMBO',
                'cpf_aluno'      => null,
                'nome_aluno'     => null,
                'registro_livro' => 'T-2026-0002',
                'titulo_livro'   => '1984',
                'descricao'      => 'Novo tombo cadastrado',
            ],
            [
                'data_hora'      => date('Y-m-d H:i:s', strtotime('-35 days 08:45:00')),
                'acao'           => 'CADASTRO_ALUNO',
                'cpf_aluno'      => '33333333333',
                'nome_aluno'     => 'Ana Clara Mendes Rocha',
                'registro_livro' => null,
                'titulo_livro'   => null,
                'descricao'      => 'Aluno cadastrado no sistema',
            ],
            [
                'data_hora'      => date('Y-m-d H:i:s', strtotime('-35 days 09:00:00')),
                'acao'           => 'CADASTRO_ALUNO',
                'cpf_aluno'      => '44444444444',
                'nome_aluno'     => 'Lucas Gabriel Ferreira Lima',
                'registro_livro' => null,
                'titulo_livro'   => null,
                'descricao'      => 'Aluno cadastrado no sistema',
            ],
            [
                'data_hora'      => date('Y-m-d H:i:s', strtotime('-25 days 14:20:00')),
                'acao'           => 'EMPRESTIMO',
                'cpf_aluno'      => '44444444444',
                'nome_aluno'     => 'Lucas Gabriel Ferreira Lima',
                'registro_livro' => 'T-2026-0002',
                'titulo_livro'   => '1984',
                'descricao'      => 'Livro emprestado',
            ],
            [
                'data_hora'      => date('Y-m-d H:i:s', strtotime('-16 days 11:10:00')),
                'acao'           => 'DEVOLUCAO',
                'cpf_aluno'      => '66666666666',
                'nome_aluno'     => 'Guilherme Castro Alves',
                'registro_livro' => 'T-2026-0007',
                'titulo_livro'   => 'O Pequeno Príncipe',
                'descricao'      => 'Livro devolvido',
            ],
            [
                'data_hora'      => date('Y-m-d H:i:s', strtotime('-5 days 09:30:00')),
                'acao'           => 'EMPRESTIMO',
                'cpf_aluno'      => '33333333333',
                'nome_aluno'     => 'Ana Clara Mendes Rocha',
                'registro_livro' => 'T-2026-0001',
                'titulo_livro'   => 'Dom Casmurro',
                'descricao'      => 'Livro emprestado',
            ],
            [
                'data_hora'      => date('Y-m-d H:i:s', strtotime('-3 days 15:40:00')),
                'acao'           => 'EMPRESTIMO',
                'cpf_aluno'      => '55555555555',
                'nome_aluno'     => 'Beatriz Oliveira Santos',
                'registro_livro' => 'T-2026-0004',
                'titulo_livro'   => 'Código Limpo: Habilidades Práticas do Agile Software',
                'descricao'      => 'Livro emprestado',
            ],
            [
                'data_hora'      => date('Y-m-d H:i:s', strtotime('-1 day 16:00:00')),
                'acao'           => 'RENOVACAO',
                'cpf_aluno'      => '33333333333',
                'nome_aluno'     => 'Ana Clara Mendes Rocha',
                'registro_livro' => 'T-2026-0001',
                'titulo_livro'   => 'Dom Casmurro',
                'descricao'      => 'Empréstimo renovado por 7 dias',
            ],
        ];
        $this->db->table('historico')->insertBatch($historico);
    }

    public function down()
    {
        $this->db->table('historico')->truncate();
        $this->db->table('emprestimo')->truncate();
        $this->db->table('livro')->truncate();
        $this->db->table('tombo')->truncate();
        $this->db->table('aluno')->truncate();
        $this->db->table('suporte')->truncate();
        $this->db->table('bibliotecario')->truncate();
        $this->db->table('usuario')->truncate();
    }
}
