# Oniria

Environnement WordPress local pour prÃ©parer la refonte du site Oniria. Le ZIP dâ€™hÃ©bergement fournit les thÃ¨mes, les extensions et les mÃ©dias. Les pages, les menus, les rÃ©glages et les mises en page Elementor rÃ©sident dans la base de donnÃ©es du site. Il faut un export SQL de cette base pour travailler Ã  partir du site existant.

## PrÃ©parer le projet sur Windows

PrÃ©requis : Python 3, Git et Docker Desktop en mode conteneurs Linux.

```powershell
git clone https://github.com/Tandelatour/Oniria.git
cd Oniria
python .\prepare-local.py "$env:USERPROFILE\Downloads\Oniria-public_html.zip"
docker compose up -d
```

Le script extrait les thÃ¨mes et extensions du ZIP, ainsi que les mÃ©dias et les fichiers Elementor, dans `wp-content`. Il Ã©carte les caches, les modules Hostinger et le PHP du dossier des mÃ©dias. Docker fournit le cÅ“ur de WordPress et sa propre configuration de base de donnÃ©es.

Sans export SQL, ouvre [lâ€™installation locale](http://127.0.0.1:8080/wp-admin/install.php) pour repartir sur un site vierge. Pour restaurer le site existant, utilise une base locale vide et passe directement Ã  lâ€™Ã©tape ci-dessous.

## Restaurer le site existant

Dans hPanel, ouvre phpMyAdmin sur la base Oniria et exporte toutes les tables au format SQL. DÃ©compresse le fichier si nÃ©cessaire et place-le dans `.local/oniria.sql`. Le SQL peut contenir des comptes et des donnÃ©es personnelles du site.

ExÃ©cute ces commandes dans le dossier du projet une fois WordPress dÃ©marrÃ© par Docker.

```powershell
docker compose cp .local/oniria.sql db:/tmp/oniria.sql
docker compose exec -T db sh -c 'mariadb -u"$MARIADB_USER" -p"$MARIADB_PASSWORD" "$MARIADB_DATABASE" < /tmp/oniria.sql && rm /tmp/oniria.sql'
```

RÃ©cupÃ¨re lâ€™URL dâ€™origine Ã  partir de la table des options, vÃ©rifie le remplacement proposÃ©, puis applique-le.

```powershell
$ancienneUrl = (docker compose run --rm cli option get siteurl --skip-plugins --skip-themes).Trim()
$locale = 'http://127.0.0.1:8080'
docker compose run --rm cli search-replace $ancienneUrl $locale --all-tables-with-prefix --skip-columns=guid --skip-plugins --skip-themes --dry-run
docker compose run --rm cli search-replace $ancienneUrl $locale --all-tables-with-prefix --skip-columns=guid --skip-plugins --skip-themes
```

Si `home` et `siteurl` avaient des adresses diffÃ©rentes en production, vÃ©rifie aussi la valeur de `home`. Connecte-toi ensuite Ã  [lâ€™administration locale](http://127.0.0.1:8080/wp-admin/), rÃ©gÃ©nÃ¨re les fichiers Elementor et vÃ©rifie les pages et les menus clÃ©s. Lâ€™export SQL, les mÃ©dias et les extensions importÃ©es restent sur la machine.

## Reprendre la refonte dans Claude Code ou Codex

Ouvre le dossier `Oniria` comme projet. Les thÃ¨mes et extensions dÃ©veloppÃ©s pour Oniria vont dans `wp-content/themes/oniria-*` et `wp-content/plugins/oniria-*` afin que Git suive leur code. Pour des changements effectuÃ©s dans Elementor, exporte les modÃ¨les utiles Ã  la refonte depuis lâ€™administration locale et rÃ©vise leur contenu avant de les versionner.
