<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$q = is_string($_GET['q'] ?? null) ? trim($_GET['q']) : '';

// Expérience A : concaténation
$stmt = $pdo->prepare('SELECT * FROM equipements WHERE designation LIKE ? ORDER BY reference');
$stmt->execute(['%' . $q . '%']);
$equipements = $stmt->fetchAll();

// Couleur de la pastille selon l'état
$couleurs = [
    'Disponible' => 'text-bg-success',
    'Prêté'      => 'text-bg-warning',
    'En panne'   => 'text-bg-danger',
];

$titre = 'Équipements';
$pageActive = 'liste';
require __DIR__ . '/inc/header.php';
?>
  <main class="container my-4">
    <h1 class="h2 mb-4">Équipements</h1>

    <form action="liste.php" method="get" class="row g-2 mb-4">
      <div class="col-md-6">
        <label for="q" class="visually-hidden">Rechercher une désignation</label>
        <input type="search" class="form-control" id="q" name="q" value="<?= e($q) ?>" placeholder="Rechercher une désignation">
      </div>
      <div class="col-auto">
        <button type="submit" class="btn btn-primary">Rechercher</button>
      </div>
    </form>

    <?php if (empty($equipements)): ?>
      <div class="alert alert-info">Aucun équipement</div>
    <?php else: ?>
      <div class="table-responsive">
        <table class="table table-striped table-hover align-middle">
          <thead>
            <tr>
              <th scope="col">Référence</th>
              <th scope="col">Désignation</th>
              <th scope="col">État</th>
              <th scope="col">Action</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($equipements as $eq): ?>
              <tr>
                <td><?= e($eq['reference']) ?></td>
                <td><?= e($eq['designation']) ?></td>
                <td>
                  <span class="badge rounded-pill <?= $couleurs[$eq['etat']] ?? 'text-bg-secondary' ?>"><?= e($eq['etat']) ?></span>
                </td>
                <td><a class="btn btn-sm btn-outline-primary" href="detail.php?id=<?= (int) $eq['id'] ?>">Voir</a></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </main>
<?php require __DIR__ . '/inc/footer.php'; ?>
