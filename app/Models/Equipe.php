<?php
class Equipe
{
    private int $id;
    private string $nom;
    private string $categorie; // code de la catégorie, par exemple "U15"
    private int $nombreJoueurs;

    public function __construct(int $id, string $nom, string $categorie, int $nombreJoueurs = 0)
    {
        $this->id = $id;
        $this->nom = $nom;
        $this->categorie = $categorie;
        $this->nombreJoueurs = $nombreJoueurs;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getNom(): string
    {
        return $this->nom;
    }

    public function getCategorie(): string
    {
        return $this->categorie;
    }

    public function getNombreJoueurs(): int
    {
        return $this->nombreJoueurs;
    }
}
