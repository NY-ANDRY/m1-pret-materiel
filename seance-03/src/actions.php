<?php

function action_accueil(): void
{
    vue('accueil', [], 'Accueil');
}

function action_liste(): void
{
    $pdo = connecter();
    $equipements = $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();
    vue('liste', ['equipements' => $equipements], 'Équipements');
}

function action_detail(int $id): void
{
    $pdo = connecter();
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

function action_formulaire(): void
{
    $pdo = connecter();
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

function action_enregistrer(): void
{
    $pdo = connecter();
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
    } catch (PDOException $e) {
        $pdo->rollBack();
        throw $e;
    }

    rediriger('/equipements/' . $equipement_choisi);
}

function action_retour(int $id): void
{
    $pdo = connecter();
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
    } catch (PDOException $e) {
        $pdo->rollBack();
        throw $e;
    }

    rediriger('/equipements/' . (int) $pret['equipement_id']);
}
