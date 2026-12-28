<?php
namespace App\Core;

class Controller
{

    public function __construct()
    {
    }

    protected function vue(string $gabarit, array $donnees = [], string $titre = ''): void
    {
        extract($donnees);
        ob_start();
        require RACINE . '/templates/' . $gabarit . '.php';
        $contenu = ob_get_clean();
        require RACINE . '/templates/layout.php';
    }

    protected function rediriger(string $chemin): void
    {
        header('Location: ' . url($chemin));
        exit;
    }

    protected function erreur(int $code = 500, string $message = "internal server error"): void
    {
        http_response_code($code);
        $titre = 'Erreur ' . $code;
        vue('erreur', ['code' => $code, 'message' => $message], $titre);
        exit;
    }
}