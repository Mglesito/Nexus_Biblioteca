<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DadosTesteSeeder extends Seeder
{
    public function run()
    {
        $senhaPadrao = password_hash('senha123', PASSWORD_DEFAULT);

        // 1. USUÁRIOS
        $this->db->table('usuario')->ignore(true)->insertBatch([
            ['cpf' => '11111111111', 'email' => 'bibliotecario@walterramos.edu.br', 'senha' => $senhaPadrao, 'tipo_usuario' => 2],
            ['cpf' => '22222222222', 'email' => 'suporte@walterramos.edu.br', 'senha' => $senhaPadrao, 'tipo_usuario' => 3],
            ['cpf' => '33333333333', 'email' => 'anaclara@aluno.ce.gov.br', 'senha' => $senhaPadrao, 'tipo_usuario' => 1],
            ['cpf' => '44444444444', 'email' => 'lucas.gabriel@aluno.ce.gov.br', 'senha' => $senhaPadrao, 'tipo_usuario' => 1],
            ['cpf' => '55555555555', 'email' => 'beatriz.santos@aluno.ce.gov.br', 'senha' => $senhaPadrao, 'tipo_usuario' => 1],
            ['cpf' => '66666666666', 'email' => 'guilherme.alves@aluno.ce.gov.br', 'senha' => $senhaPadrao, 'tipo_usuario' => 1],
            ['cpf' => '77777777777', 'email' => 'juliana.pires@aluno.ce.gov.br', 'senha' => $senhaPadrao, 'tipo_usuario' => 1],
        ]);

        // 2. BIBLIOTECÁRIO
        $this->db->table('bibliotecario')->ignore(true)->insert([
            'cpf'  => '11111111111',
            'nome' => 'Carlos Eduardo da Silva',
        ]);

        // 3. SUPORTE
        $this->db->table('suporte')->ignore(true)->insert([
            'cpf'  => '22222222222',
            'nome' => 'Mariana Albuquerque Souza',
        ]);

        // 4. ALUNOS
        $this->db->table('aluno')->ignore(true)->insertBatch([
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
        ]);

        // 5. TOMBO
        $this->db->table('tombo')->ignore(true)->insertBatch([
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
        ]);
    }
}
