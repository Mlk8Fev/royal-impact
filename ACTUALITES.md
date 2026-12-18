# Actualités Royal Impact

Les responsables se connectent à **Espace zones** pour publier avec une à trois photos, modifier leur fiche et retrouver les articles de leur zone. Chaque publication possède un lien accessible sans compte. La première photo sert de couverture.

## Base MySQL

Le site utilise PHP 8.2+ avec PDO MySQL, mbstring, iconv et GD avec WebP. Le fichier [database/schema.sql](database/schema.sql) fonctionne sur MySQL et MariaDB. Il installe les tables des zones, comptes, articles, photos et limites de connexion, ainsi que les 23 fiches publiques et les deux annonces initiales. Il ne contient aucun mot de passe.

Le module enregistre les photos dans la base après redimensionnement. Prévoir `upload_max_filesize = 2M` ou plus, `post_max_size = 8M` ou plus, `max_file_uploads = 3` ou plus et `memory_limit = 256M`.

## Aperçu local

La base locale `royal_impact` est celle de MariaDB dans XAMPP. Elle est visible dans [phpMyAdmin](http://localhost/phpmyadmin/index.php?route=/database/structure&db=royal_impact). L’aperçu PHP passe par le socket de XAMPP, renseigné dans la configuration privée `../royal-impact-data/mysql.php`, hors de la racine web.

Pour relancer l’aperçu :

```sh
php -d memory_limit=256M -S 127.0.0.1:3457 router.php
```

Ouvrir [Actualités](http://127.0.0.1:3457/actualites) ou [Espace zones](http://127.0.0.1:3457/espace-zones). Les comptes des zones et le superadministrateur locaux sont déjà créés. Les identifiants initiaux sont dans le PDF privé de Téléchargements.

## Déploiement sur Hostinger Single

1. Dans **hPanel → Sites web → Gérer le site → Bases de données**, créer une base `royal_impact` et son utilisateur `ri_app`. Conserver le nom complet et l’identifiant complet avec le préfixe de compte ajouté par Hostinger. Choisir le mot de passe directement dans hPanel.
2. Importer [database/schema.sql](database/schema.sql) dans cette base. hPanel permet de joindre le fichier lors de la création. Pour une base déjà créée, utiliser **phpMyAdmin → Importer**.
3. Déployer les pages PHP, le fichier .htaccess, les dossiers `includes/` et `data/` ainsi que les ressources du site dans `public_html`. Le dépôt Git, les journaux, les scripts CLI, les sauvegardes et les identifiants restent hors de `public_html`.
4. À côté de `public_html`, créer le dossier privé `royal-impact-data` et y copier le modèle [config/mysql.php.example](config/mysql.php.example) sous le nom `mysql.php`. Renseigner `host` avec `localhost`, le nom complet de la base, l’utilisateur complet et le mot de passe. Renseigner `public_url` avec l’adresse HTTPS du site. Les liens copiés et les aperçus sociaux utiliseront ce domaine.
5. Pour activer le premier compte administrateur sans accès SSH, générer un code d’installation en local avec la commande ci-dessous. Placer le résultat uniquement dans le champ `setup_token` du fichier privé. Ouvrir `espace-zones.php` sur le domaine HTTPS et saisir ce code avec le mot de passe du compte administrateur. Une fois le compte créé, effacer la valeur de `setup_token` dans la configuration privée.

```sh
php -r 'echo bin2hex(random_bytes(32)), PHP_EOL;'
```

La variable `RI_CONFIG_FILE` permet de choisir un autre emplacement absolu pour la configuration, toujours hors de la racine web. Garder l’affichage des erreurs PHP désactivé sur le site public et faire transmettre l’indicateur HTTPS à PHP.

## Reprise de l’ancienne base

La migration lit une base SQLite Royal Impact version 2 et importe les zones, comptes, articles et photos dans MySQL en préservant leurs identifiants. La destination doit contenir uniquement le schéma et les annonces initiales. Couper les publications pendant la reprise et garder une sauvegarde de la source.

```sh
php scripts/migrer-sqlite.php ../royal-impact-data/actualites.sqlite
```

Pour exécuter l’import depuis un autre poste ou vers une instance MySQL différente, utiliser `RI_CONFIG_FILE` pour désigner le fichier privé correspondant. Une fois migrée, une sauvegarde MySQL complète remplace le schéma initial lors du déploiement vers une base Hostinger neuve.

## Fiches de zone et Notre leader

Le menu public donne accès à **Zones d’impact** et **Notre leader**. Les biographies, logos et photos du dossier Présentation RI sont intégrés à dix fiches ainsi qu’à la page de Richness Bamba. Le texte éditorial est dans data/biographies.json et les images optimisées dans images/presentations/.

Le [panneau d’administration](http://127.0.0.1:3457/espace-zones) s’ouvre par lien direct ou via le bouton Administration en pied de page. En local, sa mention « Base MySQL connectée » confirme que PHP lit la base. Une publication apparaît dans le fil général avec son label de zone et dans les actualités de sa propre fiche. Le fil affiche trois publications par page, de la plus récente à la plus ancienne. Le superadministrateur dispose d’une liste des responsables où il peut créer, consulter, modifier et supprimer un compte. La suppression d’un compte conserve ses publications.

Pour ajouter les quatre nouvelles zones dans une base existante, réimporter database/schema.sql. Le schéma et les données initiales peuvent être réimportés sans écraser les fiches existantes.

## Inscriptions RADAH

Importer [database/invitations.sql](database/invitations.sql), puis [database/invitations-presence.sql](database/invitations-presence.sql) avant de déployer la branche. Pour une installation neuve, importer d’abord database/schema.sql. La seconde migration classe les inscriptions existantes comme confirmées. Le bouton de l’article RADAH et de sa carte d’actualité mène à inscription-radah.

Tous les utilisateurs connectés retrouvent les inscriptions dans **Inscriptions RADAH**. La liste et le PDF indiquent les inscrits confirmés et hésitants, ainsi que leurs totaux. Il peut ouvrir le contact par téléphone ou e-mail, indiquer qu’une personne a été contactée et exporter la liste complète en PDF. Le fichier contient des coordonnées personnelles et doit être conservé par l’équipe en charge du suivi. Les URL propres sont servies par .htaccess sur Hostinger et par router.php en local. Les anciens liens redirigent vers les mêmes pages et conservent leurs paramètres.

La migration [database/invitations-transport.sql](database/invitations-transport.sql) conserve les choix de transport RADAH. Les réservations sont clôturées depuis le 18 décembre 2026 (constante `RI_RADAH_TRANSPORT_OPEN` dans includes/invitations.php). Les inscriptions à RADAH restent possibles. Le panneau et l’export PDF affichent les trajets enregistrés et leurs tarifs connus. Les filtres par trajet s’appliquent à la liste, aux statistiques, à la pagination et à l’export PDF. La rubrique **Fiches de transport (PDF)** permet de télécharger chaque type de trajet ou un document complet avec une section par type de trajet.
