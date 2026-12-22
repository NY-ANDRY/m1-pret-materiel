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
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h8m-8 6h16" />
                    </svg>
                </div>
                <ul tabindex="0" class="menu menu-sm dropdown-content bg-base-100 rounded-box z-[1] mt-3 w-52 p-2 shadow">
                    <li><a href="liste.html">Équipements</a></li>
                    <li><a href="formulaire.html" class="active">Nouveau prêt</a></li>
                </ul>
            </div>
            <a class="btn btn-ghost text-xl" href="index.html">Prêt de matériel</a>
        </div>
        <div class="navbar-end hidden lg:flex">
            <ul class="menu menu-horizontal px-1">
                <li><a href="liste.html">Équipements</a></li>
                <li><a href="formulaire.html" class="active">Nouveau prêt</a></li>
            </ul>
        </div>
    </div>

    <main class="container mx-auto my-8 px-4">
        <h2 class="text-2xl font-bold mb-4 text-center">Nouveau prêt</h2>
        <form action="#" method="post" class="max-w-2xl mx-auto">
            <div class="form-control w-full mb-4">
                <label class="label" for="emprunteur">
                    <span class="label-text">Nom de l'emprunteur</span>
                </label>
                <input type="text" id="emprunteur" name="emprunteur" class="input input-bordered w-full" required>
            </div>

            <div class="form-control w-full mb-4">
                <label class="label" for="email">
                    <span class="label-text">E-mail</span>
                </label>
                <input type="email" id="email" name="email" class="input input-bordered w-full" required>
            </div>

            <div class="form-control w-full mb-4">
                <label class="label" for="equipement">
                    <span class="label-text">Équipement</span>
                </label>
                <select id="equipement" name="equipement" class="select select-bordered w-full">
                    <option value="VP-001">Vidéoprojecteur</option>
                    <option value="VP-002">Projecteur</option>
                    <option value="VP-003">Ecran</option>
                    <option value="VP-004">Radio</option>
                </select>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div class="form-control w-full">
                    <label class="label" for="date_sortie">
                        <span class="label-text">Date de sortie</span>
                    </label>
                    <input type="date" id="date_sortie" name="date_sortie" class="input input-bordered w-full" required>
                </div>
                <div class="form-control w-full">
                    <label class="label" for="date_retour">
                        <span class="label-text">Retour prévu</span>
                    </label>
                    <input type="date" id="date_retour" name="date_retour" class="input input-bordered w-full" required>
                </div>
            </div>

            <div class="form-control w-full mb-4">
                <label class="label" for="remarques">
                    <span class="label-text">Remarques</span>
                </label>
                <textarea id="remarques" name="remarques" rows="3" class="textarea textarea-bordered w-full"></textarea>
            </div>

            <button type="submit" class="btn btn-primary">Enregistrer le prêt</button>
        </form>
    </main>

    <footer class="footer footer-center p-4 text-base-content/70">
        <p>© 2026 ITUniversity</p>
    </footer>
</body>

</html>
