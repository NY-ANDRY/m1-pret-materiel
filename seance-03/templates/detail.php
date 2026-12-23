<a href="<?= e(url('/equipements')) ?>" class="btn btn-ghost btn-sm mb-4">← Retour à la liste</a>

<div class="card bg-base-100 shadow-sm border mb-6">
    <div class="card-body">
        <h2 class="card-title text-2xl"><?= e($equipement['designation']) ?></h2>
        <p><strong>Référence :</strong> <?= e($equipement['reference']) ?></p>
        <p><strong>État :</strong> <span class="badge <?= e(classe_etat($equipement['etat'])) ?>"><?= e($equipement['etat']) ?></span></p>
    </div>
</div>

<h3 class="text-xl font-bold mb-3">Historique des prêts</h3>
<div class="overflow-x-auto">
    <table class="table table-zebra">
        <thead>
            <tr>
                <th>Emprunteur</th>
                <th>Sortie</th>
                <th>Retour prévu</th>
                <th>Retour effectif</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($prets as $pret): ?>
                <tr>
                    <td><?= e($pret['emprunteur']) ?></td>
                    <td><?= e($pret['date_sortie']) ?></td>
                    <td><?= e($pret['date_retour_prevue']) ?></td>
                    <td><?= e($pret['date_retour_effective'] ?? '-') ?></td>
                    <td>
                        <?php if ($pret['date_retour_effective'] === null): ?>
                            <form method="post" action="<?= e(url('/prets/' . (int) $pret['id'] . '/retour')) ?>">
                                <button type="submit" class="btn btn-sm btn-outline">Marquer rendu</button>
                            </form>
                        <?php else: ?>
                            -
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (count($prets) === 0): ?>
                <tr>
                    <td colspan="5">Aucun prêt pour cet équipement.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
