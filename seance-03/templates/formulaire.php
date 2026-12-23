<h1 class="h2 mb-4">Nouveau prêt</h1>

<?php if (!empty($erreurs)): ?>
  <div class="alert alert-danger" role="alert">
    <p class="mb-2">Le formulaire contient des erreurs :</p>
    <ul class="mb-0">
      <?php foreach ($erreurs as $erreur): ?>
        <li><?= e($erreur) ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
<?php endif; ?>

<form action="<?= e(url('/prets/nouveau')) ?>" method="post">
  <div class="mb-3">
    <label for="emprunteur" class="form-label">Nom de l'emprunteur</label>
    <input type="text" class="form-control" id="emprunteur" name="emprunteur" value="<?= e($valeurs['emprunteur']) ?>" required>
  </div>

  <div class="mb-3">
    <label for="email" class="form-label">E-mail</label>
    <input type="email" class="form-control" id="email" name="email" value="<?= e($valeurs['email']) ?>" required>
  </div>

  <div class="mb-3">
    <label for="equipement" class="form-label">Équipement</label>
    <select class="form-select" id="equipement" name="equipement" required>
      <option value="">Choisir un équipement</option>
      <?php foreach ($disponibles as $eq): ?>
        <option value="<?= (int) $eq['id'] ?>"<?= (int) $eq['id'] === $valeurs['equipement'] ? ' selected' : '' ?>><?= e($eq['designation']) ?> (<?= e($eq['reference']) ?>)</option>
      <?php endforeach; ?>
    </select>
  </div>

  <div class="row">
    <div class="col-md-6 mb-3">
      <label for="date_sortie" class="form-label">Date de sortie</label>
      <input type="date" class="form-control" id="date_sortie" name="date_sortie" value="<?= e($valeurs['date_sortie']) ?>" required>
    </div>
    <div class="col-md-6 mb-3">
      <label for="date_retour" class="form-label">Retour prévu</label>
      <input type="date" class="form-control" id="date_retour" name="date_retour" value="<?= e($valeurs['date_retour']) ?>" required>
    </div>
  </div>

  <div class="mb-3">
    <label for="remarques" class="form-label">Remarques</label>
    <textarea class="form-control" id="remarques" name="remarques" rows="3"><?= e($valeurs['remarques']) ?></textarea>
  </div>

  <button type="submit" class="btn btn-primary">Enregistrer le prêt</button>
</form>
