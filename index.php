<?php
  $nome  = "Flávia Glenda";
  $cargo = "Estudante de desenvolvimento de sistemas";
  $bio   = "Tenho 17 anos e estou cursando DS no Senai.";
  $links = [
    ["label" => "GitHub",   "url" => "https://github.com/flaviaglenda"],
    ["label" => "LinkedIn", "url" => "https://www.linkedin.com/in/fl%C3%A1via-glenda-1992a72b6/"],
    ["label" => "Instagram","url" => "https://www.instagram.com/flaviaglendaa_/"],
  ];
?>
<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Cartão de Visita — Flávia</title>
  <link rel="stylesheet" href="./style.css" />
</head>
<body>
  <main class="card">
    <img class="avatar" src="https://media.licdn.com/dms/image/v2/D4E03AQF-btqWQYiHvA/profile-displayphoto-shrink_800_800/B4EZaN7JHEGYAk-/0/1746137814789?e=1759363200&v=beta&t=su0Y2F9l9t_0198xr-Wf0oOmvT-1gVCbS-MSK_JaHWQ" alt="Foto de perfil" />

    <h1><?php echo htmlspecialchars($nome); ?></h1>
    <p class="role"><?php echo htmlspecialchars($cargo); ?></p>
    <p class="bio"><?php echo htmlspecialchars($bio); ?></p>

    <nav class="links">
      <?php foreach ($links as $l): ?>
        <a class="btn" href="<?php echo htmlspecialchars($l['url']); ?>" target="_blank" rel="noopener noreferrer">
          <?php echo htmlspecialchars($l['label']); ?>
        </a>
      <?php endforeach; ?>
    </nav>
  </main>
</body>
</html>
