<?php
namespace App\Controllers;

use App\Models\Equipement;
use App\Models\Pret;
use Flight;

class PretController
{
    public function formulaire(): void
    {
        afficher('formulaire', [
            'equipements' => Equipement::disponibles(),
            'emprunteur' => '',
            'email' => '',
            'date_sortie' => '',
            'date_retour' => '',
            'remarques' => '',
            'equipement_choisi' => (int) (Flight::request()->query->equipement ?? 0),
            'erreurs' => [],
        ], 'Nouveau prêt');
    }

    public function enregistrer(): void
    {
        $valeurs = [
            'emprunteur' => trim((string) (Flight::request()->data->emprunteur ?? '')),
            'email' => trim((string) (Flight::request()->data->email ?? '')),
            'equipement' => (int) (Flight::request()->data->equipement ?? 0),
            'date_sortie' => trim((string) (Flight::request()->data->date_sortie ?? '')),
            'date_retour' => trim((string) (Flight::request()->data->date_retour ?? '')),
            'remarques' => trim((string) (Flight::request()->data->remarques ?? '')),
        ];

        $erreurs = Pret::valider($valeurs);

        if (!empty($erreurs)) {
            afficher('formulaire', [
                'equipements' => Equipement::disponibles(),
                'emprunteur' => $valeurs['emprunteur'],
                'email' => $valeurs['email'],
                'date_sortie' => $valeurs['date_sortie'],
                'date_retour' => $valeurs['date_retour'],
                'remarques' => $valeurs['remarques'],
                'equipement_choisi' => $valeurs['equipement'],
                'erreurs' => $erreurs,
            ], 'Nouveau prêt');
            return;
        }

        Pret::enregistrer($valeurs);
        Flight::redirect('/equipements/' . $valeurs['equipement']);
    }

    public function retour(string $id): void
    {
        $pret = Pret::rendre((int) $id);

        if (!$pret) {
            erreur(404, 'Prêt introuvable ou déjà rendu.');
        }

        Flight::redirect('/equipements/' . (int) $pret['equipement_id']);
    }
}
