<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Equipement;
use App\Models\Pret;

class PretController extends Controller
{
    public function formulaire(): void
    {
        $this->vue('formulaire', [
            'equipements' => Equipement::disponibles(),
            'emprunteur' => '',
            'email' => '',
            'date_sortie' => '',
            'date_retour' => '',
            'remarques' => '',
            'equipement_choisi' => (int) $this->requete->get('equipement'),
            'erreurs' => [],
        ], 'Nouveau prêt');
    }

    public function enregistrer(): void
    {
        $valeurs = [
            'emprunteur' => $this->requete->post('emprunteur'),
            'email' => $this->requete->post('email'),
            'equipement' => (int) $this->requete->post('equipement'),
            'date_sortie' => $this->requete->post('date_sortie'),
            'date_retour' => $this->requete->post('date_retour'),
            'remarques' => $this->requete->post('remarques'),
        ];

        $erreurs = Pret::valider($valeurs);

        if (!empty($erreurs)) {
            $this->vue('formulaire', [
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
        $this->rediriger('/equipements/' . $valeurs['equipement']);
    }

    public function retour(int $id): void
    {
        $pret = Pret::rendre($id);

        if (!$pret) {
            $this->erreur(404, 'Prêt introuvable ou déjà rendu.');
        }

        $this->rediriger('/equipements/' . (int) $pret['equipement_id']);
    }
}
