<?php
namespace App\Core;

class Router
{
    private array $routes = [];

    public function __construct(array $routes)
    {
        $this->routes = $routes;
    }

    public function repartir(Request $req): void
    {
        $chemin_connu = false;

        foreach ($this->routes as [$methode_route, $motif, [$classe, $methode]]) {
            if (preg_match($motif, $req->chemin(), $trouve) !== 1) {
                continue;
            }
            $chemin_connu = true;

            if ($methode_route !== $req->methode()) {
                continue;
            }

            array_shift($trouve);
            $controleur = new $classe($req);
            $controleur->$methode(...array_map('intval', $trouve));
            return;
        }

        $controleur = new Controller($req);
        if ($chemin_connu) {
            $controleur->erreur(405, 'Méthode non autorisée pour cette adresse.');
        }
        $controleur->erreur(404, 'Page introuvable.');
    }
}
