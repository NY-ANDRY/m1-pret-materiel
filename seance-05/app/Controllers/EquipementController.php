<?php
namespace App\Controllers;

use App\Models\Equipement;
use App\Models\Pret;
use Exception;
use Flight;

class EquipementController
{
    public function liste(): void
    {
        $recherche = trim((string) (Flight::request()->query->q ?? ''));
        $equipements = Equipement::tous($recherche);
        Flight::render('liste', ['equipements' => $equipements]);
    }

    public function detail(string $id): void
    {
        $equipement = Equipement::trouver($id);

        if (!$equipement) {
            Flight::error(new Exception('Équipement introuvable.', 404));
        }

        $prets = Pret::deEquipement($id);
        Flight::render('detail', ['equipement' => $equipement, 'prets' => $prets]);
    }
}
