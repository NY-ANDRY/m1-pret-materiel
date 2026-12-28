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

