# Oniria

Environnement WordPress local pour préparer la refonte du site Oniria. Le ZIP d’hébergement fournit les thèmes, les extensions et les médias. Les pages, les menus, les réglages et les mises en page Elementor résident dans la base de données du site. Il faut un export SQL de cette base pour travailler à partir du site existant.

## Préparer le projet sur Windows

Prérequis : Python 3, Git et Docker Desktop en mode conteneurs Linux.

```powershell
git clone https://github.com/Tandelatour/Oniria.git
cd Oniria
python .\prepare-local.py "$env:USERPROFILE\Downloads\Oniria-public_html.zip"
docker compose up -d
```

Le script extrait les thèmes et extensions du ZIP, ainsi que les médias et les fichiers Elementor, dans `wp-content`. Lance-le avant le premier démarrage de Docker. Il écarte les caches, les modules Hostinger et le PHP du dossier des médias. Docker fournit le cœur de WordPress et sa propre configuration de base de données.

Sans export SQL, ouvre [l’installation locale](http://127.0.0.1:8080/wp-admin/install.php) pour repartir sur un site vierge. Pour restaurer le site existant, utilise une base locale vide et passe directement à l’étape ci-dessous.

## Restaurer le site existant

Dans hPanel, ouvre phpMyAdmin sur la base Oniria et exporte toutes les tables au format SQL. Décompresse le fichier si nécessaire et place-le dans `.local/oniria.sql`. Le SQL peut contenir des comptes et des données personnelles du site.

Exécute ces commandes dans le dossier du projet une fois WordPress démarré par Docker.

```powershell
docker compose cp .local/oniria.sql db:/tmp/oniria.sql
docker compose exec -T db sh -c 'mariadb -u"$MARIADB_USER" -p"$MARIADB_PASSWORD" "$MARIADB_DATABASE" < /tmp/oniria.sql && rm /tmp/oniria.sql'
```

Récupère l’URL d’origine à partir de la table des options, vérifie le remplacement proposé, puis applique-le.

```powershell
$ancienneUrl = (docker compose run --rm cli option get siteurl --skip-plugins --skip-themes).Trim()
$locale = 'http://127.0.0.1:8080'
docker compose run --rm cli search-replace $ancienneUrl $locale --all-tables-with-prefix --skip-columns=guid --skip-plugins --skip-themes --dry-run
docker compose run --rm cli search-replace $ancienneUrl $locale --all-tables-with-prefix --skip-columns=guid --skip-plugins --skip-themes
```

Si `home` et `siteurl` avaient des adresses différentes en production, vérifie aussi la valeur de `home`. Connecte-toi ensuite à [l’administration locale](http://127.0.0.1:8080/wp-admin/), régénère les fichiers Elementor et vérifie les pages et les menus clés. L’export SQL, les médias et les extensions importées restent sur la machine.

## Reprendre la refonte dans Claude Code ou Codex

Ouvre le dossier `Oniria` comme projet. Les thèmes et extensions développés pour Oniria vont dans `wp-content/themes/oniria-*` et `wp-content/plugins/oniria-*` afin que Git suive leur code. Pour des changements effectués dans Elementor, exporte les modèles utiles à la refonte depuis l’administration locale et révise leur contenu avant de les versionner.

## Thème Oniria Prototype

Le thème `wp-content/themes/oniria-prototype` reprend le contenu du document de référence d'Oniria. À l'activation, il crée les pages Inicio, Servicios, Nosotras, Proyectos, Blog, Contacto et Donar si elles n'existent pas, règle Inicio comme page d'accueil et Blog comme page des articles. Chaque page a son modèle `page-<slug>.php`. Les textes longs sont dans `inc/equipo.php` et `inc/diplomados.php`, les coordonnées et les liens des réseaux dans `oniria_contacto()` de `functions.php`. Les photos du Drive sont copiées dans `assets/images/galeria/` (voir `CREDITS.md`).
