# Modifications par rapport au projet d'origine

Ce document explique ce qui a changé entre le projet d'origine (`m2lBis-master`) et cette version,
et pourquoi. Le projet d'origine n'a pas été modifié : cette version est une réécriture qui reprend
ses noms de tables et ses règles métier.

## Pourquoi une réécriture

Le projet d'origine fonctionnait, mais dépassait largement ce qu'un étudiant de BTS SIO peut
expliquer et modifier seul devant un jury :

- environ 18 000 lignes, 10 rôles, une quarantaine de tables ;
- des techniques avancées (routeur à expressions régulières, migrations en fonctions anonymes,
  vérification de mot de passe à temps constant, politique CSP, tableau de bord généré en JavaScript) ;
- presque aucune programmation orientée objet : 207 méthodes statiques sur 211, aucune classe métier ;
- les tables de base absentes du dépôt, donc un projet impossible à installer ;
- aucun test.

L'objectif de cette version : que chaque fichier puisse être justifié à l'oral.

## En chiffres

| | Projet d'origine | Cette version |
|---|---|---|
| Lignes de PHP | environ 15 700 | environ 3 100 |
| JavaScript | 770 lignes | aucun |
| CSS | environ 1 700 lignes | 313 lignes |
| Rôles | 10 | 3 |
| Tables | une quarantaine | 8 |
| Méthodes statiques | 207 sur 211 | 3 sur 168 |
| Classes métier | 0 | 8 |
| Tests unitaires | 0 | 17 |
| Dépendances Composer | 3 (tableur, e-mail, .env) | aucune à l'exécution |

## 1. Périmètre

**Avant.** Dix rôles : licencié, éducateur, secrétaire, président, trésorier, arbitre et quatre
responsables (événementiel, achats, tournois, école de foot).

**Après.** Trois rôles et trois modules :

- secrétaire : gestion des licenciés et des cotisations ;
- éducateur : convocations aux matchs ;
- licencié : consultation de sa cotisation et réponse à ses convocations.

**Pourquoi.** Un jury évalue la maîtrise, pas la quantité. Trois modules compris valent mieux que
dix qu'on ne sait pas expliquer.

**Retiré.** Import CSV/XLSX, export Excel, impression, envoi d'e-mails, demandes de création de
compte, dossiers et certificats, arbitrage, finances, budget, notes de frais, rapports, tournois,
école de foot, achats, événements, notifications, calendrier `.ics`, pré-inscription publique.

## 2. Routage

**Avant.** Une classe `Routeur` transformait des motifs comme `/licencies/{id}/modifier` en
expressions régulières ; une centaine de routes étaient déclarées dans `index.php`.

**Après.** Des adresses de la forme `index.php?page=licencies&action=fiche&id=3`. `index.php`
choisit le contrôleur avec un `switch` sur `page`, puis chaque contrôleur choisit sa méthode avec
un `switch` sur `action`.

**Pourquoi.** C'est le mécanisme vu en cours, il s'explique en une minute et fonctionne sans
réécriture d'URL (pas de `.htaccess`).

## 3. Programmation orientée objet

**Avant.** Des classes utilisées comme des boîtes à fonctions statiques, qui échangeaient des
tableaux associatifs.

**Après.**

- 8 classes métier avec attributs privés, constructeur et accesseurs : `Utilisateur`, `Licencie`,
  `Categorie`, `Cotisation`, `Saison`, `Equipe`, `Rencontre`, `Convocation`.
- Héritage : `Licencie` hérite de `Utilisateur` ; tous les contrôleurs héritent de `Controleur`
  (classe abstraite) ; tous les dépôts héritent de `Depot`.
- Redéfinition : `Licencie::valider()` appelle `parent::valider()` puis ajoute ses règles.
- Association : un `Licencie` possède une `Cotisation`, une `Convocation` possède une `Rencontre`.
- Les dépôts sont instanciés (`new DepotLicencie($connexion)`) et renvoient des objets.

**Pourquoi.** Le référentiel attend de la POO : classes, encapsulation, héritage.

**Les 3 méthodes statiques restantes.** `BaseDeDonnees::obtenirConnexion()` (singleton),
`Cotisation::statutValide()` et `Convocation::reponseValide()` (contrôle d'une valeur de formulaire
avant qu'un objet existe).

## 4. Organisation MVC

- **Les classes métier sont dans `app/Models`**, avec les dépôts. Le Modèle regroupe les données,
  les règles et l'accès à la base ; un dossier séparé laissait croire que les classes métier n'en
  faisaient pas partie.
- **La validation est dans le Modèle.** `valider()` contrôle les champs obligatoires, les formats
  et les dates. Le contrôleur ne garde que les contrôles qui demandent la base (e-mail déjà utilisé,
  numéro de licence déjà attribué, catégorie inexistante).
- **Le menu n'est plus construit dans la vue.** `Controleur::construireMenu()` le prépare, le
  gabarit ne fait que l'afficher.
- **Tous les contrôleurs refusent une action inconnue** avec une erreur 404.

## 5. Chargement des classes

**Avant.** Chargement automatique (`spl_autoload_register`) et espaces de noms (`namespace`, `use`).

**Après.** Aucun des deux : `app/inclusions.php` contient un `require_once` par classe.

**Pourquoi.** Choix de l'enseignant, pour que chaque inclusion soit visible.

**Contrepartie.** Chaque nouvelle classe doit être ajoutée à la main dans ce fichier, après sa
classe mère. Le chargement automatique reste la pratique standard en PHP : il faut savoir
l'expliquer si le jury pose la question.

## 6. Base de données

**Avant.** Un lanceur de migrations écrit en PHP, et sept tables de base (`utilisateurs`,
`dossiers`, `matchs`, `saisons`, `cotisations`, `equipes`, `demandes_comptes`) créées nulle part.

**Après.** `database/schema.sql` crée les 8 tables, `database/donnees.sql` fournit un jeu d'essai
avec des comptes de test. Le projet s'installe en deux imports.

**Autres changements.**

- La table `dossiers` est fusionnée dans `utilisateurs` (catégorie et date de naissance) : le suivi
  des pièces du dossier est hors périmètre, et les requêtes n'ont plus besoin de sous-requêtes.
- Une clé unique `(utilisateur_id, saison_id)` sur `cotisations` garantit une cotisation par
  licencié et par saison.
- La base s'appelle `m2l_bts`, pour ne pas écraser la base `m2l_football` du projet d'origine.

## 7. Connexion à la base

**Avant.** Une nouvelle connexion PDO ouverte à chaque appel (98 endroits) et les identifiants
MySQL écrits en dur dans le code.

**Après.** Une seule connexion par page (patron Singleton dans `BaseDeDonnees`) et les identifiants
dans `app/Config/config.php`, exclu de Git par `.gitignore`. Un modèle `config.exemple.php` est fourni.

## 8. Sécurité

**Conservé**, parce que l'étudiant peut relier chaque protection à une attaque :

| Risque | Protection |
|---|---|
| Injection SQL | Requêtes préparées PDO |
| XSS | `echapperHtml()` sur chaque donnée affichée |
| CSRF | Jeton de session vérifié sur chaque formulaire POST |
| Vol de mots de passe | `password_hash()` et `password_verify()` |
| Fixation de session | `session_regenerate_id()` à la connexion |
| Accès à la page d'un autre rôle | `exigerRole()` côté serveur |
| Accès aux données d'un autre membre | Condition sur l'identifiant du membre dans le SQL |

**Modifié.**

- Blocage après 5 échecs de connexion : le compteur était en session, donc contournable en
  supprimant le cookie. Il est maintenant en base (colonnes `tentatives_connexion` et `bloque_jusqua`).
- Membre connecté : la session ne garde plus que l'identifiant, et le compte est relu en base à
  chaque page. Un compte désactivé perd l'accès immédiatement.

**Retiré**, parce que difficile à justifier à ce niveau : politique CSP et en-têtes HTTP de sécurité,
vérification à temps constant, encodage `JSON_HEX_*`, neutralisation des formules dans l'export CSV.

## 9. Interface

**Avant.** Tableau de bord généré par 679 lignes de JavaScript à partir de données JSON, palette de
commandes, thème sombre, environ 1 700 lignes de CSS.

**Après.** Aucun JavaScript : toutes les pages sont produites par PHP. Une seule feuille de style
de 313 lignes, sans dépendance externe.

**Pourquoi.** Le parcours d'une requête se lit de bout en bout dans le code PHP.

## 10. Envoi d'e-mails

**Avant.** Le mot de passe provisoire d'un nouveau licencié était envoyé par SMTP (PHPMailer).

**Après.** Il est affiché une seule fois à la secrétaire, qui le transmet. Le licencié doit le
changer à sa première connexion.

**Pourquoi.** Supprime une dépendance et une configuration SMTP, fragile en démonstration.

## 11. Ajouts par rapport au projet d'origine

- **Rattachement d'un licencié à une équipe**, depuis sa fiche. Sans cela, un licencié nouvellement
  créé ne pouvait jamais être convoqué. Retirer un joueur d'une équipe supprime ses convocations aux
  prochains matchs de cette équipe.
- **17 tests unitaires** sur les classes métier (`tests/`), exécutables sans base de données.
- **README** réécrit : installation, comptes de test, parcours d'une requête, tableau des
  protections de sécurité, limites connues.

## Ce qui a été vérifié

- Tous les parcours des trois rôles ont été exécutés sur une base MySQL de test : connexion,
  blocage du compte, première connexion avec mot de passe provisoire, gestion des licenciés,
  cotisations, équipes, convocations, contrôles d'accès, déconnexion.
- Les 17 tests passent avec un lanceur de remplacement. Ils n'ont pas été lancés avec PHPUnit
  lui-même : faire `composer install` puis `composer test`.
- Le rendu des pages publiques et des pages de la secrétaire a été contrôlé dans un navigateur, en
  largeur bureau. Les pages de l'éducateur et du licencié, la section « Équipes » de la fiche et
  l'affichage mobile n'ont pas été contrôlés visuellement.

## Ce qui reste à faire par l'étudiant

- Produire le MCD, le MLD et le diagramme de cas d'utilisation à partir de `database/schema.sql`.
- Mettre le projet sous Git avec des commits réguliers.
- Ajouter les écrans de gestion des saisons, des équipes et des matchs, qui ne viennent
  aujourd'hui que du jeu d'essai.
- Surtout : s'approprier ce code. Il doit pouvoir dérouler une requête du clic jusqu'au SQL et
  ajouter en direct un champ à un formulaire avec sa colonne en base.

## Points à savoir défendre à l'oral

- **Blocage du compte** : un tiers peut bloquer le compte de quelqu'un en se trompant cinq fois
  exprès. C'est le compromis habituel de ce mécanisme.
- **Libellés dans le Modèle** : `getLibelleStatut()` ou `getAffiche()` relèvent de la présentation.
- **Dépôts qui touchent une autre table** : `DepotLicencie::creer()` insère aussi la cotisation,
  pour que les deux insertions soient dans la même transaction.
- **Export CSV** : il est écrit directement par le contrôleur, sans vue.
- **Langue** : les dossiers sont en anglais (`Controllers`, `Models`, `Views`), les classes en français.
