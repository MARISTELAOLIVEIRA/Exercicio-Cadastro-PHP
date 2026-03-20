<?php
$nome = $_POST['nome'] ?? '';
$email = $_POST['email'] ?? '';
$idade = $_POST['idade'] ?? '';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dados do Cadastro</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <div class="container">
    <div class="card">
      <h1>Dados Recebidos</h1>

      <p><strong>Nome:</strong> <?php echo htmlspecialchars($nome); ?></p>
      <p><strong>E-mail:</strong> <?php echo htmlspecialchars($email); ?></p>
      <p><strong>Idade:</strong> <?php echo htmlspecialchars($idade); ?></p>

      <div class="acoes">
        <a class="btn" href="cadastro.html">Novo cadastro</a>
        <a class="btn btn-secundario" href="index.html">Página inicial</a>
      </div>
    </div>
  </div>
</body>
</html>