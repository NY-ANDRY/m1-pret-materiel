<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Equipement;
use App\Models\Pret;

class EquipementController extends Controller
{
    public function liste(): void
    {
        $equipements = Equipement::tous();
        $this->vue('liste', ['equipements' => $equipements], 'Équipements');
    }

    public function detail(int $id): void
    {
        $equipement = Equipement::trouver($id);

        if (!$equipement) {
            $this->erreur(404, 'Équipement introuvable.');
        }

        $prets = Pret::deEquipement($id);
        $this->vue('detail', ['equipement' => $equipement, 'prets' => $prets], 'Détail équipement');
    }
}
