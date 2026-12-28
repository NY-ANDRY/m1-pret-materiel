<?php
namespace App\Controller;
use App\Core\Controller;
use App\Core\Database;

class PretController extends Controller
{

    public function __construct()
    {
        vue('accueil', [], 'Accueil');
    }

    public function formulaire(): void
    {
        $pdo = Database::connexion();
        $equipements = $pdo->query("SELECT id, reference, designation FROM equipements WHERE etat = 'Disponible' ORDER BY reference")->fetchAll();
        $donnees = [
            'equipements' => $equipements,
            'emprunteur' => '',
            'email' => '',
            'date_sortie' => '',
            'date_retour' => '',
            'remarques' => '',
            'equipement_choisi' => (int) ($_GET['equipement'] ?? 0),
            'erreurs' => [],
        ];
        vue('formulaire', $donnees, 'Nouveau prêt');
    }

    public function enregistrer(): void
    {
        $pdo = Database::connexion();
        $equipements = $pdo->query("SELECT id, reference, designation FROM equipements WHERE etat = 'Disponible' ORDER BY reference")->fetchAll();

        $emprunteur = trim((string) ($_POST['emprunteur'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));
        $date_sortie = (string) ($_POST['date_sortie'] ?? '');
        $date_retour = (string) ($_POST['date_retour'] ?? '');
        $remarques = (string) ($_POST['remarques'] ?? '');
        $equipement_choisi = (int) ($_POST['equipement'] ?? 0);

        $erreurs = [];

        if ($emprunteur === '') {
            $erreurs[] = "Le nom de l'emprunteur est obligatoire.";
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $erreurs[] = "L'adresse e-mail est invalide.";
        }
        if ($date_sortie === '') {
            $erreurs[] = 'La date de sortie est obligatoire.';
        }
        if ($date_retour === '') {
            $erreurs[] = 'La date de retour prévu est obligatoire.';
        }
        if ($date_sortie !== '' && $date_retour !== '' && $date_retour < $date_sortie) {
            $erreurs[] = 'La date de retour prévu ne peut pas être antérieure à la date de sortie.';
        }

        $verif = $pdo->prepare('SELECT etat FROM equipements WHERE id = ?');
        $verif->execute([$equipement_choisi]);
        if ($verif->fetchColumn() !== 'Disponible') {
            $erreurs[] = "L'équipement choisi n'est pas disponible.";
        }

        if (!empty($erreurs)) {
            vue('formulaire', [
                'equipements' => $equipements,
                'emprunteur' => $emprunteur,
                'email' => $email,
                'date_sortie' => $date_sortie,
                'date_retour' => $date_retour,
                'remarques' => $remarques,
                'equipement_choisi' => $equipement_choisi,
                'erreurs' => $erreurs,
            ], 'Nouveau prêt');
            return;
        }

        try {
            $pdo->beginTransaction();
            $insert = $pdo->prepare('INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques) VALUES (?, ?, ?, ?, ?, ?)');
            $insert->execute([$equipement_choisi, $emprunteur, $email, $date_sortie, $date_retour, $remarques]);
            $update = $pdo->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = ?");
            $update->execute([$equipement_choisi]);
            $pdo->commit();
        } catch (\PDOException $e) {
            $pdo->rollBack();
            throw $e;
        }

        rediriger('/equipements/' . $equipement_choisi);
    }

    public function retour(int $id): void
    {
        $pdo = Database::connexion();
        $stmt = $pdo->prepare("SELECT id, equipement_id FROM prets WHERE id = ? AND date_retour_effective IS NULL");
        $stmt->execute([$id]);
        $pret = $stmt->fetch();

        if (!$pret) {
            erreur(404, 'Prêt introuvable ou déjà rendu.');
        }

        try {
            $pdo->beginTransaction();
            $updatePret = $pdo->prepare('UPDATE prets SET date_retour_effective = ? WHERE id = ?');
            $updatePret->execute([date('Y-m-d'), $id]);
            $updateEq = $pdo->prepare("UPDATE equipements SET etat = 'Disponible' WHERE id = ?");
            $updateEq->execute([(int) $pret['equipement_id']]);
            $pdo->commit();
        } catch (\PDOException $e) {
            $pdo->rollBack();
            throw $e;
        }

        rediriger('/equipements/' . (int) $pret['equipement_id']);
    }
}