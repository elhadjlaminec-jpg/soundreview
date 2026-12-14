# SoundReview : arborescence du projet

PHP « classique » sans framework, pensé pour XAMPP/WAMP. Chaque fichier a un seul responsable, ce qui limite les conflits Git.

```
soundreview/
├── README.md                    installation, comptes de test, équipe          (Membre 1)
├── .gitignore                   ignore config/database.php
├── index.php                    accueil : listing des critiques + filtres       (Membre 5 / Membre 6)
├── critique.php                 lecture d'une critique (?id=) + bouton like     (Membre 5)
├── inscription.php              inscription, password_hash()                    (Membre 2)
├── connexion.php                connexion, password_verify(), session           (Membre 2)
├── deconnexion.php              session_destroy()                               (Membre 2)
│
├── config/
│   ├── database.example.php     modèle de connexion PDO (versionné)             (Membre 2)
│   └── database.php             copie locale avec vos identifiants (NON versionnée)
│
├── includes/                    morceaux réutilisés par toutes les pages
│   ├── header.php               <head>, Bootstrap, navbar selon le rôle         (Membre 5)
│   ├── footer.php               pied de page + scripts                          (Membre 5)
│   ├── auth.php                 session_start, exigerRole()                     (Membre 2)
│   ├── functions.php            e() pour htmlspecialchars, helpers              (Membre 1)
│   ├── formulaire-critique.php  formulaire commun à creer.php et modifier.php   (Membre 3)
│   └── valider-critique.php     vérifications du formulaire de critique         (Membre 3)
│
├── dashboard/                   espace CRITIQUE (rôle >= 2)
│   ├── index.php                tableau de bord : mes critiques, mes likes      (Membre 3)
│   ├── creer.php                rédiger + choisir les catégories                (Membre 3)
│   ├── modifier.php             modifier SA critique                            (Membre 3)
│   └── supprimer.php            supprimer SA critique                           (Membre 3)
│
├── admin/                       espace ADMINISTRATEUR (rôle 3)
│   ├── index.php                accueil admin + statistiques                    (Membre 4)
│   ├── critiques.php            gérer / modérer toutes les critiques            (Membre 4)
│   ├── utilisateurs.php         gérer les utilisateurs et leurs rôles           (Membre 4)
│   └── epingler.php             bonus : épingler une critique                   (Membre 4)
│
├── api/                         réponses JSON appelées en AJAX
│   ├── like.php                 ajouter / retirer un like                       (Membre 6)
│
├── assets/
│   ├── css/style.css            styles en plus de Bootstrap                     (Membre 5)
│   ├── js/filtre.js             filtrage dynamique catégorie / note             (Membre 6)
│   ├── js/like.js               fetch() vers api/like.php                       (Membre 6)
│   └── img/                     logo, pochettes
│
├── sql/
│   └── soundreview.sql          création de la base + données de test           (Membre 1)
│
└── docs/
    ├── MCD_soundreview.png     MCD (Merise)                                     (Membre 1)
    └── MLD_soundreview.png     MLD
```

## Règles d'équipe conseillées
- **Rôles transverses** : chef de projet = Membre 4, responsable Git = Membre 2, README + slides = Membre 1 (détail dans le tableur).
- **Branches** : `main` protégée, une branche par fonctionnalité (`feature/connexion`, `feature/crud-critique`, `feature/like-ajax`...), fusion par pull request relue par le responsable Git.
- **Sécurité minimale attendue** : requêtes préparées PDO partout, `password_hash` / `password_verify`, `htmlspecialchars` (fonction `e()`) sur tout affichage, vérification du rôle en haut de chaque page protégée, et vérification que l'auteur est bien l'utilisateur connecté avant modifier/supprimer.
- **Rôles** (colonne `user.role`) : 1 = utilisateur, 2 = critique, 3 = administrateur. Un rôle supérieur a tous les droits des rôles inférieurs, d'où `exigerRole(ROLE_CRITIQUE)` = « au moins critique ».
- **Deux écarts assumés avec le sujet**, à mentionner à la soutenance : la table `Like` s'appelle `likes` (LIKE est un mot réservé SQL), et `critique.epingle` est ajouté pour le bonus « épingler ».
