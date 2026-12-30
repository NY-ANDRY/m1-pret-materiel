<?php

function chemin_courant(): string
{
    $chemin = parse_url(Flight::request()->url, PHP_URL_PATH) ?: '/';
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

function afficher(string $gabarit, array $donnees = [], string $titre = ''): void
{
    $donnees['titre'] = $titre;
    Flight::render($gabarit, $donnees, 'contenu');
    Flight::render('layout', $donnees);
}

function erreur(int $code, string $message): void
{
    ob_start();
    afficher('erreur', ['code' => $code, 'message' => $message], 'Erreur ' . $code);
    $html = (string) ob_get_clean();
    Flight::halt($code, $html);
}
