<div class="max-w-xl mx-auto">
    <div class="alert alert-error mb-4">
        <div>
            <h2 class="font-bold">Erreur <?= e((string) $code) ?></h2>
            <p><?= e($message) ?></p>
        </div>
    </div>
    <a href="<?= e(url('/')) ?>" class="btn btn-outline">Retour à l'accueil</a>
</div>
