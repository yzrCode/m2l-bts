<?php
// La convocation d'un joueur à une rencontre, avec sa réponse.
class Convocation
{
    public const STATUT_EN_ATTENTE = 'en_attente';
    public const STATUT_PRESENT = 'present';
    public const STATUT_ABSENT = 'absent';

    public const LIBELLES_STATUTS = [
        self::STATUT_EN_ATTENTE => 'En attente',
        self::STATUT_PRESENT => 'Présent',
        self::STATUT_ABSENT => 'Absent',
    ];

    private int $id;
    private int $rencontreId;
    private int $joueurId;
    private string $statut;
    private ?Rencontre $rencontre = null; // renseignée quand on affiche les convocations d'un joueur

    public function __construct(int $id, int $rencontreId, int $joueurId, string $statut)
    {
        $this->id = $id;
        $this->rencontreId = $rencontreId;
        $this->joueurId = $joueurId;
        $this->statut = $statut;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getRencontreId(): int
    {
        return $this->rencontreId;
    }

    public function getJoueurId(): int
    {
        return $this->joueurId;
    }

    public function getStatut(): string
    {
        return $this->statut;
    }

    public function getLibelleStatut(): string
    {
        return self::LIBELLES_STATUTS[$this->statut] ?? 'Inconnu';
    }

    public function estEnAttente(): bool
    {
        return $this->statut === self::STATUT_EN_ATTENTE;
    }

    public function getRencontre(): ?Rencontre
    {
        return $this->rencontre;
    }

    public function setRencontre(Rencontre $rencontre): void
    {
        $this->rencontre = $rencontre;
    }

    // Un joueur ne peut répondre que "présent" ou "absent".
    public static function reponseValide(string $statut): bool
    {
        return $statut === self::STATUT_PRESENT || $statut === self::STATUT_ABSENT;
    }
}
