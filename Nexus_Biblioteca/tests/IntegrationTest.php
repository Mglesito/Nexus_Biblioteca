<?php

class TestSuite
{
    private string $baseUrl = 'http://[::1]:8080';
    private string $cookieFile;
    private int $passes = 0;
    private int $fails = 0;

    public function __construct()
    {
        $this->cookieFile = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'ci_test_cookie_' . uniqid() . '.txt';
    }

    public function __destruct()
    {
        if (file_exists($this->cookieFile)) {
            @unlink($this->cookieFile);
        }
    }

    private function resetCookies()
    {
        if (file_exists($this->cookieFile)) {
            @unlink($this->cookieFile);
        }
    }

    private function request(string $method, string $path, array $data = [], bool $followRedirects = false): array
    {
        $ch = curl_init();
        $url = $this->baseUrl . $path;

        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HEADER, true);
        curl_setopt($ch, CURLOPT_COOKIEJAR, $this->cookieFile);
        curl_setopt($ch, CURLOPT_COOKIEFILE, $this->cookieFile);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, $followRedirects);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);

        if ($method === 'POST') {
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
        }

        $response = curl_exec($ch);
        $headerSize = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $redirectUrl = curl_getinfo($ch, CURLINFO_REDIRECT_URL);

        $headerStr = substr($response, 0, $headerSize);
        $body = substr($response, $headerSize);

        curl_close($ch);

        return [
            'code'        => $httpCode,
            'redirect'    => $redirectUrl,
            'body'        => $body,
            'header'      => $headerStr,
        ];
    }

    public function assert(bool $condition, string $testName, string $details = ''): void
    {
        if ($condition) {
            echo "  [PASS] {$testName}\n";
            $this->passes++;
        } else {
            echo "  [FAIL] {$testName} - {$details}\n";
            $this->fails++;
        }
    }

    public function run()
    {
        echo "=== INICIANDO TESTES DO NEXUS BIBLIOTECA ===\n\n";

        // -------------------------------------------------------------
        echo "1. TESTES DE SEGURANÇA E ACESSO DESLOGADO\n";
        // -------------------------------------------------------------
        $this->resetCookies();

        $res = $this->request('GET', '/bibliotecario/dashboard');
        $this->assert(in_array($res['code'], [302, 303]) && str_contains($res['header'], 'login'), 'Bloqueio de acesso anônimo ao dashboard do bibliotecário', "Code: {$res['code']}");

        $res = $this->request('GET', '/bibliotecario/acervo');
        $this->assert(in_array($res['code'], [302, 303]) && str_contains($res['header'], 'login'), 'Bloqueio de acesso anônimo ao acervo', "Code: {$res['code']}");

        $res = $this->request('GET', '/bibliotecario/tombo');
        $this->assert(in_array($res['code'], [302, 303]) && str_contains($res['header'], 'login'), 'Bloqueio de acesso anônimo a tombos', "Code: {$res['code']}");

        $res = $this->request('GET', '/bibliotecario/emprestimos');
        $this->assert(in_array($res['code'], [302, 303]) && str_contains($res['header'], 'login'), 'Bloqueio de acesso anônimo a empréstimos', "Code: {$res['code']}");

        $res = $this->request('GET', '/bibliotecario/leitores');
        $this->assert(in_array($res['code'], [302, 303]) && str_contains($res['header'], 'login'), 'Bloqueio de acesso anônimo a leitores', "Code: {$res['code']}");

        $res = $this->request('GET', '/bibliotecario/historico');
        $this->assert(in_array($res['code'], [302, 303]) && str_contains($res['header'], 'login'), 'Bloqueio de acesso anônimo ao histórico', "Code: {$res['code']}");

        $res = $this->request('GET', '/aluno/dashboard');
        $this->assert(in_array($res['code'], [302, 303]) && str_contains($res['header'], 'login'), 'Bloqueio de acesso anônimo ao dashboard do aluno', "Code: {$res['code']}");

        $res = $this->request('GET', '/suporte');
        $this->assert(in_array($res['code'], [302, 303]) && str_contains($res['header'], 'login'), 'Bloqueio de acesso anônimo ao painel de suporte', "Code: {$res['code']}");

        // -------------------------------------------------------------
        echo "\n2. TESTES DE AUTENTICAÇÃO COM ERRO\n";
        // -------------------------------------------------------------
        $res = $this->request('POST', '/login/verificar_usuario', ['cpf' => '00000000000', 'senha' => '123456']);
        $this->assert(in_array($res['code'], [302, 303]), 'Login rejeitado para CPF inexistente', "Code: {$res['code']}");

        $res = $this->request('POST', '/login/verificar_usuario', ['cpf' => '11111111111', 'senha' => 'senha_errada']);
        $this->assert(in_array($res['code'], [302, 303]), 'Login rejeitado para senha inválida', "Code: {$res['code']}");

        // -------------------------------------------------------------
        echo "\n3. TESTES DE AUTENTICAÇÃO E NAVEGAÇÃO - BIBLIOTECÁRIO\n";
        // -------------------------------------------------------------
        $this->resetCookies();

        // Login com Carlos Eduardo
        $res = $this->request('POST', '/login/verificar_usuario', ['cpf' => '11111111111', 'senha' => 'senha123']);
        $this->assert(in_array($res['code'], [302, 303]), 'Login do Bibliotecário realizado com sucesso', "Code: {$res['code']}");

        $res = $this->request('GET', '/');
        $this->assert(str_contains($res['header'], 'bibliotecario/dashboard'), 'Redirecionamento automático da Home para /bibliotecario/dashboard', "Redirect: {$res['redirect']}");

        // Dashboard do Bibliotecário
        $res = $this->request('GET', '/bibliotecario/dashboard');
        $this->assert($res['code'] === 200, 'Carregamento do Dashboard do Bibliotecário (200 OK)', "Code: {$res['code']}");
        $this->assert(str_contains($res['body'], 'Carlos Eduardo') || str_contains($res['body'], 'Bibliotecário'), 'Presença de identificação do Bibliotecário');
        $this->assert(str_contains($res['body'], '10') && str_contains($res['body'], 'Livros'), 'Contador correto de livros no acervo');
        $this->assert(str_contains($res['body'], '1984'), 'Exibição de livro em atraso no dashboard do bibliotecário');

        // Acervo (livros disponíveis)
        $res = $this->request('GET', '/bibliotecario/acervo');
        $this->assert($res['code'] === 200, 'Acesso à listagem de Acervo (200 OK)', "Code: {$res['code']}");
        $this->assert(str_contains($res['body'], 'O Alquimista') && str_contains($res['body'], 'Entendendo Algoritmos'), 'Exibição correta dos livros disponíveis no acervo');

        // Tombos
        $res = $this->request('GET', '/bibliotecario/tombo');
        $this->assert($res['code'] === 200, 'Acesso ao Livro de Tombo (200 OK)', "Code: {$res['code']}");
        $this->assert(str_contains($res['body'], 'T-2026-0001') && str_contains($res['body'], 'Dom Casmurro'), 'Exibição correta dos registros de tombo');

        // Alunos
        $res = $this->request('GET', '/bibliotecario/cadastro_aluno');
        $this->assert($res['code'] === 200, 'Acesso ao cadastro e listagem de Alunos (200 OK)', "Code: {$res['code']}");
        $this->assert(str_contains($res['body'], 'Ana Clara Mendes Rocha') && str_contains($res['body'], 'Lucas Gabriel'), 'Exibição correta dos alunos cadastrados');

        // Livros (Cadastro de livro individual)
        $res = $this->request('GET', '/bibliotecario/livros');
        $this->assert($res['code'] === 200, 'Acesso à página de cadastro de Livros (200 OK)', "Code: {$res['code']}");

        // Empréstimos
        $res = $this->request('GET', '/bibliotecario/emprestimos');
        $this->assert($res['code'] === 200, 'Acesso à gestão de Empréstimos (200 OK)', "Code: {$res['code']}");
        $this->assert(str_contains($res['body'], 'Lucas Gabriel Ferreira Lima') && str_contains($res['body'], 'Dom Casmurro'), 'Exibição correta dos empréstimos');

        // Leitores
        $res = $this->request('GET', '/bibliotecario/leitores');
        $this->assert($res['code'] === 200, 'Acesso à lista de Leitores com empréstimos ativos (200 OK)', "Code: {$res['code']}");
        $this->assert(str_contains($res['body'], 'Ana Clara Mendes Rocha'), 'Listagem do leitor ativo com contagem de empréstimo');

        // Histórico
        $res = $this->request('GET', '/bibliotecario/historico');
        $this->assert($res['code'] === 200, 'Acesso à tela de Histórico de Movimentações (200 OK)', "Code: {$res['code']}");
        $this->assert(str_contains($res['body'], 'EMPRÉSTIMO') || str_contains($res['body'], 'EMPRESTIMO'), 'Exibição de ações no histórico');

        // -------------------------------------------------------------
        echo "\n4. TESTES DE OPERAÇÕES DO BIBLIOTECÁRIO\n";
        // -------------------------------------------------------------
        // Testar renovação de empréstimo (adicionar 7 dias) no empréstimo 1
        $res = $this->request('GET', '/bibliotecario/emprestimos/adicionarDias/1');
        $this->assert(in_array($res['code'], [302, 303]), 'Execução da renovação de empréstimo (+7 dias)', "Code: {$res['code']}");

        // Testar devolução do empréstimo 3 (Código Limpo)
        $res = $this->request('GET', '/bibliotecario/emprestimos/devolver/3');
        $this->assert(in_array($res['code'], [302, 303]), 'Execução de devolução de livro via /devolver', "Code: {$res['code']}");

        // Verificar histórico atualizado após a devolução
        $res = $this->request('GET', '/bibliotecario/historico');
        $this->assert(str_contains($res['body'], 'Livro devolvido') || str_contains($res['body'], 'DEVOLUÇÃO'), 'Registro automático de devolução gravado no Histórico');

        // -------------------------------------------------------------
        echo "\n5. TESTES DE AUTENTICAÇÃO E NAVEGAÇÃO - ALUNO\n";
        // -------------------------------------------------------------
        $this->resetCookies();

        // Logar como Aluna Ana Clara
        $res = $this->request('POST', '/login/verificar_usuario', ['cpf' => '33333333333', 'senha' => 'senha123']);
        $this->assert(in_array($res['code'], [302, 303]), 'Login como Aluno realizado com sucesso', "Code: {$res['code']}");

        $res = $this->request('GET', '/');
        $this->assert(str_contains($res['header'], 'aluno/dashboard'), 'Redirecionamento automático da Home para /aluno/dashboard', "Redirect: {$res['redirect']}");

        // Dashboard Aluno
        $res = $this->request('GET', '/aluno/dashboard');
        $this->assert($res['code'] === 200, 'Acesso ao Dashboard do Aluno (200 OK)', "Code: {$res['code']}");
        $this->assert(str_contains($res['body'], 'Ana Clara Mendes Rocha'), 'Identificação da aluna no cabeçalho/dashboard');
        $this->assert(str_contains($res['body'], 'Informática 3A') || str_contains($res['body'], 'Dom Casmurro'), 'Exibição dos dados do aluno e seus empréstimos');

        // Catálogo para o aluno
        $res = $this->request('GET', '/aluno/catalogo');
        $this->assert($res['code'] === 200, 'Acesso ao Catálogo de Livros pelo Aluno (200 OK)', "Code: {$res['code']}");
        $this->assert(str_contains($res['body'], 'O Alquimista') || str_contains($res['body'], 'Entendendo Algoritmos'), 'Exibição dos livros disponíveis no catálogo');

        // Meus Empréstimos para o aluno
        $res = $this->request('GET', '/aluno/emprestimo');
        $this->assert($res['code'] === 200, 'Acesso à página "Meus Empréstimos" pelo Aluno (200 OK)', "Code: {$res['code']}");
        $this->assert(str_contains($res['body'], 'Dom Casmurro') || str_contains($res['body'], 'O Alquimista'), 'Exibição dos empréstimos do aluno');

        // -------------------------------------------------------------
        echo "\n6. TESTES DE AUTENTICAÇÃO E NAVEGAÇÃO - SUPORTE\n";
        // -------------------------------------------------------------
        $this->resetCookies();

        // Logar como Suporte Mariana
        $res = $this->request('POST', '/login/verificar_usuario', ['cpf' => '22222222222', 'senha' => 'senha123']);
        $this->assert(in_array($res['code'], [302, 303]), 'Login como Suporte realizado com sucesso', "Code: {$res['code']}");

        $res = $this->request('GET', '/');
        $this->assert(str_contains($res['header'], 'suporte'), 'Redirecionamento automático da Home para /suporte', "Redirect: {$res['redirect']}");

        // Painel Suporte
        $res = $this->request('GET', '/suporte');
        $this->assert($res['code'] === 200, 'Acesso ao Painel de Suporte (200 OK)', "Code: {$res['code']}");
        $this->assert(str_contains($res['body'], 'Carlos Eduardo da Silva'), 'Exibição do bibliotecário existente na lista');
        $this->assert(str_contains($res['body'], 'Cadastrar Novo Usuário') || str_contains($res['body'], 'Cadastrar Novo Bibliotecário'), 'Presença do formulário de cadastro administrativo');

        // Testar cadastro de novo bibliotecário via suporte
        $novoCpf = '99999999999';
        $res = $this->request('POST', '/suporte/salvar', [
            'tipo_usuario' => '2',
            'nome'  => 'Bibliotecário Teste Automatizado',
            'cpf'   => $novoCpf,
            'email' => 'teste.auto@walterramos.edu.br',
            'senha' => 'senha123'
        ]);
        $this->assert(in_array($res['code'], [302, 303]), 'Cadastro de novo bibliotecário via suporte', "Code: {$res['code']}");

        // Testar cadastro de novo suporte via painel
        $novoCpfSup = '88888888888';
        $res = $this->request('POST', '/suporte/salvar', [
            'tipo_usuario' => '3',
            'nome'  => 'Suporte Teste Automatizado',
            'cpf'   => $novoCpfSup,
            'email' => 'suporte.auto@walterramos.edu.br',
            'senha' => 'senha123'
        ]);
        $this->assert(in_array($res['code'], [302, 303]), 'Cadastro de novo suporte via painel', "Code: {$res['code']}");

        // Verificar novo bibliotecário e novo suporte na listagem
        $res = $this->request('GET', '/suporte');
        $this->assert(str_contains($res['body'], 'Bibliotecário Teste Automatizado'), 'Novo bibliotecário listado na tabela de suporte');
        $this->assert(str_contains($res['body'], 'Suporte Teste Automatizado'), 'Novo suporte listado na tabela de suporte');

        // -------------------------------------------------------------
        echo "\n================ RESUMO FINAL ================\n";
        echo "Total de Testes Executados: " . ($this->passes + $this->fails) . "\n";
        echo "Aprovados (PASS): {$this->passes}\n";
        echo "Falhas (FAIL): {$this->fails}\n";
        echo "==============================================\n";
    }
}

$suite = new TestSuite();
$suite->run();
