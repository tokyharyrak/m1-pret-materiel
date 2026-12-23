```markdown
# Préparation de la séance 2 : installation de PHP


| | |
|---|---|
| **Numéro ETU** |1993 |
| **Système* | macOS|
| **Méthode d'installation** | brew install php|
| **Durée de l'installation** | 5min |


## Résultats des tests


**Test 1, `php -v` :**


tokyrak@MacBook-Toky ~ % php -v
PHP 8.6.1 (cli) (built: Dec 15 2026 17:21:45) (NTS)
Copyright © The PHP Group and Contributors
Built by Homebrew
Zend Engine v4.6.1, Copyright © Zend by Perforce
    with Zend OPcache v8.6.1, Copyright ©, by Zend by Perforce


**Test 2, extensions :**


tokyrak@MacBook-Toky ~ % php -m | grep -i -E "pdo_sqlite|sqlite3|mbstring"
mbstring
pdo_sqlite
sqlite3
tokyrak@MacBook-Toky ~ % 
 sortie)


**Test 3, `php test.php` :**


tokyrak@MacBook-Toky test-php % php test.php
PHP 8.6.1 fonctionne
SQLite OK : Aina


**Test 4, serveur intégré** (fonctionne : oui ou non) : oui


## Difficultés rencontrées


| Message d'erreur exact | Cause trouvée | Solution appliquée |
|---|---|---|
| | | |


## Usage de l'IA (si utilisée)


Prompt envoyé, réponse retenue, vérification effectuée :
```
