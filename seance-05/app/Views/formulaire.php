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

<form action="<?= e(url('/prets/nouveau')) ?>" method="post" novalidate class="max-w-2xl mx-auto">
    <div class="form-control w-full mb-4">
        <label class="label" for="emprunteur">
            <span class="label-text">Nom de l'emprunteur</span>
        </label>
        <input type="text" id="emprunteur" name="emprunteur" value="<?= e($emprunteur) ?>" class="input input-bordered w-full">
    </div>

    <div class="form-control w-full mb-4">
        <label class="label" for="email">
            <span class="label-text">E-mail</span>
        </label>
        <input type="email" id="email" name="email" value="<?= e($email) ?>" class="input input-bordered w-full">
    </div>

    <div class="form-control w-full mb-4">
        <label class="label" for="equipement">
            <span class="label-text">Équipement</span>
        </label>
        <select id="equipement" name="equipement" class="select select-bordered w-full">
            <option value="">Choisir un équipement</option>
            <?php foreach ($equipements as $eq): ?>
                <option value="<?= (int) $eq['id'] ?>" <?= $equipement_choisi === (int) $eq['id'] ? 'selected' : '' ?>>
                    <?= e($eq['reference']) ?> - <?= e($eq['designation']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
        <div class="form-control w-full">
            <label class="label" for="date_sortie">
                <span class="label-text">Date de sortie</span>
            </label>
            <input type="date" id="date_sortie" name="date_sortie" value="<?= e($date_sortie) ?>" class="input input-bordered w-full">
        </div>
        <div class="form-control w-full">
            <label class="label" for="date_retour">
                <span class="label-text">Retour prévu</span>
            </label>
            <input type="date" id="date_retour" name="date_retour" value="<?= e($date_retour) ?>" class="input input-bordered w-full">
        </div>
    </div>

    <div class="form-control w-full mb-4">
        <label class="label" for="remarques">
            <span class="label-text">Remarques</span>
        </label>
        <textarea id="remarques" name="remarques" rows="3" class="textarea textarea-bordered w-full"><?= e($remarques) ?></textarea>
    </div>

    <button type="submit" class="btn btn-primary">Enregistrer le prêt</button>
</form>
