# Journal de la séance 2 : PHP à l'ancienne et SQLite

| | |
|---|---|
| **Numéro ETU** | 1993|
| **Nom et prénom** | RAKOTOARIMANANA Toky Hary Ny Aina Emmanuel|
| **Date** | 23 Décembre 2026|
| **Durée réelle** | 3h|
| **Dépôt public** | https://github.com/tokyharyrak/m1-pret-materiel|
| **Chemin de ce journal** | `journal/seance-02/journal-seance-02.md` |
| **Dernier commit** | |
| **Système et version de PHP** | MacOs, PHP 8.6.1|

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☒ | ☐ |
| Connexion et requêtes avec PDO | ☐ | ☒ | ☐ | ☐ |
| Requêtes préparées | ☐ | ☐ | ☒ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☒ | ☐ |
| Échappement et failles XSS | ☐ | ☒ | ☐ | ☐ |

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| | 1 | Connexion PDO| Manque de documentation| Recherche sur internet|
| | 2 | Dynamisation du tableau| Condition de couleur| Fonction de conditionnement|
| | 3 | Dynamisation du formulaire| Plan du fichier pour les différents étapes de vérification| Demande du détails du plan  à L'IA|
| | 4 | Page détail avec identifiants| | |
| | 5 | Factorisation avec include| | |
| | 6 | Reproduction de faille| | |
| | 7 | | | |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `php init.php` lancé une première fois et une seconde fois ? Quel rôle joue `PDO::ERRMODE_EXCEPTION` ? Pourquoi le fichier `.sqlite` n'est-il pas versionné ?**

> Réponse :Le lancement a été plus rapides, c'est pour faire remonter les exceptions à l'affichage, c'est pas là que les données sont stocker donc il change tout le temps.

**Partie 2 : quelle différence entre `<?= ... ?>` et `<?php echo ... ?>` ? Pourquoi `(int)` devant `$eq['id']` ?**

> Réponse : ça affiche pareil mais avec echo, on peut ajouter une logique... ça converti l'échappée en nombre entier

**Partie 3 : que se passe-t-il à l'actualisation (F5) après un enregistrement ? Le résultat serait-il le même sans redirection ?**

> Réponse : normalement oui apres il y a une confirmation de renvoie si la page ne se réactualise pas

**Partie 5 : combien de lignes étaient identiques entre vos pages avant la factorisation ? Quelle différence entre `include` et `require` ? Qu'y a-t-il de fragile dans le partage de variables entre fichiers ?**

> Réponse :37 lignes identiques,require arrete la page et include affiche un avertissement, 

**Partie 6 : une requête préparée suffit-elle à elle seule à protéger l'application ? L'échappement HTML et la requête préparée sont-ils interchangeables ?**

> Réponse :  éxperience A :  tous les équipement s'affiche, requette préparée, en utilisant le or 1 = 1, on a mis une condition qui est toujours vrai  
éxperience B : boîte de dialogue « XSS » apparaît et le nom de l'emprunteur n'est pas visible dans l'historique,  
  
Non, elle empêche seulement l'injection SQL : il faut aussi échapper l'affichage contre la faille XSS  
Non, ils sont complémentaires : la requête préparée protège la base de données lors de l'exécution du SQL, et l'échappement protège le navigateur lors de l'affichage de la page.

---

## 3. Tests du formulaire (partie 3)

| Test | Résultat observé | Conforme au cahier des charges ? |
|---|---|---|
| Formulaire vide | Renseignez les champs| oui|
| E-mail invalide | Message d'erreur| oui|
| Retour antérieur à la sortie | Message d'erreurs si probleme rencontrer| oui|
| Prêt valide : prêt enregistré, état de l'équipement modifié  | RAS| oui|
| Actualisation (F5) après enregistrement | changement d'étatoui| |
| Équipement déjà prêté, valeur du champ modifiée dans les outils de développement | ça fonctionne pas| oui|

---

## 4. Expériences de sécurité (partie 6)

### Expérience A : injection SQL

- **Requête avec concaténation** (copiez la ligne de code) :
- **Recherche normale** (valeur saisie et résultat) :
- **Recherche `' OR '1'='1`** : requête obtenue, résultat affiché, explication :
- **Correction appliquée** (copiez la ligne de code) :
- **Résultat après correction** :

### Expérience B : faille XSS

- **Ligne de code sans échappement** :
- **Valeur enregistrée** :
- **Comportement observé dans la page** :
- **Explication** :
- **Correction appliquée et résultat** :

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : 2/1
- **Essai seul avant le prompt** (durée, résultat) : 5min / exemple
- **Prompt envoyé** : Trouve des exemples de conditionnement d'état en php qui nécéssite une connexion à la base
- **Réponse retenue** (résumé) : Condition sous ph
- **Réponse rejetée ou modifiée**, avec la raison :
- **Vérification effectuée** (documentation PHP, test dans le navigateur, relecture du code) : relecture du code
- **Apprentissage** (une phrase, avec vos mots) : les conditions se font en haut de page, et à l'utlisation du résutat de la requete

### Échange n° 2

- **Partie / niveau** : 3,2
- **Essai seul avant le prompt** : 
- **Prompt envoyé** : donne moi le plan de code de ce fichier avec les vérifications mentionneées
- **Réponse retenue** : formulaire.php affiche le formulaire de prêt et traite aussi son envoi. Le fichier se connecte d'abord à la base et prépare les valeurs par défaut. Si le formulaire a été envoyé (POST), il lit les saisies et les valide côté serveur. S'il y a des erreurs, il réaffiche le formulaire avec la liste des erreurs et les valeurs déjà saisies. Si tout est correct, il passe l'équipement à « Prêté » et enregistre le prêt dans une seule transaction, puis redirige vers liste.php. La partie HTML affiche enfin le formulaire, dont la liste déroulante ne propose que les équipements disponibles.
- **Réponse rejetée ou modifiée**, avec la raison :
- **Vérification effectuée** (documentation PHP, test dans le navigateur, relecture du code) : relecture du code
- **Apprentissage** (une phrase, avec vos mots) : 
*(Dupliquez le bloc autant de fois que nécessaire.)* 

### Échange n° 3

- **Partie / niveau** : 6/2
- **Essai seul avant le prompt** :
- **Prompt envoyé** : test expérience avec correction
- **Réponse retenue** : copie coller des partie
Réponse retenue** (résumé) : Proctection de l'injection SQL
- **Réponse rejetée ou modifiée**, avec la raison :
- **Vérification effectuée** (documentation PHP, test dans le navigateur, relecture du code) : test dans le navigateur
- **Apprentissage** (une phrase, avec vos mots) : Sécurisation à différentes étapes
*(Dupliquez le bloc autant de fois que nécessaire.)


---

## 6. Erreurs et corrections

Message d'erreur PHP ou SQL copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : D
- **Démarche suivie** : J'ai compté les équipements par état avec une seule requête `GROUP BY`, puis affiché une carte par état sur la page d'accueil. Un état sans équipement n'apparaissait pas dans le résultat, donc j'affiche 0 dans ce cas.
- **Résultat** (captures dans `journal/seance-02/captures/`) :
- **Limites constatées** :
 Il faut recharger la page pour voir les nouveaux chiffres.
---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Différence entre GET et POST, avec un usage de chacun dans l'application**

> GET prendre les éléments de la base (liste), post c'est pour modifier ou inserer ou supprimer,(insertion de nouveau emprunt)

**2. Pourquoi une requête préparée plutôt qu'une concaténation ?**

> Parce que la base est protégée par les injections

**3. Rôle de `htmlspecialchars`, et faille évitée**

> non interprétation en code, faille XSS

**4. Pourquoi rediriger après un POST réussi ?**

> Il faut recharger la page pour voir les nouveaux chiffres.

**5. Différence entre `include` et `require`**

> continue avec message erreur,arrete la page

**6. Deux défauts de l'organisation actuelle du code (une page, un fichier)**

> les fonctions sont dans le fichier et page  
Aucun traitement

---

## 9. Bilan

- **Une notion maintenant claire** : le injections
- **Une notion encore floue** : échappée
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) : 50
- **Trois répétitions ou défauts repérés dans mon code actuel** (pour la séance 3) :
  1.  Le tableau des couleurs est répété.
  2.Tout est mélangé dans la même page
  3.Les mêmes requêtes et textes reviennent partout
- **Question à poser en début de séance 3** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☒ | ☐ |
| Connexion et requêtes avec PDO | ☐ | ☐ | ☒ | ☐ |
| Requêtes préparées | ☐ | ☐ | ☒ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☒ | ☐ |
| Échappement et failles XSS | ☐ | ☐ | ☒ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [x] `php init.php` recrée la base sans erreur
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-02/` du dépôt public
- [x] Captures dans `journal/seance-02/captures/`
- [x] Sources placées dans `seance-02/`, fichier `.sqlite` non versionné, commits poussés
- [x] Tag `seance-02` créé et poussé  
  
  

