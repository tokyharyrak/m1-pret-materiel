<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Équipements | Prêt de matériel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
</head>
<body>
  <header>
    <nav class="navbar navbar-expand-md bg-body-tertiary border-bottom">
      <div class="container">
        <a class="navbar-brand" href="index.php">Prêt de matériel</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-controls="menu" aria-expanded="false" aria-label="Afficher le menu">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menu">
          <ul class="navbar-nav ms-auto">
            <li class="nav-item">
              <a class="nav-link" href="index.php">Accueil</a>
            </li>
            <li class="nav-item">
              <a class="nav-link active" aria-current="page" href="liste.php">Équipements</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="formulaire.php">Nouveau prêt</a>
            </li>
          </ul>
        </div>
      </div>
    </nav>
  </header>

  <main class="container my-4">
    <h1 class="h2 mb-4">Équipements</h1>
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
          <tr>
            <td>VP-001</td>
            <td>Vidéoprojecteur</td>
            <td><span class="badge rounded-pill text-bg-success">Disponible</span></td>
            <td><a href="detail.php" class="btn btn-sm btn-outline-primary">Voir</a></td>
          </tr>
          <tr>
            <td>BAL-001</td>
            <td>Balance de précision</td>
            <td><span class="badge rounded-pill text-bg-warning">Prêté</span></td>
            <td><a href="detail.php" class="btn btn-sm btn-outline-primary">Voir</a></td>
          </tr>
          <tr>
            <td>CEN-001</td>
            <td>Centrifugeuse</td>
            <td><span class="badge rounded-pill text-bg-danger">En panne</span></td>
            <td><a href="detail.php" class="btn btn-sm btn-outline-primary">Voir</a></td>
          </tr>
          <tr>
            <td>PHM-001</td>
            <td>pH-mètre</td>
            <td><span class="badge rounded-pill text-bg-success">Disponible</span></td>
            <td><a href="detail.php" class="btn btn-sm btn-outline-primary">Voir</a></td>
          </tr>
        </tbody>
      </table>
    </div>
  </main>

  <footer class="container border-top py-3 mt-5 text-center text-body-secondary small">
    <p class="mb-0">© 2026 ITUniversity</p>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>