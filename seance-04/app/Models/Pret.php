<?php
namespace App\Models;

use App\Core\Database;

class Pret
{
    public static function deEquipement(int $id): array
    {
        $stmt = Database::connexion()->prepare('SELECT * FROM prets WHERE equipement_id = :id ORDER BY date_sortie DESC');
        $stmt->execute([':id' => $id]);
        return $stmt->fetchAll();
    }

    public static function valider(array $valeurs): array
    {
        $erreurs = [];

        if ($valeurs['emprunteur'] === '') {
            $erreurs[] = "Le nom de l'emprunteur est obligatoire.";
        }
        if (!filter_var($valeurs['email'], FILTER_VALIDATE_EMAIL)) {
            $erreurs[] = "L'adresse e-mail est invalide.";
        }
        if ($valeurs['date_sortie'] === '') {
            $erreurs[] = 'La date de sortie est obligatoire.';
        }
        if ($valeurs['date_retour'] === '') {
            $erreurs[] = 'La date de retour prévu est obligatoire.';
        }
        if ($valeurs['date_sortie'] !== '' && $valeurs['date_retour'] !== '' && $valeurs['date_retour'] < $valeurs['date_sortie']) {
            $erreurs[] = 'La date de retour prévu ne peut pas être antérieure à la date de sortie.';
        }
        if (!Equipement::estDisponible((int) $valeurs['equipement'])) {
            $erreurs[] = "L'équipement choisi n'est pas disponible.";
        }

        return $erreurs;
    }

    public static function enregistrer(array $valeurs): void
    {
        $pdo = Database::connexion();

        try {
            $pdo->beginTransaction();
            $insert = $pdo->prepare('INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques) VALUES (:equipement_id, :emprunteur, :email, :date_sortie, :date_retour_prevue, :remarques)');
            $insert->execute([
                ':equipement_id' => (int) $valeurs['equipement'],
                ':emprunteur' => $valeurs['emprunteur'],
                ':email' => $valeurs['email'],
                ':date_sortie' => $valeurs['date_sortie'],
                ':date_retour_prevue' => $valeurs['date_retour'],
                ':remarques' => $valeurs['remarques'],
            ]);
            $maj = $pdo->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = :id");
            $maj->execute([':id' => (int) $valeurs['equipement']]);
            $pdo->commit();
        } catch (\PDOException $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    public static function rendre(int $id): array|false
    {
        $pdo = Database::connexion();
        $stmt = $pdo->prepare('SELECT id, equipement_id FROM prets WHERE id = :id AND date_retour_effective IS NULL');
        $stmt->execute([':id' => $id]);
        $pret = $stmt->fetch();

        if (!$pret) {
            return false;
        }

        try {
            $pdo->beginTransaction();
            $majPret = $pdo->prepare('UPDATE prets SET date_retour_effective = :date WHERE id = :id');
            $majPret->execute([':date' => date('Y-m-d'), ':id' => $id]);
            $majEquipement = $pdo->prepare("UPDATE equipements SET etat = 'Disponible' WHERE id = :id");
            $majEquipement->execute([':id' => (int) $pret['equipement_id']]);
            $pdo->commit();
        } catch (\PDOException $e) {
            $pdo->rollBack();
            throw $e;
        }

        return $pret;
    }
}
