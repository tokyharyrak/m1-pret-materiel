<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();

$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$equipement = false;
$prets = [];

if ($id !== false) {
    $stmt = $pdo->prepare('SELECT * FROM equipements WHERE id = ?');
    $stmt->execute([$id]);
    $equipement = $stmt->fetch();
}

if ($equipement === false) {
    http_response_code(404);
} else {
    // Historique, du plus récent au plus ancien
    $stmt = $pdo->prepare('SELECT * FROM prets WHERE equipement_id = ? ORDER BY date_sortie DESC, id DESC');
    $stmt->execute([$id]);
    $prets = $stmt->fetchAll();
}

$couleurs = [
    'Disponible' => 'text-bg-success',
    'Prêté'      => 'text-bg-warning',
    'En panne'   => 'text-bg-danger',
];

function dateFr(string $date): string
{
    return date('d/m/Y', strtotime($date));
}

$titre = $equipement ? $equipement['designation'] : 'Équipement introuvable';
$pageActive = 'liste';
require __DIR__ . '/inc/header.php';
?>
  <main class="container my-4">
    <p><a href="liste.php">← Retour à la liste</a></p>

    <?php if (!$equipement): ?>
      <h1 class="h2 mb-4">Équipement introuvable</h1>
      <div class="alert alert-danger" role="alert">Cet équipement n'existe pas.</div>
    <?php else: ?>
      <div class="card mb-4">
        <div class="card-body">
          <span class="badge rounded-pill float-end <?= $couleurs[$equipement['etat']] ?? 'text-bg-secondary' ?>"><?= e($equipement['etat']) ?></span>
          <h1 class="h4"><?= e($equipement['reference']) ?> · <?= e($equipement['designation']) ?></h1>
          <?php if ($equipement['etat'] === 'Disponible'): ?>
            <a href="formulaire.php?equipement=<?= (int) $equipement['id'] ?>" class="btn btn-primary mt-2">Emprunter</a>
          <?php endif; ?>
        </div>
      </div>

      <h2 class="h4">Historique des prêts</h2>
      <?php if (empty($prets)): ?>
        <p class="text-body-secondary">Aucun prêt enregistré.</p>
      <?php else: ?>
        <ul>
          <?php foreach ($prets as $pret): ?>
            <li>
              <?= e($pret['emprunteur']) ?> · sorti le <?= e(dateFr($pret['date_sortie'])) ?>,
              retour prévu le <?= e(dateFr($pret['date_retour_prevue'])) ?>
              <?php if ($pret['date_retour_effective']): ?>
                · rendu le <?= e(dateFr($pret['date_retour_effective'])) ?>
              <?php else: ?>
                · non rendu
              <?php endif; ?>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
    <?php endif; ?>
  </main>
<?php require __DIR__ . '/inc/footer.php'; ?>
