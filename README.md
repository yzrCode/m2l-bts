# AS Nancy Lorraine : espace membre (version BTS SIO)

Application web PHP/MySQL de gestion d'un club de football : licenciés, cotisations et convocations
aux matchs. Trois rôles : secrétaire, éducateur, licencié.

## Installation

Prérequis : PHP 8.1 ou plus et MySQL (WampServer convient).

1. Importer `database/schema.sql` puis `database/donnees.sql` dans phpMyAdmin.
   La base créée s'appelle `m2l_bts`.
2. Copier `app/Config/config.exemple.php` en `app/Config/config.php` et adapter les identifiants MySQL.
3. Pour lancer le serveur manuellement (hors débogage VS Code), depuis la racine du projet :

   ```
   php -S localhost:8000 -t public
   ```

4. Ouvrir http://localhost:8000. Pour le débogage, ne pas lancer cette commande : utiliser plutôt
   **Lancer le site avec Xdebug** dans VS Code.

Avec WampServer, on peut aussi placer le projet dans `www` et ouvrir `http://localhost/m2l-bts/public/`.

## Déboguer avec Xdebug dans VS Code

1. Installer l'extension VS Code **PHP Debug** (`xdebug.php-debug`).
2. La configuration VS Code démarre le serveur PHP intégré avec PHP 8.4.15 de WampServer
   (`C:\wamp64\bin\php\php8.4.15\php.exe`). Si PHP est installé ailleurs, adapter `runtimeExecutable`
   dans `.vscode/launch.json`. Avec WampServer, le PHP d'Apache et celui de la ligne de commande
   peuvent utiliser des `php.ini` différents : vérifier celui de PHP CLI avec `php --ini` ou lancer
   directement `C:\wamp64\bin\php\php8.4.15\php.exe --ini`.
3. Dans le `php.ini` utilisé par ce PHP CLI, charger la version de Xdebug compatible
   (le [sélecteur officiel Xdebug](https://xdebug.org/wizard) aide à identifier la bonne version),
   puis ajouter :

   ```ini
   zend_extension="chemin\vers\php_xdebug.dll"
   xdebug.mode=debug
   xdebug.start_with_request=yes
   xdebug.client_host=127.0.0.1
   xdebug.client_port=9003
   ```

   Si Xdebug est déjà chargé dans ce fichier, ne pas ajouter une deuxième ligne `zend_extension`.
4. Ouvrir le dossier du projet dans VS Code, placer un point d'arrêt, puis lancer **Lancer le site
   avec Xdebug** dans la vue Exécuter et déboguer (`Ctrl+Shift+D`) ou appuyer sur `F5`. Cela démarre
   le serveur sur `http://127.0.0.1:8000` et ouvre le navigateur. Arrêter la session de débogage pour
   arrêter le serveur.

Le port d'écoute configuré par défaut est `9003`. Une fois le débogage terminé, mettre
`xdebug.start_with_request=trigger` pour ne démarrer Xdebug que sur demande.

## Comptes de test

Tous les comptes du jeu d'essai ont le mot de passe `MotDePasse2026!`.

| Rôle | E-mail |
|---|---|
| Secrétaire | secretaire@asnl.test |
| Éducateur (équipe U15 A) | educateur@asnl.test |
| Licencié | lucas.martin@asnl.test |

## Fonctionnalités

| Rôle | Ce qu'il peut faire |
|---|---|
| Visiteur | Voir les prochains matchs du club |
| Secrétaire | Lister, rechercher, ajouter, modifier, désactiver les licenciés ; les rattacher à une équipe ; exporter la liste en CSV ; saisir les cotisations de la saison |
| Éducateur | Voir ses équipes et ses matchs ; convoquer ou retirer des joueurs pour un match |
| Licencié | Voir sa cotisation ; répondre « présent » ou « absent » à ses convocations |

## Organisation du code (MVC)

```
public/index.php      contrôleur frontal : lit ?page= et ?action= et appelle le bon contrôleur
public/assets/        feuille de style
app/inclusions.php    liste des require_once de toutes les classes (pas de chargement automatique)
app/Config/           identifiants de la base de données
app/Core/             BaseDeDonnees (connexion PDO unique), Controleur (classe mère), fonctions.php
app/Models/           le Modèle, en deux familles de classes :
                      - classes métier : Utilisateur, Licencie, Categorie, Cotisation, Saison, Equipe, Rencontre, Convocation
                      - dépôts (Depot...) : les requêtes SQL, qui renvoient des objets métier
app/Controllers/      un contrôleur par module
app/Views/            pages HTML, insérées dans un gabarit (public ou membre)
database/             schema.sql (tables) et donnees.sql (jeu d'essai)
tests/                tests unitaires PHPUnit des classes métier
```

### Parcours d'une requête

Exemple : `index.php?page=licencies&action=fiche&id=3`

1. `public/index.php` démarre la session et crée un `ControleurLicencie`.
2. `ControleurLicencie::executer('fiche')` vérifie que le membre connecté est secrétaire.
3. Le contrôleur demande le licencié n° 3 à `DepotLicencie`, qui exécute la requête SQL préparée
   et renvoie un objet `Licencie`.
4. Le contrôleur transmet l'objet à la vue `app/Views/licencies/fiche.php`, affichée dans le gabarit `membre`.

### Programmation orientée objet

- Héritage : `Licencie` hérite de `Utilisateur` ; tous les contrôleurs héritent de `Controleur` ;
  tous les dépôts héritent de `Depot`.
- Redéfinition : `Licencie::valider()` appelle `parent::valider()` puis ajoute ses propres règles.
- Classe abstraite : `Controleur` impose la méthode `executer()` à ses classes filles.
- Association : un `Licencie` possède une `Cotisation`, une `Convocation` possède une `Rencontre`.
- Singleton : `BaseDeDonnees` n'ouvre qu'une seule connexion PDO.

### Qui fait quoi

- Le Modèle porte les règles : `valider()` dans les classes métier contrôle les données d'un objet
  (champs obligatoires, formats, dates). Les dépôts sont les seuls à contenir du SQL.
- Le contrôleur vérifie les droits, lit le formulaire, appelle le Modèle et choisit la vue.
  Il ne garde que les contrôles qui demandent la base (e-mail déjà utilisé, catégorie existante).
- La vue affiche ce qu'elle reçoit : elle ne fait aucune requête et ne décide pas des droits.
  Le menu lui est fourni par `Controleur::construireMenu()`.

## Sécurité

| Risque | Protection | Où |
|---|---|---|
| Injection SQL | Requêtes préparées PDO | `app/Models/` |
| XSS | `echapperHtml()` sur chaque donnée affichée | `app/Views/` |
| CSRF | Jeton de session vérifié sur chaque formulaire POST | `Controleur::verifierFormulaire()` |
| Vol de mot de passe | `password_hash()` / `password_verify()` | `ControleurConnexion` |
| Essais répétés de mots de passe | Compte bloqué 5 minutes après 5 échecs | `DepotUtilisateur` |
| Accès à une page d'un autre rôle | Contrôle du rôle côté serveur | `Controleur::exigerRole()` |
| Accès aux données d'un autre membre | Condition sur l'identifiant du membre connecté dans le SQL | `DepotRencontre`, `DepotConvocation` |
| Fixation de session | `session_regenerate_id()` à la connexion | `ControleurConnexion` |
| Compte désactivé encore connecté | La session ne garde que l'identifiant ; le compte est relu en base à chaque page | `Controleur::utilisateurConnecte()` |

## Tests

```
composer install
composer test
```

Les tests portent sur les classes métier de `app/Models` et ne nécessitent pas de base de données.

## Ajouter une classe

Créer le fichier dans le bon dossier, puis ajouter sa ligne `require_once` dans `app/inclusions.php`
(après sa classe mère s'il y en a une).

## Limites connues

- Les accès d'un nouveau licencié ne sont pas envoyés par e-mail : le mot de passe provisoire est
  affiché une fois à la secrétaire, qui le transmet.
- Les saisons, équipes et matchs sont créés par le jeu d'essai : il n'y a pas d'écran pour les gérer.
- L'export CSV ne neutralise pas les cellules commençant par `=` (injection de formules dans un tableur).
