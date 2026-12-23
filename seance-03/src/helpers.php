<?php
function chemin_courant(): string
{
    $chemin = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
    return $chemin === '/' ? '/' : rtrim($chemin, '/');
}

// Échappe un texte avant affichage
function e(?string $texte): string
{
    return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
}

// Couleur de la pastille selon l'état
function classe_etat(string $etat): string
{
    return match ($etat) {
        'Disponible' => 'text-bg-success',
        'Prêté'      => 'text-bg-warning',
        'En panne'   => 'text-bg-danger',
        default      => 'text-bg-secondary',
    };
}

function date_fr(string $date): string
{
    return date('d/m/Y', strtotime($date));
}

function date_valide(string $texte): bool
{
    $date = DateTime::createFromFormat('!Y-m-d', $texte);
    return $date !== false && $date->format('Y-m-d') === $texte;
}

// Construit une adresse de l'application
function url(string $chemin, array $parametres = []): string
{
    $url = '/' . ltrim($chemin, '/');
    return $parametres ? $url . '?' . http_build_query($parametres) : $url;
}

// Affiche un gabarit dans la mise en page
function vue(string $gabarit, array $donnees = [], string $titre = ''): void
{
    extract($donnees, EXTR_SKIP);
    ob_start();
    require RACINE . "/templates/$gabarit.php";
    $message = lire_message();
    $contenu = ob_get_clean();
    require RACINE . '/templates/layout.php';
}

function rediriger(string $chemin): never
{
    header('Location: ' . url($chemin));
    exit;
}

function erreur(int $code, string $message): never
{
    http_response_code($code);
    vue('erreur', ['code' => $code, 'message' => $message], "Erreur $code");
    exit;
}

// Garde un message pour la page suivante
function ajouter_message(string $texte): void
{
    $_SESSION['message'] = $texte;
}

// Donne le message puis l'efface
function lire_message(): ?string
{
    $message = $_SESSION['message'] ?? null;
    unset($_SESSION['message']);
    return $message;
}