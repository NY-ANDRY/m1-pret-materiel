<?php
namespace App\Controller;
use App\Core\Controller;
use App\Core\Database;

class EquipementController extends Controller
{

    public function __construct()
    {
        vue('accueil', [], 'Accueil');
    }

    public function liste(): void
    {
        $pdo = Database::connexion();
        $equipements = $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();
        vue('liste', ['equipements' => $equipements], 'Équipements');
    }

    public function detail(int $id): void
    {
        $pdo = Database::connexion();
        $stmt = $pdo->prepare('SELECT * FROM equipements WHERE id = ?');
        $stmt->execute([$id]);
        $equipement = $stmt->fetch();

        if (!$equipement) {
            erreur(404, 'Équipement introuvable.');
        }

        $stmt = $pdo->prepare('SELECT * FROM prets WHERE equipement_id = ? ORDER BY date_sortie DESC');
        $stmt->execute([$id]);
        $prets = $stmt->fetchAll();

        vue('detail', ['equipement' => $equipement, 'prets' => $prets], 'Détail équipement');
    }
}