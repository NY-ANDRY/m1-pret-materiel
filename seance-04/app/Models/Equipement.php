<?php
namespace App\Models;

use App\Core\Database;

class Equipement
{
    public static function trouver(int $id): array|false
    {
        $stmt = Database::connexion()->prepare('SELECT * FROM equipements WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetchAll()[0] ?? false;
    }

    public static function tous(string $recherche = ''): array|false
    {
        $req = 'SELECT * FROM equipements ORDER BY reference';
        $params = [];

        if (!empty($recherche)) {
            $req .= ' WHERE designation LIKE :recherche';
            $params['recherche'] = "%{$recherche}%";
        }

        $stmt = Database::connexion()->prepare($req);
        $stmt->execute($params);

        return $stmt->fetchAll() ?? false;
    }

    public static function disponibles(): array|false
    {
        $req = 'SELECT * FROM equipements WHERE etat = :etat ORDER BY reference';

        $stmt = Database::connexion()->prepare($req);
        $stmt->execute([':etat' => 'Disponible']);

        return $stmt->fetchAll() ?? false;
    }

    public static function estDisponible(int $id): bool
    {
        $req = 'SELECT COUNT(id) AS count FROM equipements WHERE id = :id AND etat = :etat';

        $stmt = Database::connexion()->prepare($req);
        $stmt->execute([
            ':id' => $id,
            ':etat' => 'Disponible'
        ]);

        return $stmt->fetchColumn(0) > 0;
    }

    public static function decompte(int $id): array|false
    {
        $req = 'SELECT etat, COUNT(id) AS count FROM equipements GROUP BY etat';

        $stmt = Database::connexion()->prepare($req);
        $stmt->execute();

        return $stmt->fetchAll();
    }
}
