<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$equipements = $pdo->query("SELECT id, reference, designation FROM equipements WHERE etat = 'Disponible' ORDER BY reference")->fetchAll();

$emprunteur = trim((string) ($_POST['emprunteur'] ?? ''));
$email = trim((string) ($_POST['email'] ?? ''));
$date_sortie = (string) ($_POST['date_sortie'] ?? '');
$date_retour = (string) ($_POST['date_retour'] ?? '');
$remarques = (string) ($_POST['remarques'] ?? '');
$equipement_choisi = (int) ($_POST['equipement'] ?? $_GET['equipement'] ?? 0);

$erreurs = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($emprunteur === '') {
        $erreurs[] = 'Le nom de l\'emprunteur est obligatoire.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = 'L\'adresse e-mail est invalide.';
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
        $erreurs[] = 'L\'équipement choisi n\'est pas disponible.';
    }

    if (empty($erreurs)) {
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

        header('Location: liste.php');
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="fr" data-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nouveau prêt | Prêt de matériel</title>
    <link href="https://cdn.jsdelivr.net/npm/daisyui@4.12.14/dist/full.min.css" rel="stylesheet" type="text/css" />
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body>
    <div class="navbar bg-base-100 shadow-sm">
        <div class="navbar-start">
            <div class="dropdown">
                <div tabindex="0" role="button" class="btn btn-ghost lg:hidden">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h8m-8 6h16" />
                    </svg>
                </div>
                <ul tabindex="0"
                    class="menu menu-sm dropdown-content bg-base-100 rounded-box z-[1] mt-3 w-52 p-2 shadow">
                    <li><a href="liste.php">Équipements</a></li>
                    <li><a href="formulaire.php" class="active">Nouveau prêt</a></li>
                </ul>
            </div>
            <a class="btn btn-ghost text-xl" href="index.php">Prêt de matériel</a>
        </div>
        <div class="navbar-end hidden lg:flex">
            <ul class="menu menu-horizontal px-1">
                <li><a href="liste.php">Équipements</a></li>
                <li><a href="formulaire.php" class="active">Nouveau prêt</a></li>
            </ul>
        </div>
    </div>

    <main class="container mx-auto my-8 px-4">
        <h2 class="text-2xl font-bold mb-4 text-center">Nouveau prêt</h2>

        <?php if (!empty($erreurs)): ?>
            <div role="alert" class="alert alert-error max-w-2xl mx-auto mb-4">
                <ul>
                    <?php foreach ($erreurs as $erreur): ?>
                        <li><?= e($erreur) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="formulaire.php" method="post" novalidate class="max-w-2xl mx-auto">
            <div class="form-control w-full mb-4">
                <label class="label" for="emprunteur">
                    <span class="label-text">Nom de l'emprunteur</span>
                </label>
                <input type="text" id="emprunteur" name="emprunteur" value="<?= e($emprunteur) ?>"
                    class="input input-bordered w-full">
            </div>

            <div class="form-control w-full mb-4">
                <label class="label" for="email">
                    <span class="label-text">E-mail</span>
                </label>
                <input type="email" id="email" name="email" value="<?= e($email) ?>"
                    class="input input-bordered w-full">
            </div>

            <div class="form-control w-full mb-4">
                <label class="label" for="equipement">
                    <span class="label-text">Équipement</span>
                </label>
                <select id="equipement" name="equipement" class="select select-bordered w-full">
                    <option value="">Choisir un équipement</option>
                    <?php foreach ($equipements as $eq): ?>
                        <option value="<?= (int) $eq['id'] ?>" <?= $equipement_choisi === (int) $eq['id'] ? 'selected' : '' ?>>
                            <?= e($eq['reference']) ?> - <?= e($eq['designation']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div class="form-control w-full">
                    <label class="label" for="date_sortie">
                        <span class="label-text">Date de sortie</span>
                    </label>
                    <input type="date" id="date_sortie" name="date_sortie" value="<?= e($date_sortie) ?>"
                        class="input input-bordered w-full">
                </div>
                <div class="form-control w-full">
                    <label class="label" for="date_retour">
                        <span class="label-text">Retour prévu</span>
                    </label>
                    <input type="date" id="date_retour" name="date_retour" value="<?= e($date_retour) ?>"
                        class="input input-bordered w-full">
                </div>
            </div>

            <div class="form-control w-full mb-4">
                <label class="label" for="remarques">
                    <span class="label-text">Remarques</span>
                </label>
                <textarea id="remarques" name="remarques" rows="3"
                    class="textarea textarea-bordered w-full"><?= e($remarques) ?></textarea>
            </div>

            <button type="submit" class="btn btn-primary">Enregistrer le prêt</button>
        </form>
    </main>

    <footer class="footer footer-center p-4 text-base-content/70">
        <p>© 2026 ITUniversity</p>
    </footer>
</body>

</html>