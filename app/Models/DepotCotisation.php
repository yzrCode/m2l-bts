<?php
class DepotCotisation extends Depot
{
    // Crée la cotisation du licencié pour la saison, ou la met à jour si elle existe déjà.
    // Cela fonctionne grâce à la clé unique (utilisateur_id, saison_id) de la table.
    public function enregistrer(int $licencieId, int $saisonId, float $montantDu, string $statut): void
    {
        $requete = $this->connexion->prepare(
            'INSERT INTO cotisations (utilisateur_id, saison_id, montant_du, statut_cotisations)
             VALUES (:utilisateur, :saison, :montant, :statut)
             ON DUPLICATE KEY UPDATE montant_du = VALUES(montant_du), statut_cotisations = VALUES(statut_cotisations)'
        );
        $requete->execute([
            'utilisateur' => $licencieId,
            'saison' => $saisonId,
            'montant' => $montantDu,
            'statut' => $statut,
        ]);
    }

    // Nombre de cotisations par statut pour une saison, par exemple ['payee' => 12, 'a_payer' => 3, 'en_retard' => 0].
    public function compterParStatut(int $saisonId): array
    {
        // On part de zéro pour chaque statut afin que tous apparaissent, même sans cotisation.
        $totaux = [];
        foreach (array_keys(Cotisation::LIBELLES_STATUTS) as $statut) {
            $totaux[$statut] = 0;
        }

        $requete = $this->connexion->prepare(
            'SELECT statut_cotisations, COUNT(*) AS nombre
             FROM cotisations
             WHERE saison_id = :saison
             GROUP BY statut_cotisations'
        );
        $requete->execute(['saison' => $saisonId]);

        foreach ($requete->fetchAll() as $ligne) {
            $totaux[$ligne['statut_cotisations']] = (int) $ligne['nombre'];
        }
        return $totaux;
    }
}
