<?php
function action_accueil(): void
{
    $nombres = connecter()
        ->query('SELECT etat, COUNT(*) FROM equipements GROUP BY etat')
        ->fetchAll(PDO::FETCH_KEY_PAIR);

    vue('accueil', [
        'etats'   => ['Disponible', 'Prêté', 'En panne'],
        'nombres' => $nombres,
    ], 'Accueil');
}

function action_liste(): void
{
    $q = is_string($_GET['q'] ?? null) ? trim($_GET['q']) : '';

    $stmt = connecter()->prepare('SELECT * FROM equipements WHERE designation LIKE ? ORDER BY reference');
    $stmt->execute(['%' . $q . '%']);

    vue('liste', ['equipements' => $stmt->fetchAll(), 'q' => $q], 'Équipements');
}

function action_detail(int $id): void
{
    $stmt = connecter()->prepare('SELECT * FROM equipements WHERE id = ?');
    $stmt->execute([$id]);
    $equipement = $stmt->fetch();

    if ($equipement === false) {
        erreur(404, "Cet équipement n'existe pas.");
    }

    $stmt = connecter()->prepare('SELECT * FROM prets WHERE equipement_id = ? ORDER BY date_sortie DESC, id DESC');
    $stmt->execute([$id]);

    vue('detail', ['equipement' => $equipement, 'prets' => $stmt->fetchAll()], $equipement['designation']);
}

function action_formulaire(): void
{
    afficher_formulaire([
        'emprunteur'  => '',
        'email'       => '',
        'equipement'  => (int) ($_GET['equipement'] ?? 0),
        'date_sortie' => '',
        'date_retour' => '',
        'remarques'   => '',
    ]);
}

function action_enregistrer(): void
{
    $valeurs = [];
    foreach (['emprunteur', 'email', 'date_sortie', 'date_retour', 'remarques'] as $champ) {
        $saisie = $_POST[$champ] ?? '';
        $valeurs[$champ] = is_string($saisie) ? trim($saisie) : '';
    }
    $valeurs['equipement'] = (int) ($_POST['equipement'] ?? 0);

    $erreurs = valider_pret($valeurs);
    if ($erreurs) {
        afficher_formulaire($valeurs, $erreurs);
        return;
    }

    $pdo = connecter();
    $pdo->beginTransaction();
    try {
        $stmt = $pdo->prepare(
            'INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques)
             VALUES (?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $valeurs['equipement'],
            $valeurs['emprunteur'],
            $valeurs['email'],
            $valeurs['date_sortie'],
            $valeurs['date_retour'],
            $valeurs['remarques'] !== '' ? $valeurs['remarques'] : null,
        ]);

        $stmt = $pdo->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = ?");
        $stmt->execute([$valeurs['equipement']]);
        $pdo->commit();
    } catch (PDOException $ex) {
        $pdo->rollBack();
        throw $ex;
    }
        ajouter_message('Prêt enregistré.');
    rediriger('/equipements/' . $valeurs['equipement']);
}

function action_retour(int $id): void
{
    $pdo = connecter();
    $stmt = $pdo->prepare('SELECT * FROM prets WHERE id = ?');
    $stmt->execute([$id]);
    $pret = $stmt->fetch();

    if ($pret === false) {
        erreur(404, "Ce prêt n'existe pas.");
    }
    if ($pret['date_retour_effective'] !== null) {
        erreur(409, 'Ce prêt a déjà été rendu.');
    }

    $pdo->beginTransaction();
    try {
        $stmt = $pdo->prepare('UPDATE prets SET date_retour_effective = ? WHERE id = ?');
        $stmt->execute([date('Y-m-d'), $id]);

        $stmt = $pdo->prepare("UPDATE equipements SET etat = 'Disponible' WHERE id = ?");
        $stmt->execute([$pret['equipement_id']]);
        $pdo->commit();
    } catch (PDOException $ex) {
        $pdo->rollBack();
        throw $ex;
    }
        ajouter_message('Retour enregistré.');
    rediriger('/equipements/' . $pret['equipement_id']);
}

// Fonctions utilisées par le formulaire

function afficher_formulaire(array $valeurs, array $erreurs = []): void
{
    $disponibles = connecter()
        ->query("SELECT id, reference, designation FROM equipements WHERE etat = 'Disponible' ORDER BY designation")
        ->fetchAll();

    vue('formulaire', [
        'valeurs'     => $valeurs,
        'erreurs'     => $erreurs,
        'disponibles' => $disponibles,
    ], 'Nouveau prêt');
}

function valider_pret(array $valeurs): array
{
    $erreurs = [];

    if ($valeurs['emprunteur'] === '') {
        $erreurs[] = "Le nom de l'emprunteur est obligatoire.";
    }
    if (!filter_var($valeurs['email'], FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "L'adresse e-mail n'est pas valide.";
    }

    $sortie_ok = date_valide($valeurs['date_sortie']);
    $retour_ok = date_valide($valeurs['date_retour']);
    if (!$sortie_ok) {
        $erreurs[] = 'La date de sortie est obligatoire et doit être valide.';
    }
    if (!$retour_ok) {
        $erreurs[] = 'La date de retour prévu est obligatoire et doit être valide.';
    }
    if ($sortie_ok && $retour_ok && $valeurs['date_retour'] < $valeurs['date_sortie']) {
        $erreurs[] = 'Le retour prévu ne peut pas être antérieur à la date de sortie.';
    }

    $stmt = connecter()->prepare("SELECT COUNT(*) FROM equipements WHERE id = ? AND etat = 'Disponible'");
    $stmt->execute([$valeurs['equipement']]);
    if ((int) $stmt->fetchColumn() === 0) {
        $erreurs[] = "Cet équipement n'est pas disponible.";
    }

    return $erreurs;
}
