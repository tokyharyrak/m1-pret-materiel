<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();

// Nombre d'équipements par état
$nombres = $pdo->query('SELECT etat, COUNT(*) AS nombre FROM equipements GROUP BY etat')
    ->fetchAll(PDO::FETCH_KEY_PAIR);

$couleurs = [
    'Disponible' => 'text-bg-success',
    'Prêté'      => 'text-bg-warning',
    'En panne'   => 'text-bg-danger',
];

$titre = 'Accueil';
$pageActive = 'index';
require __DIR__ . '/inc/header.php';
?>
  <main class="container my-4">
    <h1 class="h2 mb-4">Prêt de matériel</h1>
    <p>Consultez les équipements et enregistrez vos prêts.</p>

    <h2 class="h4 mb-3">Tableau de bord</h2>
    <div class="row g-3 mb-4">
      <?php foreach ($couleurs as $etat => $couleur): ?>
        <div class="col-md-4">
          <div class="card text-center">
            <div class="card-body">
              <p class="display-6 mb-2"><?= (int) ($nombres[$etat] ?? 0) ?></p>
              <span class="badge rounded-pill <?= $couleur ?>"><?= e($etat) ?></span>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <a href="liste.php" class="btn btn-primary">Voir les équipements</a>
    <a href="formulaire.php" class="btn btn-outline-primary">Nouveau prêt</a>
  </main>
<?php require __DIR__ . '/inc/footer.php'; ?>
