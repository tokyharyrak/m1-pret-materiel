<p><a href="<?= e(url('/equipements')) ?>">← Retour à la liste</a></p>

<div class="card mb-4">
  <div class="card-body">
    <span class="badge rounded-pill float-end <?= classe_etat($equipement['etat']) ?>"><?= e($equipement['etat']) ?></span>
    <h1 class="h4"><?= e($equipement['reference']) ?> · <?= e($equipement['designation']) ?></h1>
    <?php if ($equipement['etat'] === 'Disponible'): ?>
      <a href="<?= e(url('/prets/nouveau', ['equipement' => $equipement['id']])) ?>" class="btn btn-primary mt-2">Emprunter</a>
    <?php endif; ?>
  </div>
</div>

<h2 class="h4">Historique des prêts</h2>
<?php if (empty($prets)): ?>
  <p class="text-body-secondary">Aucun prêt enregistré.</p>
<?php else: ?>
  <ul class="list-group">
    <?php foreach ($prets as $pret): ?>
      <li class="list-group-item d-flex flex-wrap justify-content-between align-items-center gap-2">
        <span>
          <?= e($pret['emprunteur']) ?> · sorti le <?= e(date_fr($pret['date_sortie'])) ?>,
          retour prévu le <?= e(date_fr($pret['date_retour_prevue'])) ?>
          <?php if ($pret['date_retour_effective'] !== null): ?>
            · rendu le <?= e(date_fr($pret['date_retour_effective'])) ?>
          <?php endif; ?>
        </span>
        <?php if ($pret['date_retour_effective'] === null): ?>
          <form action="<?= e(url('/prets/' . $pret['id'] . '/retour')) ?>" method="post">
            <button type="submit" class="btn btn-sm btn-outline-primary">Enregistrer le retour</button>
          </form>
        <?php endif; ?>
      </li>
    <?php endforeach; ?>
  </ul>
<?php endif; ?>
