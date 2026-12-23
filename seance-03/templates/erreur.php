<h1 class="h2 mb-4">Erreur <?= (int) $code ?></h1>
<div class="alert alert-danger" role="alert"><?= e($message) ?></div>
<a href="<?= e(url('/')) ?>" class="btn btn-primary">Retour à l'accueil</a>
