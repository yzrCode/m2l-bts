<?php
// Une catégorie d'âge du club, par exemple U15.
class Categorie
{
    private int $id;
    private string $code;
    private string $libelle;

    public function __construct(int $id, string $code, string $libelle)
    {
        $this->id = $id;
        $this->code = $code;
        $this->libelle = $libelle;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getCode(): string
    {
        return $this->code;
    }

    public function getLibelle(): string
    {
        return $this->libelle;
    }
}
