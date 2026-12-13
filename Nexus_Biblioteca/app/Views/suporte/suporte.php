<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Suporte / Administração — SBE</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link
    href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@400;500;600;700;800&family=IBM+Plex+Mono:wght@400;500;600&display=swap"
    rel="stylesheet">
  <link rel="stylesheet" href="<?= base_url('css/styles.css') ?>">
</head>

<body>
  <div class="ribbon"><span class="g"></span><span class="y"></span><span class="w"></span></div>

  <header class="app-header">
    <div class="header-top">Governo do Estado do Ceará · Secretaria da Educação</div>
    <div class="header-main">
      <div class="header-brand">
        <div class="seal"><img src="<?= base_url('walter.jpg') ?>" alt="Logo da escola"></div>
        <div>
          <div class="school">Escola Estadual De Educação Profissional Walter Ramos de Araújo</div>
          <div class="sys">SBE · Painel de Suporte e Administração</div>
        </div>
      </div>

      <nav class="nav">
        <?= anchor('/suporte', 'Usuários Administrativos', ['class' => 'active']) ?>
      </nav>

      <div class="user-chip">
        <span class="role-badge" style="background:#e8f5e9;color:#2e7d32">Suporte</span>
        <span>Administração Geral</span>
        <?= anchor('/login/deslogar', 'Sair', ['class' => 'tbl-btn']) ?>
      </div>
    </div>
  </header>

  <main class="main">
    <div class="page-head">
      <div>
        <h1>Painel de Suporte</h1>
        <p>Gerencie o cadastro de bibliotecários e administradores com acesso ao sistema.</p>
      </div>
    </div>

    <div class="panel">
      <h2>Cadastrar Novo Usuário Administrativo</h2>
      <form method="post" action="<?= site_url('suporte/salvar') ?>">
        <?= csrf_field() ?>
        <div class="form-grid">
          <div class="field">
            <label>Tipo de Acesso</label>
            <select name="tipo_usuario" required>
              <option value="2">Bibliotecário (Tipo 2)</option>
              <option value="3">Suporte / Administrador (Tipo 3)</option>
            </select>
          </div>

          <div class="field">
            <label>Nome Completo</label>
            <input type="text" name="nome" placeholder="Ex.: Maria Clara dos Santos" required>
          </div>

          <div class="field">
            <label>CPF (apenas números)</label>
            <input type="text" name="cpf" placeholder="Ex.: 12345678900" maxlength="20" required>
          </div>

          <div class="field">
            <label>E-mail Institucional</label>
            <input type="email" name="email" placeholder="Ex.: maria.clara@walterramos.edu.br" required>
          </div>

          <div class="field">
            <label>Senha Provisória</label>
            <input type="password" name="senha" placeholder="Digite a senha de acesso" required>
          </div>
        </div>
        <button class="btn-primary small" type="submit">Cadastrar Usuário</button>
      </form>
    </div>

    <div class="section-row" style="margin-top:24px">
      <h2>Bibliotecários Cadastrados</h2>
    </div>

    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Nome</th>
            <th>CPF</th>
            <th>Função</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!empty($Bibliotecarios)): ?>
            <?php foreach ($Bibliotecarios as $b): ?>
              <tr>
                <td><?= esc($b['nome']) ?></td>
                <td><?= esc($b['cpf']) ?></td>
                <td><span class="role-badge" style="background:#fff3c4;color:#6b5200">Bibliotecário</span></td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr>
              <td colspan="3" style="text-align:center;color:var(--ink-soft)">
                Nenhum bibliotecário cadastrado.
              </td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

    <div class="section-row" style="margin-top:28px">
      <h2>Usuários de Suporte / Administradores</h2>
    </div>

    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Nome</th>
            <th>CPF</th>
            <th>Função</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!empty($Suportes)): ?>
            <?php foreach ($Suportes as $s): ?>
              <tr>
                <td><?= esc($s['nome']) ?></td>
                <td><?= esc($s['cpf']) ?></td>
                <td><span class="role-badge" style="background:#e8f5e9;color:#2e7d32">Suporte</span></td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr>
              <td colspan="3" style="text-align:center;color:var(--ink-soft)">
                Nenhum usuário de suporte cadastrado.
              </td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </main>
</body>

</html>
