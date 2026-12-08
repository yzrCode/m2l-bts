<?php
// Un licencié est un utilisateur (héritage) avec des informations sportives en plus.
class Licencie extends Utilisateur
{
    private ?string $telephone = null;
    private ?string $numLicence = null;
    private ?string $dateNaissance = null; // format AAAA-MM-JJ
    private ?int $categorieId = null;
    private ?string $categorie = null;     // code de la catégorie, par exemple "U15"
    private ?Cotisation $cotisation = null; // cotisation de la saison en cours, si elle existe

    public function __construct(int $id, string $prenom, string $nom, string $email, bool $actif = true)
    {
        // Le rôle est imposé : un objet Licencie a toujours le rôle "licencie".
        parent::__construct($id, $prenom, $nom, $email, self::ROLE_LICENCIE, $actif);
    }

    public function getTelephone(): ?string
    {
        return $this->telephone;
    }

    public function setTelephone(?string $telephone): void
    {
        $this->telephone = $telephone;
    }

    public function getNumLicence(): ?string
    {
        return $this->numLicence;
    }

    public function setNumLicence(?string $numLicence): void
    {
        $this->numLicence = $numLicence;
    }

    public function getDateNaissance(): ?string
    {
        return $this->dateNaissance;
    }

    public function setDateNaissance(?string $dateNaissance): void
    {
        $this->dateNaissance = $dateNaissance;
    }

    public function getCategorieId(): ?int
    {
        return $this->categorieId;
    }

    public function getCategorie(): ?string
    {
        return $this->categorie;
    }

    public function setCategorie(?int $categorieId, ?string $categorie): void
    {
        $this->categorieId = $categorieId;
        $this->categorie = $categorie;
    }

    public function getCotisation(): ?Cotisation
    {
        return $this->cotisation;
    }

    public function setCotisation(?Cotisation $cotisation): void
    {
        $this->cotisation = $cotisation;
    }

    // Redéfinition : on reprend les règles de Utilisateur (parent::valider) et on ajoute celles du licencié.
    public function valider(): array
    {
        $erreurs = parent::valider();

        if ($this->telephone !== null && !preg_match('/^[0-9 +.]{6,20}$/', $this->telephone)) {
            $erreurs[] = 'Le téléphone ne doit contenir que des chiffres, des espaces, des points ou un +.';
        }
        if ($this->numLicence !== null && strlen($this->numLicence) > 40) {
            $erreurs[] = 'Le numéro de licence est trop long (40 caractères maximum).';
        }
        if ($this->dateNaissance !== null) {
            // La date doit exister (pas de 31 février) et ne pas être dans le futur.
            $morceaux = explode('-', $this->dateNaissance);
            $dateCorrecte = count($morceaux) === 3
                && checkdate((int) $morceaux[1], (int) $morceaux[2], (int) $morceaux[0]);
            if (!$dateCorrecte || $this->dateNaissance > date('Y-m-d')) {
                $erreurs[] = 'La date de naissance n\'est pas valide.';
            }
        }
        if ($this->categorieId === null) {
            $erreurs[] = 'Choisissez une catégorie dans la liste.';
        }

        return $erreurs;
    }

    // Âge en années à la date donnée (aujourd'hui par défaut), ou null si la date de naissance est inconnue.
    public function getAge(?DateTime $aLaDate = null): ?int
    {
        if ($this->dateNaissance === null) {
            return null;
        }
        if ($aLaDate === null) {
            $aLaDate = new DateTime();
        }
        $naissance = new DateTime($this->dateNaissance);

        return $naissance->diff($aLaDate)->y;
    }
}
