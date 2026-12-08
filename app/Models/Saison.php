<?php
class Saison
{
    private int $id;
    private string $libelle;
    private string $dateDebut; // format AAAA-MM-JJ
    private string $dateFin;

    public function __construct(int $id, string $libelle, string $dateDebut, string $dateFin)
    {
        $this->id = $id;
        $this->libelle = $libelle;
        $this->dateDebut = $dateDebut;
        $this->dateFin = $dateFin;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getLibelle(): string
    {
        return $this->libelle;
    }

    public function getDateDebut(): string
    {
        return $this->dateDebut;
    }

    public function getDateFin(): string
    {
        return $this->dateFin;
    }

    // Les dates au format AAAA-MM-JJ se comparent correctement comme des chaînes.
    public function contientDate(string $date): bool
    {
        return $date >= $this->dateDebut && $date <= $this->dateFin;
    }
}
