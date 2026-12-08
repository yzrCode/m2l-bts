<?php
// Un compte de l'espace membre, quel que soit son rôle.
class Utilisateur
{
    public const ROLE_SECRETAIRE = 'secretaire';
    public const ROLE_EDUCATEUR = 'educateur';
    public const ROLE_LICENCIE = 'licencie';

    public const LIBELLES_ROLES = [
        self::ROLE_SECRETAIRE => 'Secrétaire',
        self::ROLE_EDUCATEUR => 'Éducateur',
        self::ROLE_LICENCIE => 'Licencié',
    ];

    // "protected" : accessibles dans cette classe et dans la classe fille Licencie.
    protected int $id;
    protected string $prenom;
    protected string $nom;
    protected string $email;
    protected string $role;
    protected bool $actif;
    protected bool $doitChangerMotDePasse;

    public function __construct(
        int $id,
        string $prenom,
        string $nom,
        string $email,
        string $role,
        bool $actif = true,
        bool $doitChangerMotDePasse = false
    ) {
        $this->id = $id;
        $this->prenom = $prenom;
        $this->nom = $nom;
        $this->email = $email;
        $this->role = $role;
        $this->actif = $actif;
        $this->doitChangerMotDePasse = $doitChangerMotDePasse;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getPrenom(): string
    {
        return $this->prenom;
    }

    public function getNom(): string
    {
        return $this->nom;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getRole(): string
    {
        return $this->role;
    }

    public function estActif(): bool
    {
        return $this->actif;
    }

    public function doitChangerMotDePasse(): bool
    {
        return $this->doitChangerMotDePasse;
    }

    public function getNomComplet(): string
    {
        return $this->prenom . ' ' . $this->nom;
    }

    public function getLibelleRole(): string
    {
        return self::LIBELLES_ROLES[$this->role] ?? 'Rôle inconnu';
    }

    public function aLeRole(string $role): bool
    {
        return $this->role === $role;
    }

    // Règles que l'objet peut vérifier seul, sans base de données.
    // Retourne la liste des messages d'erreur (vide si tout est correct).
    public function valider(): array
    {
        $erreurs = [];

        if ($this->prenom === '' || mb_strlen($this->prenom) > 60) {
            $erreurs[] = 'Le prénom est obligatoire (60 caractères maximum).';
        }
        if ($this->nom === '' || mb_strlen($this->nom) > 60) {
            $erreurs[] = 'Le nom est obligatoire (60 caractères maximum).';
        }
        if (filter_var($this->email, FILTER_VALIDATE_EMAIL) === false || strlen($this->email) > 150) {
            $erreurs[] = 'L\'adresse e-mail n\'est pas valide.';
        }

        return $erreurs;
    }
}
