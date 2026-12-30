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
                    <td><span class="badge <?= e(classe_etat($eq['etat'])) ?>"><?= e($eq['etat']) ?></span></td>
                    <td><a href="<?= e(url('/equipements/' . (int) $eq['id'])) ?>" class="btn btn-sm btn-outline btn-primary">Voir</a></td>
                </tr>
            <?php endforeach; ?>
            <?php if (count($equipements) === 0): ?>
                <tr>
                    <td colspan="4">Aucun équipement</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
