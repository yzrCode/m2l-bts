<?php
class DepotCategorie extends Depot
{
    // Toutes les catégories, pour remplir les listes déroulantes.
    public function lister(): array
    {
        $requete = $this->connexion->query(
            'SELECT id_categories, code_categories, libelle_categories FROM categories ORDER BY code_categories'
        );

        $categories = [];
        foreach ($requete->fetchAll() as $ligne) {
            $categories[] = $this->creerObjet($ligne);
        }
        return $categories;
    }

    // Sert à vérifier que la catégorie choisie dans un formulaire existe vraiment.
    public function trouver(int $id): ?Categorie
    {
        $requete = $this->connexion->prepare(
            'SELECT id_categories, code_categories, libelle_categories FROM categories WHERE id_categories = :id'
        );
        $requete->execute(['id' => $id]);
        $ligne = $requete->fetch();

        if ($ligne === false) {
            return null;
        }
        return $this->creerObjet($ligne);
    }

    private function creerObjet(array $ligne): Categorie
    {
        return new Categorie(
            (int) $ligne['id_categories'],
            $ligne['code_categories'],
            $ligne['libelle_categories']
        );
    }
}
