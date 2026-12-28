<?php

function chemin_courant(): string
{
    $chemin = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
    return $chemin === '/' ? '/' : rtrim($chemin, '/');
}

function e(?string $texte): string
{
    return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
}

function classe_etat(string $etat): string
{
    if ($etat === 'Disponible') {
        return 'badge-success';
    }
    if ($etat === 'Prêté') {
        return 'badge-warning';
    }
    return 'badge-error';
}

function url(string $chemin): string
{
    if ($chemin === '' || $chemin[0] !== '/') {
        $chemin = '/' . $chemin;
    }
    return $chemin;
}

function vue(string $gabarit, array $donnees = [], string $titre = ''): void
{
    extract($donnees);
    ob_start();
    require RACINE . '/templates/' . $gabarit . '.php';
    $contenu = ob_get_clean();
    require RACINE . '/templates/layout.php';
}

function rediriger(string $chemin): void
{
    header('Location: ' . url($chemin));
    exit;
}

function erreur(int $code, string $message): void
{
    http_response_code($code);
    $titre = 'Erreur ' . $code;
    vue('erreur', ['code' => $code, 'message' => $message], $titre);
    exit;
}
