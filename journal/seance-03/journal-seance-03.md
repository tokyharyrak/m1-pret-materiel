# Journal de la séance 3 : point d'entrée unique et routage

|  |  |
| :---- | :---- |
| **Numéro ETU** | 1993 |
| **Nom et prénom** | RAKOTOARIMANANA Toky Hary Ny Aina Emmanuel |
| **Date** | 23 Décembre 2026 |
| **Durée réelle** | 3h |
| **Dépôt public** | https://github.com/tokyharyrak/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-03/journal-seance-03.md` |
| **Dernier commit** |  |
| **Système et version de PHP** | MacOs, PHP 8.6.1 |

---

## 1\. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Lire une requête HTTP (méthode, chemin) | ☐ | ☒ | ☐ | ☐ |
| Écrire une expression régulière simple | ☐ | ☒ | ☐ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | ☒ | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☐ | ☒ | ☐ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☒ | ☐ | ☐ |

Notez aussi, en trois lignes, les trois défauts de la séance 2 que vous avez repérés à la fin du TP précédent.

1. Le tableau des couleurs est répété : toujours présent.
2. Tout est mélangé dans la même page : toujours présent.
3. Les mêmes requêtes et textes reviennent partout : toujours présent.

État actuel : `seance-03/` est une copie de la séance 2, seule l'arborescence est prête.

---

## 2\. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
| :---- | :---- | :---- | :---- | :---- |
| 14h15 | 1 | Mise en place de la configuration | Configuration pas très claire | IA |
| 14h48 | 2 | Mise en place des routes | Incompréhension des attentes, surtout `\d+` | IA |
| 15h11 | 3 | Migration de l'application | Comprendre `ob_start()` | Explication de l'IA |
| 15h41 | 4 | Tests du routeur | Comprendre `parse_url` et `?q=x` | Explication de l'IA |
| 15h56 | 5 | Base mise dans `public/` pour tester, puis remise dans `data/` | Bien tout remettre en place après le test | Vérifier avec `git status` |
| 16h30 | 6 | Message de confirmation affiché une seule fois | Garder le message après la redirection | La session PHP |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `/equipements` et `/equipements/` avant et après `rtrim` ? Pourquoi `public/` est-il passé en racine du serveur plutôt que `seance-03/` ?**

> Réponse : Avant, le / à la fin en faisait deux adresses différentes ; avec rtrim, on l'enlève et les deux ouvrent la même page / Comme ça, les visiteurs n'ont accès qu'à ce dossier, et pas à mon code et la base de données.

**Partie 2 : que signifie l'opérateur `...` dans `$action(...)` ? Pourquoi distinguer 404 et 405 ? Quel est l'intérêt de convertir les paramètres en entiers à cet endroit ?**

> Réponse : Les ... servent à déballer un tableau : chaque valeur devient un paramètre, donc [3] donne action_detail(3). On sépare 404 et 405 parce que ce n'est pas la même erreur : 404, la page n'existe pas ; 405, elle existe mais on a utilisé la mauvaise méthode. Et comme le numéro dans l'adresse arrive en texte, on le transforme en nombre dans le routeur, comme ça on n'a pas à le refaire dans chaque action.

**Partie 3 : combien de fichiers PHP sont accessibles directement depuis le navigateur ? Que contenait chaque ancienne page que vous avez désormais écrit une seule fois ?**

> Réponse : Un seul : public/index.php, Chaque page chargeait db.php, se connectait à la base et incluait l'en-tête et le pied de page.

**Partie 5 : quelle règle d'architecture déduisez-vous pour les fichiers de configuration, les mots de passe et les bases de données ?**

> Réponse : Il faut les garder en dehors de `public/`. Comme ça, même si quelqu'un devine l'adresse, le serveur ne peut pas les donner.

---

## 3\. Tests du routeur (partie 4\)

| Test | Résultat observé | Conforme à l'attendu ? |
| :---- | :---- | :---- |
| `GET /` | 200 | Oui |
| `GET /equipements/` | 200, la barre finale est enlevée | Oui |
| `GET /equipements/3?q=x` | 200, le `?q=x` est ignoré | Oui |
| `GET /equipements/999` | 404, cet équipement n'existe pas | Oui |
| `GET /equipements/abc` | 404, `abc` n'est pas un numéro | Oui |
| `POST /equipements` | 405, l'adresse existe seulement en GET | Oui |
| `GET /prets/3/retour` | 405, l'adresse existe seulement en POST | Oui |
| `POST /prets/3/retour` (prêt déjà rendu) | 409, on ne rend pas deux fois | Oui |
| `GET /index.php` | 404, aucune route ne porte ce nom | Oui |

---

## 4\. Expérience de la partie 5 : exposer la base

- **Adresse testée et code obtenu pour `/pret.sqlite` avec la base dans `public/`** : `http://localhost:8000/pret.sqlite`, code 200 : le fichier se télécharge.
- **Codes obtenus pour `/src/db.php`, `/templates/layout.php`, `/data/pret.sqlite` avec la base remise dans `data/`** : 404 pour les trois.
- **Explication du risque** : n'importe qui peut télécharger la base et lire les noms et les e-mails des emprunteurs, sans mot de passe.
- **Règle d'architecture retenue** : dans `public/`, on met seulement ce que les visiteurs ont le droit de voir.

---

## 5\. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : 2 / niveau 1
- **Essai seul avant le prompt (durée, résultat)** : 10min, j'avais mis `(id)` dans les routes, ça ne marchait pas
- **Prompt envoyé** : J'ai pas compris `\d+`
- **Réponse retenue (résumé)** : `\d` veut dire un chiffre et `+` un ou plusieurs, donc `(\d+)` accepte n'importe quel numéro
- **Réponse rejetée ou modifiée, avec la raison** : rien
- **Vérification effectuée (documentation, test, relecture du code)** : tests des adresses avec `curl` : un numéro marche, `abc` donne 404
- **Apprentissage (une phrase, avec vos mots)** : `\d+` réserve une place pour n'importe quel numéro, c'est le visiteur qui le choisit.

### Échange n° 2

- **Partie / niveau** : 3 / niveau 2
- **Essai seul avant le prompt (durée, résultat)** : aucun
- **Prompt envoyé** : Fais la partie 3, puis explique-moi chaque fonction
- **Réponse retenue (résumé)** : l'IA a écrit toute la partie 3 (`actions.php`, `helpers.php`, les gabarits, `init.php`), puis m'a expliqué le code
- **Réponse rejetée ou modifiée, avec la raison** : rien
- **Vérification effectuée (documentation, test, relecture du code)** : tests avec `curl` et dans le navigateur, puis questions à l'IA sur le code
- **Apprentissage (une phrase, avec vos mots)** : avec une transaction, si une des deux requêtes échoue, on revient en arrière sans abîmer la base.

### Échange n° 3

- **Partie / niveau** : 5 / niveau 2
- **Essai seul avant le prompt (durée, résultat)** : aucun
- **Prompt envoyé** : Passe à la partie 5, puis remplis le journal
- **Réponse retenue (résumé)** : l'IA m'a donné les étapes et les commandes de l'expérience, puis a rédigé les réponses de la section 4 à partir de mes résultats
- **Réponse rejetée ou modifiée, avec la raison** : rien
- **Vérification effectuée (documentation, test, relecture du code)** : test dans le navigateur, la base s'est téléchargée quand elle était dans `public/`, et les autres adresses ont donné 404
- **Apprentissage (une phrase, avec vos mots)** : tout ce qui est dans `public/` peut être téléchargé par n'importe qui.

### Échange n° 4

- **Partie / niveau** : 6 / niveau 3
- **Essai seul avant le prompt (durée, résultat)** : aucun
- **Prompt envoyé** : On passe à la partie 6
- **Réponse retenue (résumé)** : l'IA m'a conseillé le défi B et donné le code avec les explications, je l'ai placé moi-même dans les fichiers
- **Réponse rejetée ou modifiée, avec la raison** : rien
- **Vérification effectuée (documentation, test, relecture du code)** : test dans le navigateur, avec trois captures
- **Apprentissage (une phrase, avec vos mots)** : la session garde une information d'une page à l'autre.

### Échange n° 5

- **Partie / niveau** : 1.3 / niveau 1
- **Essai seul avant le prompt (durée, résultat)** : j'avais commencé `config.php`, sans trouver les valeurs
- **Prompt envoyé** : Fais directement la partie 1.3
- **Réponse retenue (résumé)** : l'IA a écrit `config.php` et `db.php`
- **Réponse rejetée ou modifiée, avec la raison** : `const RACINE = dirname(...)` ne marche pas, remplacé par `define()`
- **Vérification effectuée (documentation, test, relecture du code)** : le site fonctionne avec ces fichiers
- **Apprentissage (une phrase, avec vos mots)** : avec `static`, la connexion à la base est ouverte une seule fois par page.

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6\. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
| :---- | :---- | :---- | :---- |
| `no changes added to commit (use "git add" and/or "git commit -a")` | J'étais dans `seance-03/`, alors que le fichier modifié était dans `journal/` | Remonter d'un dossier avec `cd ..`, puis refaire `git add` | Lancer `git status` avant de commiter |

---

## 7\. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : B
- **Démarche suivie** : Après une redirection, PHP oublie ses variables. J'ai donc rangé le message dans la session, puis la page suivante l'affiche et l'efface avec `unset`.
- **Résultat** (captures dans `journal/seance-03/captures/`) : « Prêt enregistré. » s'affiche après un prêt et « Retour enregistré. » après un retour. Quand on recharge la page, le message disparaît.
- **Limites constatées** : On ne garde qu'un seul message à la fois, et il est toujours vert : il n'est pas prévu pour les erreurs.

---

## 8\. Auto-évaluation finale (sans IA, de mémoire)

**1\. Définissez le point d'entrée unique et indiquez le problème de la séance 2 qu'il résout**

c'est la non répartition des fichiers mais tout centrer dans le public, l'éxposition des fichier

**2\. Pourquoi `public/` est-il le seul dossier exposé par le serveur ?**

parce que les datas peuvent etre exposer

**3\. Que contient `$_SERVER['REQUEST_URI']` et comment isole-t-on le chemin ?**

le chemin vers la fonction et l'argument, avec "e"

**4\. Quelle différence entre une erreur 404 et une erreur 405 ?**

404, la page n'existe pas  
405, la page existe mais pas la foncitiokn

**5\. Quel est le rôle de `ob_start()` et `ob_get_clean()` dans la fonction `vue()` ?**

ob_start identifie la fonction  
ob get clean eclaircie le chemin et l'argument

**6\. Deux défauts de l'organisation actuelle (fonctions globales, SQL dans les actions...)**

tous dans un fichier, nettoyage

---

## 9\. Bilan

- **Une notion maintenant claire** : router
- **Une notion encore floue** : la répartition des taches
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) : 80
- **Trois limites de mon code actuel (pour la séance 4\)** : 1\. Toutes les actions sont des fonctions globales. 2\. Le SQL est écrit au milieu des actions. 3\. Les vérifications du formulaire sont dans le même fichier que tout le reste.
- **Question à poser en début de séance 4** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | ☒ | ☐ |
| Écrire une expression régulière simple | ☐ | ☒ | ☐ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | ☒ | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☐ | ☒ | ☐ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☐ | ☒ | ☐ |

---

## 10\. Liste de contrôle avant rendu

- [x] `php init.php` recrée la base et `php -S localhost:8000 -t public` démarre l'application
- [x] Aucun fichier PHP hors de `public/index.php` n'est accessible directement
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-03/` du dépôt public
- [x] Captures dans `journal/seance-03/captures/`
- [x] Sources placées dans `seance-03/`, commits poussés
- [x] Tag `seance-03` créé et poussé
