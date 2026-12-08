<?php
// Classe mère des dépôts. Un dépôt regroupe les requêtes SQL d'une table
// et transforme les lignes lues en objets métier (Licencie, Cotisation, Rencontre...).
abstract class Depot
{
    protected PDO $connexion;

    // La connexion est reçue en paramètre : le dépôt ne sait pas comment elle a été ouverte.
    public function __construct(PDO $connexion)
    {
        $this->connexion = $connexion;
    }
}
