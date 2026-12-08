<?php
// La cotisation d'un licencié pour une saison.
class Cotisation
{
    public const STATUT_A_PAYER = 'a_payer';
    public const STATUT_PAYEE = 'payee';
    public const STATUT_EN_RETARD = 'en_retard';

    public const LIBELLES_STATUTS = [
        self::STATUT_A_PAYER => 'À payer',
        self::STATUT_PAYEE => 'Payée',
        self::STATUT_EN_RETARD => 'En retard',
    ];

    public const MONTANT_PAR_DEFAUT = 120.0;

    private int $id;
    private int $licencieId;
    private int $saisonId;
    private float $montantDu;
    private string $statut;

    public function __construct(int $id, int $licencieId, int $saisonId, float $montantDu, string $statut)
    {
        $this->id = $id;
        $this->licencieId = $licencieId;
        $this->saisonId = $saisonId;
        $this->montantDu = $montantDu;
        $this->statut = $statut;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getLicencieId(): int
    {
        return $this->licencieId;
    }

    public function getSaisonId(): int
    {
        return $this->saisonId;
    }

    public function getMontantDu(): float
    {
        return $this->montantDu;
    }

    public function getStatut(): string
    {
        return $this->statut;
    }

    public function getLibelleStatut(): string
    {
        return self::LIBELLES_STATUTS[$this->statut] ?? 'Inconnu';
    }

    public function estPayee(): bool
    {
        return $this->statut === self::STATUT_PAYEE;
    }

    // Sert à refuser un statut qui ne viendrait pas de la liste déroulante du formulaire.
    public static function statutValide(string $statut): bool
    {
        return array_key_exists($statut, self::LIBELLES_STATUTS);
    }
}
