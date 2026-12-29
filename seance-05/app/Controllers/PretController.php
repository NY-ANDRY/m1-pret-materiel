<?php
namespace App\Controllers;

use App\Models\Equipement;
use App\Models\Pret;
use Exception;
use Flight;

class PretController
{
    public function formulaire(): void
    {
        Flight::render('formulaire', [
            'equipements' => Equipement::disponibles(),
            'emprunteur' => '',
            'email' => '',
            'date_sortie' => '',
            'date_retour' => '',
            'remarques' => '',
            'equipement_choisi' => (int) Flight::request()->query->equipement,
            'erreurs' => [],
        ]);

    }

    public function enregistrer(): void
    {
        $valeurs = [
            'emprunteur' => Flight::request()->data->emprunteur,
            'email' => Flight::request()->data->email,
            'equipement' => (int) Flight::request()->data->equipement,
            'date_sortie' => Flight::request()->data->date_sortie,
            'date_retour' => Flight::request()->data->date_retour,
            'remarques' => Flight::request()->data->remarques,
        ];

        $erreurs = Pret::valider($valeurs);

        if (!empty($erreurs)) {
            Flight::render('formulaire', [
                'equipements' => Equipement::disponibles(),
                'emprunteur' => $valeurs['emprunteur'],
                'email' => $valeurs['email'],
                'date_sortie' => $valeurs['date_sortie'],
                'date_retour' => $valeurs['date_retour'],
                'remarques' => $valeurs['remarques'],
                'equipement_choisi' => $valeurs['equipement'],
                'erreurs' => $erreurs,
            ]);
            return;
        }

        Pret::enregistrer($valeurs);
        Flight::redirect('/equipements/' . $valeurs['equipement']);
    }

    public function retour(int $id): void
    {
        $pret = Pret::rendre($id);

        if (!$pret) {
            Flight::error(new Exception('Prêt introuvable ou déjà rendu.', 404));
        }

        Flight::redirect('/equipements/' . (int) $pret['equipement_id']);
    }
}
