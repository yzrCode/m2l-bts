<h1>Bonjour <?= echapperHtml($utilisateurConnecte->getPrenom()) ?></h1>

<?php if ($saison === null): ?>
    <p class="message message--erreur">Aucune saison n'est en cours : les cotisations ne peuvent pas être suivies.</p>
<?php else: ?>
    <p>Saison : <?= echapperHtml($saison->getLibelle()) ?>
    (du <?= echapperHtml(formaterDate($saison->getDateDebut())) ?>
    au <?= echapperHtml(formaterDate($saison->getDateFin())) ?>)</p>
<?php endif; ?>

<div class="indicateurs">
    <div class="indicateur">
        <span class="indicateur__valeur"><?= (int) $nombreLicencies ?></span>
        <span>licenciés actifs</span>
    </div>
    <?php foreach ($cotisationsParStatut as $statut => $nombre): ?>
        <div class="indicateur">
            <span class="indicateur__valeur"><?= (int) $nombre ?></span>
            <span>cotisations : <?= echapperHtml(Cotisation::LIBELLES_STATUTS[$statut]) ?></span>
        </div>
    <?php endforeach; ?>
</div>

<p>
    <a class="bouton" href="<?= echapperHtml(url('licencies', 'nouveau')) ?>">Ajouter un licencié</a>
    <a class="bouton bouton--secondaire" href="<?= echapperHtml(url('cotisations')) ?>">Suivre les cotisations</a>
</p>
