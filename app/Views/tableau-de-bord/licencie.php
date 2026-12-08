<h1>Bonjour <?= echapperHtml($utilisateurConnecte->getPrenom()) ?></h1>

<div class="indicateurs">
    <div class="indicateur">
        <span class="indicateur__valeur"><?= (int) $nombreConvocations ?></span>
        <span>convocations à venir</span>
    </div>
    <div class="indicateur">
        <span class="indicateur__valeur"><?= (int) $nombreEnAttente ?></span>
        <span>réponses attendues</span>
    </div>
</div>

<section class="carte">
    <h2>Ma cotisation</h2>
    <?php if ($licencie === null || $licencie->getCotisation() === null): ?>
        <p>Aucune cotisation n'est enregistrée pour la saison en cours.</p>
    <?php else: ?>
        <?php $cotisation = $licencie->getCotisation(); ?>
        <p>
            Montant : <?= echapperHtml(formaterMontant($cotisation->getMontantDu())) ?>.
            Statut :
            <span class="etiquette etiquette--<?= echapperHtml($cotisation->getStatut()) ?>">
                <?= echapperHtml($cotisation->getLibelleStatut()) ?>
            </span>
        </p>
    <?php endif; ?>
</section>

<p><a class="bouton" href="<?= echapperHtml(url('convocations')) ?>">Voir mes convocations</a></p>
