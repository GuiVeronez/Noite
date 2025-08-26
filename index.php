<?php
// index.php
require_once __DIR__ . '/config.php';

// Forçar timezone (opcional)
date_default_timezone_set('America/Sao_Paulo');

$errors = [];
$success = null;

// Processar envio do formulário
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $comentario = trim($_POST['comentario'] ?? '');

    // Validações simples
    if ($nome === '') {
        $errors[] = "Por favor, informe seu nome.";
    } elseif (mb_strlen($nome) > 100) {
        $errors[] = "Nome muito longo (máx 100 caracteres).";
    }

    if ($comentario === '') {
        $errors[] = "Por favor, escreva seu comentário.";
    } elseif (mb_strlen($comentario) > 2000) {
        $errors[] = "Comentário muito longo (máx 2000 caracteres).";
    }

    if (empty($errors)) {
        // Inserir no banco com prepared statement
        $stmt = $pdo->prepare("INSERT INTO comentarios (nome, comentario, data_publicacao) VALUES (:nome, :comentario, :data_publicacao)");
        $stmt->execute([
            ':nome' => $nome,
            ':comentario' => $comentario,
            ':data_publicacao' => date('Y-m-d H:i:s'),
        ]);
        $success = "Comentário publicado com sucesso!";
        // Limpar campos
        $nome = $comentario = '';
    }
}

// Buscar comentários (os mais recentes primeiro)
$stmt = $pdo->query("SELECT id, nome, comentario, data_publicacao FROM comentarios ORDER BY data_publicacao DESC");
$comentarios = $stmt->fetchAll();

// Dados das imagens e narrativas
$imagens = [
    [
        'file' => 'images/spfc.png',
        'titulo' => 'São Paulo FC',
        'texto' => 'O maior time de SP.'
    ],
    [
        'file' => 'images/botafogo.png',
        'titulo' => 'Botafogo',
        'texto' => 'O maior time do RJ.'
    ]
];

?><!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">    
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>A noite mais escura</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <header class="header">
      <h1 class="title">A noite mais escura</h1>
      <p class="note">Um espaço fotográfico — cada imagem carrega uma pequena narrativa.</p>
    </header>

    <main class="gallery" role="main" aria-label="Galeria de imagens">
      <?php foreach ($imagens as $img): ?>
        <article class="card">
          <?php if (file_exists($img['file'])): ?>
            <img src="<?= htmlspecialchars($img['file']) ?>" alt="<?= htmlspecialchars($img['titulo']) ?>">
          <?php else: ?>
            <div style="height:200px;display:flex;align-items:center;justify-content:center;background:#111;color:#666;">
              Imagem não encontrada: <?= htmlspecialchars(basename($img['file'])) ?>
            </div>
          <?php endif; ?>
          <div class="caption">
            <h3 style="margin:0 0 6px 0;font-size:16px;"><?= htmlspecialchars($img['titulo']) ?></h3>
            <p style="margin:0;"><?= htmlspecialchars($img['texto']) ?></p>
          </div>
        </article>
      <?php endforeach; ?>
    </main>

    <footer class="footer" role="contentinfo" aria-label="Comentários">
      <h2>Deixe sua opinião</h2>

      <?php if (!empty($errors)): ?>
        <div style="background:#3b0b0b;padding:10px;border-radius:8px;color:#fff;margin-bottom:10px;">
          <?php foreach ($errors as $e) echo '<div>' . htmlspecialchars($e) . '</div>'; ?>
        </div>
      <?php endif; ?>

      <?php if ($success): ?>
        <div style="background:#063b16;padding:10px;border-radius:8px;color:#dff0d8;margin-bottom:10px;">
          <?= htmlspecialchars($success) ?>
        </div>
      <?php endif; ?>

      <form class="comment-form" method="post" action="#comentarios" novalidate>
        <label>
          <input type="text" name="nome" placeholder="Seu nome" value="<?= htmlspecialchars($nome ?? '') ?>" required maxlength="100">
        </label>
        <label>
          <textarea name="comentario" placeholder="Escreva seu comentário..." required maxlength="2000"><?= htmlspecialchars($comentario ?? '') ?></textarea>
        </label>
        <div>
          <button type="submit">Publicar comentário</button>
        </div>
      </form>

      <section id="comentarios" class="comments-list" aria-label="Lista de comentários">
        <h3>Comentários (<?= count($comentarios) ?>)</h3>
        <?php if (empty($comentarios)): ?>
          <p class="note">Seja o primeiro a comentar.</p>
        <?php else: ?>
          <?php foreach ($comentarios as $c): ?>
            <div class="comment-item" aria-live="polite">
              <div class="comment-meta">
                <strong><?= htmlspecialchars($c['nome']) ?></strong>
                — <?= date('d/m/Y \à\s H:i', strtotime($c['data_publicacao'])) ?>
              </div>
              <div class="comment-body"><?= nl2br(htmlspecialchars($c['comentario'])) ?></div>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </section>
    </footer>
  </div>
</body>
</html>
