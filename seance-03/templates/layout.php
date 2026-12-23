<?php
$chemin = chemin_courant();
$titre_page = $titre !== '' ? $titre . ' | ' . NOM_APPLICATION : NOM_APPLICATION;
?>
<!DOCTYPE html>
<html lang="fr" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titre_page) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/daisyui@4.12.14/dist/full.min.css" rel="stylesheet" type="text/css" />
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body>
    <div class="navbar bg-base-100 shadow-sm">
        <div class="navbar-start">
            <div class="dropdown">
                <div tabindex="0" role="button" class="btn btn-ghost lg:hidden">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h8m-8 6h16" />
                    </svg>
                </div>
                <ul tabindex="0" class="menu menu-sm dropdown-content bg-base-100 rounded-box z-[1] mt-3 w-52 p-2 shadow">
                    <li><a href="<?= e(url('/equipements')) ?>" class="<?= str_starts_with($chemin, '/equipements') ? 'active' : '' ?>">Équipements</a></li>
                    <li><a href="<?= e(url('/prets/nouveau')) ?>" class="<?= $chemin === '/prets/nouveau' ? 'active' : '' ?>">Nouveau prêt</a></li>
                </ul>
            </div>
            <a class="btn btn-ghost text-xl" href="<?= e(url('/')) ?>"><?= e(NOM_APPLICATION) ?></a>
        </div>
        <div class="navbar-end hidden lg:flex">
            <ul class="menu menu-horizontal px-1">
                <li><a href="<?= e(url('/equipements')) ?>" class="<?= str_starts_with($chemin, '/equipements') ? 'active' : '' ?>">Équipements</a></li>
                <li><a href="<?= e(url('/prets/nouveau')) ?>" class="<?= $chemin === '/prets/nouveau' ? 'active' : '' ?>">Nouveau prêt</a></li>
            </ul>
        </div>
    </div>

    <main class="container mx-auto my-8 px-4">
        <?= $contenu ?>
    </main>

    <footer class="footer footer-center p-4 text-base-content/70">
        <p>© 2026 ITUniversity</p>
    </footer>
</body>
</html>
