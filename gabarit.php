<!doctype html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <link rel="stylesheet" href="style.css">
  <title><?= htmlspecialchars($titre) ?></title>
</head>

<body class="body-custom">
  <div class="container-custom">
    
    <header class="header-custom">
      <h1 class="title-custom">Mon Blog – Version Personnelle</h1>
      <p class="subtitle-custom">Un design épuré et soigneusement personnalisé</p>
    </header>

    <section>
      <?= $contenu ?>
    </section>

    <footer class="footer-custom">
      Réalisé par SaraLrs © <?= date('Y') ?>
    </footer>

  </div>
</body>
</html>
