# Journal de la séance 1 : HTML, CSS et Bootstrap

|  |  |
| :---- | :---- |
| **Numéro ETU** | 1993 |
| **Nom et prénom** | RAKOTOARIMANANA Toky Hary Ny Aina Emmanuel |
| **Date** | 22 Décembre 2026 |
| **Durée réelle** | 3 heures |
| **Dépôt public** | https://github.com/tokyharyrak/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-01/journal-seance-01.md` |
| **Dernier commit** |  |

---

## 1\. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Structure d'une page HTML | ☐ | ☐ | ☒ | ☐ |
| Formulaire HTML | ☐ | ☐ | ☒ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☒ | ☐ | ☐ |
| Grille Bootstrap | ☐ | ☒ | ☐ | ☐ |
| Tests responsive | ☐ | ☒ | ☐ | ☐ |

---

## 2\. Journal des étapes

Une ligne par étape, remplie pendant le travail.

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
| :---- | :---- | :---- | :---- | :---- |
|  | 1 | Remplissage des trous | oublie balisage / service  validator.w3.org : 503 Service Unavailable | consulation en ligne des standards de page html / utilisation de Chat GPT pour   simuler  l'analyse   |
|  | 2 |  Remplacement de la partie body |  |  |
|  | 3 | Habillement des pages | recherche des classes bootstrap par élément | Optimisation des recherches par l'IA |
|  | 4 | Test de responsivité |  |  |
|  | 5 | Construction de la page détail |  compréhension maquette | Illustration par IA |
|  | 6 | Mode sombre  et clair | Familiarisation avec : data-bs-theme | recherche internet |

### Questions posées par le TP

**Partie 1 : à quoi sert `meta viewport` ? Pourquoi séparer `thead` et `tbody` ?**

> Réponse : consulation en ligne des standards de page html / utilisation de Chat GPT pour simuler  l'analyse  

**Partie 2 : quelle différence entre `id` et `name` ? Laquelle servira à PHP ?**

> Réponse : l'"id" doit etre unique pour identifier un élément de la page et le "name", c'est pour nomner les données envoyer par le formulaire. C'est le "name".

**Partie 4 : à quelle largeur la navigation se replie-t-elle ? Quelle classe commande ce seuil ?**

> Réponse : Réponse : 767px, c'est la classe navbar-expand-md qui en est responsable du pli

---

## 3\. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** :  1/1
- **Essai seul avant le prompt** (durée, résultat) :  1min / rien
- **Prompt envoyé** :  https://validator.w3.org/file-upload.html simule l'analyse de ce site avec mon fichier
- **Réponse retenue** (résumé) :  Ton fichier présente une structure HTML propre. Je ne relève aucune erreur de syntaxe HTML dans le code fourni.
- **Réponse rejetée ou modifiée**, avec la raison :  
- **Vérification effectuée** (documentation, test dans le navigateur, validateur) :  
- **Apprentissage** (une phrase, avec vos mots) : analyse détaillé d'une page HTML

### Échange n° 2

- **Partie / niveau** :  3 /2
- **Essai seul avant le prompt** :  5 min / pas d'illustttration donc test lent
- **Prompt envoyé** :  lister les classes de boostrap utiles pour la liste des éléments suivants : Navigation
Mise en page
Tableau
Bouton « Voir »
Formulaire
Bouton principal
Pied de page
- **Réponse retenue** :  #	Élément	Classes utilisées
1	Navigation	navbar navbar-expand-md, navbar-toggler, active avec aria-current="page"
2	Mise en page	container my-4
3	Tableau	table-striped table-hover, badge rounded-pill text-bg-success / warning / danger
4	Bouton « Voir »	btn btn-sm btn-outline-primary
5	Formulaire	form-control, form-select, row avec col-md-6
6	Bouton principal	btn btn-primary
7	Pied de page	border-top text-center text-body-secondary small
- **Réponse rejetée ou modifiée** :  
- **Vérification effectuée** :  
- **Apprentissage** : Optimisation des recherches des éléments bootstrap utile à l 'habillement de la page


### Échange n° 3

- **Partie / niveau** :  5 /2
- **Essai seul avant le prompt** :  5 min / pas d'illustttration
- **Prompt envoyé** :  explication selon la maquette avec code
- **Réponse retenue** :  # Code de la maquette
- **Réponse rejetée ou modifiée** :  
- **Vérification effectuée** :  
- **Apprentissage** : Lecture à partir de maquette

**
*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 4\. Erreurs et corrections

| Symptôme ou message | Cause trouvée | Correction | Comment l'éviter |
| :---- | :---- | :---- | :---- |
|  |  |  |  |

---

## 5\. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :  A
- **Démarche suivie** :  recherche de signifaction de data-bs-theme avec code type d'utilisation - adptation aux pages 
- **Résultat** (captures dans `journal/seance-01/captures/`) :  
- **Limites constatées** :

Pour le défi C (Tailwind), complétez la comparaison :

| Critère | Bootstrap | Tailwind |
| :---- | :---- | :---- |
| Nombre de classes sur la page liste |  |  |
| Lisibilité du HTML |  |  |
| Rapidité pour obtenir un premier résultat |  |  |
| Liberté de personnalisation |  |  |

---

## 6\. Auto-évaluation finale (sans IA, de mémoire)

**1\. Quatre balises sémantiques de structure et leur rôle**
<header> En-tête de la page
<nav> Liens de navigation
<main> Contenu principal de la page
<footer> Pied de page

**2\. Pourquoi associer `label` et champ avec `for` et `id` ?**
Pour que le navigateur sache que le champ et le texte vont ensemble

**3\. Effet de `col-md-6` à 500 px, puis à 900 px**
À 500 px, l'élément prend toute la largeur, et à 900 px il en prend la moitié.

**4\. Différence entre `container` et `container-fluid`**  
container centre le contenu avec une largeur limitée, et container-fluid prend toujours toute la largeur de l'écran.

**5\. Priorité entre `style.css` et Bootstrap pour une même propriété**
Style css en priorité car bosstrap chargé plus tot.


**6\. Intérêt et coût d'un framework CSS**  
l'interet c'est la résponsivité

---

## 7\. Bilan

- **Une notion maintenant claire** :  la sémantique
- **Une notion encore floue** :  colonne boostrap
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :  
- **Part du travail assistée par l'IA** (estimation en %) :  30
- **Question à poser en début de séance 2** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Structure d'une page HTML | ☐ | ☐ | ☒ | ☐ |
| Formulaire HTML | ☐ | ☐ | ☒ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | ☒ | ☐ |
| Grille Bootstrap | ☐ | ☒ | ☐ | ☐ |
| Tests responsive | ☐ | ☐ | ☒ | ☐
---

## 8\. Liste de contrôle avant rendu

- [x] Pages validées sans erreur  
- [x] Numéro ETU renseigné en tête de journal  
- [x] Journal placé dans `journal/seance-01/` du dépôt public  
- [x] Captures à 360, 768 et 1280 px dans `journal/seance-01/captures/`  
- [x] Sources placées dans `seance-01/`, commits poussés  
- [x] Tag `seance-01` créé et poussé