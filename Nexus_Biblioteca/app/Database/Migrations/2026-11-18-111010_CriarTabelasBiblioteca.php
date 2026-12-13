<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CriarTabelasBiblioteca extends Migration
{
    public function up()
    {
        // Limpar tabelas antigas se existirem
        $tabelasAntigas = [
            'autor_obra',
            'obra',
            'autor',
            'editora',
            'genero',
            'historico',
            'emprestimo',
            'livro',
            'tombo',
            'suporte',
            'bibliotecario',
            'aluno',
            'tipo_usuario',
            'usuario',
        ];

        // Desativar verificação de chaves para limpeza
        $this->db->disableForeignKeyChecks();
        foreach ($tabelasAntigas as $tabela) {
            $this->forge->dropTable($tabela, true);
        }
        $this->db->enableForeignKeyChecks();

        // 1. Tabela usuario
        $this->forge->addField([
            'cpf' => [
                'type'       => 'VARCHAR',
                'constraint' => '20',
            ],
            'email' => [
                'type'       => 'VARCHAR',
                'constraint' => '150',
            ],
            'senha' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
            ],
            'tipo_usuario' => [
                'type'       => 'INT',
                'constraint' => 11,
                'comment'    => '1=Aluno, 2=Bibliotecario, 3=Suporte',
            ],
        ]);
        $this->forge->addKey('cpf', true);
        $this->forge->createTable('usuario', true);

        // 2. Tabela aluno
        $this->forge->addField([
            'cpf' => [
                'type'       => 'VARCHAR',
                'constraint' => '20',
            ],
            'nome' => [
                'type'       => 'VARCHAR',
                'constraint' => '150',
            ],
            'ano' => [
                'type'       => 'VARCHAR',
                'constraint' => '20',
            ],
            'turma' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
            ],
            'curso' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
            ],
            'endereco' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
                'null'       => true,
            ],
            'bairro' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
                'null'       => true,
            ],
            'contato' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
                'null'       => true,
            ],
            'data_entrada' => [
                'type' => 'DATE',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('cpf', true);
        $this->forge->createTable('aluno', true);

        // 3. Tabela bibliotecario
        $this->forge->addField([
            'cpf' => [
                'type'       => 'VARCHAR',
                'constraint' => '20',
            ],
            'nome' => [
                'type'       => 'VARCHAR',
                'constraint' => '150',
            ],
        ]);
        $this->forge->addKey('cpf', true);
        $this->forge->createTable('bibliotecario', true);

        // 4. Tabela suporte
        $this->forge->addField([
            'cpf' => [
                'type'       => 'VARCHAR',
                'constraint' => '20',
            ],
            'nome' => [
                'type'       => 'VARCHAR',
                'constraint' => '150',
            ],
        ]);
        $this->forge->addKey('cpf', true);
        $this->forge->createTable('suporte', true);

        // 5. Tabela tombo
        $this->forge->addField([
            'registro' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
            ],
            'data_entrada' => [
                'type' => 'DATE',
                'null' => true,
            ],
            'autor' => [
                'type'       => 'VARCHAR',
                'constraint' => '150',
                'null'       => true,
            ],
            'titulo' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
            ],
            'volume' => [
                'type'       => 'VARCHAR',
                'constraint' => '20',
                'null'       => true,
            ],
            'exemplar' => [
                'type'       => 'VARCHAR',
                'constraint' => '20',
                'null'       => true,
            ],
            'edicao' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
                'null'       => true,
            ],
            'ano' => [
                'type'       => 'VARCHAR',
                'constraint' => '10',
                'null'       => true,
            ],
            'local' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
                'null'       => true,
            ],
            'tipo_aquisicao' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
                'null'       => true,
            ],
            'codigo_genero' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
                'null'       => true,
            ],
        ]);
        $this->forge->addKey('registro', true);
        $this->forge->createTable('tombo', true);

        // 6. Tabela livro
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'registro' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
            ],
            'autor' => [
                'type'       => 'VARCHAR',
                'constraint' => '150',
                'null'       => true,
            ],
            'titulo' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
            ],
            'exemplar' => [
                'type'       => 'VARCHAR',
                'constraint' => '20',
                'null'       => true,
            ],
            'status' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
                'null'       => true,
            ],
            'emprestado' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'default'    => 0,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('registro');
        $this->forge->createTable('livro', true);

        // 7. Tabela emprestimo
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'registro' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
            ],
            'cpf' => [
                'type'       => 'VARCHAR',
                'constraint' => '20',
            ],
            'data_emprestimo' => [
                'type' => 'DATE',
            ],
            'data_devolucao' => [
                'type' => 'DATE',
            ],
            'devolvido' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'default'    => 0,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('registro');
        $this->forge->addKey('cpf');
        $this->forge->createTable('emprestimo', true);

        // 8. Tabela historico
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'data_hora' => [
                'type' => 'DATETIME',
            ],
            'acao' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
            ],
            'cpf_aluno' => [
                'type'       => 'VARCHAR',
                'constraint' => '20',
                'null'       => true,
            ],
            'nome_aluno' => [
                'type'       => 'VARCHAR',
                'constraint' => '150',
                'null'       => true,
            ],
            'registro_livro' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
                'null'       => true,
            ],
            'titulo_livro' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
                'null'       => true,
            ],
            'descricao' => [
                'type' => 'TEXT',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('historico', true);
    }

    public function down()
    {
        $this->db->disableForeignKeyChecks();
        $this->forge->dropTable('historico', true);
        $this->forge->dropTable('emprestimo', true);
        $this->forge->dropTable('livro', true);
        $this->forge->dropTable('tombo', true);
        $this->forge->dropTable('suporte', true);
        $this->forge->dropTable('bibliotecario', true);
        $this->forge->dropTable('aluno', true);
        $this->forge->dropTable('usuario', true);
        $this->db->enableForeignKeyChecks();
    }
}
