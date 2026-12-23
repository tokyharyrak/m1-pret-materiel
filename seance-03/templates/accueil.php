<h1 class="h2 mb-4"><?= e(NOM_APPLICATION) ?></h1>
<p>Consultez les équipements et enregistrez vos prêts.</p>

<h2 class="h4 mb-3">Tableau de bord</h2>
<div class="row g-3 mb-4">
  <?php foreach ($etats as $etat): ?>
    <div class="col-md-4">
      <div class="card text-center">
        <div class="card-body">
          <p class="display-6 mb-2"><?= (int) ($nombres[$etat] ?? 0) ?></p>
          <span class="badge rounded-pill <?= classe_etat($etat) ?>"><?= e($etat) ?></span>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
</div>

<a href="<?= e(url('/equipements')) ?>" class="btn btn-primary">Voir les équipements</a>
<a href="<?= e(url('/prets/nouveau')) ?>" class="btn btn-outline-primary">Nouveau prêt</a>
