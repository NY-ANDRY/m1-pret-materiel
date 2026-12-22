<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$equipements = $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr" data-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Équipements | Prêt de matériel</title>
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
                    <li><a href="liste.html" class="active">Équipements</a></li>
                    <li><a href="formulaire.html">Nouveau prêt</a></li>
                </ul>
            </div>
            <a class="btn btn-ghost text-xl" href="index.html">Prêt de matériel</a>
        </div>
        <div class="navbar-end hidden lg:flex">
            <ul class="menu menu-horizontal px-1">
                <li><a href="liste.html" class="active">Équipements</a></li>
                <li><a href="formulaire.html">Nouveau prêt</a></li>
            </ul>
        </div>
    </div>

    <main class="container mx-auto my-8 px-4">
        <h2 class="text-2xl font-bold mb-4">Équipements</h2>
        <div class="overflow-x-auto">
            <table class="table table-zebra">
                <thead>
                    <tr>
                        <th>Référence</th>
                        <th>Désignation</th>
                        <th>État</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($equipements as $eq): ?>

                        <tr class="hover">
                            <td><?= e($eq['reference']) ?></td>
                            <td><?= e($eq['designation']) ?></td>
                            <td><span class="badge 
                            <?php
                            if ($eq['etat'] == 'Disponible') {
                                echo 'badge-success';
                            } else if ($eq['etat'] == 'Prêté') {
                                echo 'badge-warning';
                            } else {
                                echo 'badge-error';
                            }
                            ?>
                            "><?= e($eq['etat']) ?></span></td>
                            <td><a href="detail.php?id=<?= (int) $eq['id'] ?>"
                                    class="btn btn-sm btn-outline btn-primary">Voir</a></td>
                        </tr>

                    <?php endforeach; ?>
                    <?php
                    if (count($equipements) <= 0) {
                        echo 'Aucun équipement';
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </main>

    <footer class="footer footer-center p-4 text-base-content/70">
        <p>© 2026 ITUniversity</p>
    </footer>
</body>

</html>