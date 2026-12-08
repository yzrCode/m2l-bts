<?php
// Un match d'une équipe du club (table "matchs").
// La classe ne s'appelle pas "Match" car "match" est un mot réservé de PHP 8.
class Rencontre
{
    private int $id;
    private int $equipeId;
    private string $nomEquipe;
    private string $dateHeure; // format AAAA-MM-JJ HH:MM:SS
    private string $adversaire;
    private string $lieu;
    private bool $domicile;
    private int $nombreConvoques = 0;

    public function __construct(
        int $id,
        int $equipeId,
        string $nomEquipe,
        string $dateHeure,
        string $adversaire,
        string $lieu,
        bool $domicile
    ) {
        $this->id = $id;
        $this->equipeId = $equipeId;
        $this->nomEquipe = $nomEquipe;
        $this->dateHeure = $dateHeure;
        $this->adversaire = $adversaire;
        $this->lieu = $lieu;
        $this->domicile = $domicile;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getEquipeId(): int
    {
        return $this->equipeId;
    }

    public function getNomEquipe(): string
    {
        return $this->nomEquipe;
    }

    public function getDateHeure(): string
    {
        return $this->dateHeure;
    }

    public function getAdversaire(): string
    {
        return $this->adversaire;
    }

    public function getLieu(): string
    {
        return $this->lieu;
    }

    public function estADomicile(): bool
    {
        return $this->domicile;
    }

    public function getNombreConvoques(): int
    {
        return $this->nombreConvoques;
    }

    public function setNombreConvoques(int $nombreConvoques): void
    {
        $this->nombreConvoques = $nombreConvoques;
    }

    // L'équipe qui reçoit est citée en premier : "U15 A - FC Metz" ou "FC Metz - U15 A".
    public function getAffiche(): string
    {
        if ($this->domicile) {
            return $this->nomEquipe . ' - ' . $this->adversaire;
        }
        return $this->adversaire . ' - ' . $this->nomEquipe;
    }
}
