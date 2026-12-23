<?php
require __DIR__ . '/inc/db.php';

$titre = 'Accueil';
$pageActive = 'index';
require __DIR__ . '/inc/header.php';
?>
  <main class="container my-4">
    <h1 class="h2 mb-4">Prêt de matériel</h1>
    <p>Consultez les équipements et enregistrez vos prêts.</p>
    <a href="liste.php" class="btn btn-primary">Voir les équipements</a>
    <a href="formulaire.php" class="btn btn-outline-primary">Nouveau prêt</a>
  </main>
<?php require __DIR__ . '/inc/footer.php'; ?>
