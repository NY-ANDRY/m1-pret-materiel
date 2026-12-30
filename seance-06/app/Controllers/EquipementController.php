<?php
namespace App\Controllers;

use App\Models\Equipement;
use App\Models\Pret;
use Flight;

class EquipementController
{
    public function liste(): void
    {
        $recherche = trim((string) (Flight::request()->query->q ?? ''));
        $equipements = Equipement::tous($recherche);
        afficher('liste', ['equipements' => $equipements], 'Équipements');
    }

    public function detail(string $id): void
    {
        $id = (int) $id;
        $equipement = Equipement::trouver($id);

        if (!$equipement) {
            erreur(404, 'Équipement introuvable.');
        }

        $prets = Pret::deEquipement($id);
        afficher('detail', ['equipement' => $equipement, 'prets' => $prets], 'Détail équipement');
    }
}
