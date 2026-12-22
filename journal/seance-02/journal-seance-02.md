# Journal de la séance 2 : PHP à l'ancienne et SQLite

| | |
|---|---|
| **Numéro ETU** | 3549 |
| **Nom et prénom** | NY ANDRY Paul Ferdinah |
| **Date** | 22-12-2026 |
| **Durée réelle** | 45mn |
| **Dépôt public** | https://github.com/NY-ANDRY/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-02/journal-seance-02.md` |
| **Dernier commit** | |
| **Système et version de PHP** | Ubuntu, PHP 8.5.4 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | x | ☐ |
| Connexion et requêtes avec PDO | ☐ | ☐ | x | ☐ |
| Requêtes préparées | ☐ | ☐ | x | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | x | ☐ |
| Échappement et failles XSS | ☐ | ☐ | x | ☐ |

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 20mn | 1 | remplir les ___ | methode et attribut des class inconnue | installation d'extension php pour les connaitre |
| | 2 | | | |
| | 3 | | | |
| | 4 | | | |
| | 5 | | | |
| | 6 | | | |
| | 7 | | | |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `php init.php` lancé une première fois et une seconde fois ? Quel rôle joue `PDO::ERRMODE_EXCEPTION` ? Pourquoi le fichier `.sqlite` n'est-il pas versionné ?**

> Réponse :
- la premiere fois cree la base
- Sert a lever des exception lors des erreur dans la base
- c'est un fichier binaire, git ne pourra pas le versionner

**Partie 2 : quelle différence entre `<?= ... ?>` et `<?php echo ... ?>` ? Pourquoi `(int)` devant `$eq['id']` ?**

> Réponse :
- la premiere est un raccourci de la 2eme, dans le 2eme, en plus de echo, on peut y ecrire n'importe quelle code php
- pour forcer la valeur a etre un integer, c'est probableent pour enlever les "", mais il fonctionne toujour sans cela.

**Partie 3 : que se passe-t-il à l'actualisation (F5) après un enregistrement ? Le résultat serait-il le même sans redirection ?**

> Réponse :
- la page s'actualise normalement.
- non, la page de navigateur va demander le renvoi des valeur POST precedent

**Partie 5 : combien de lignes étaient identiques entre vos pages avant la factorisation ? Quelle différence entre `include` et `require` ? Qu'y a-t-il de fragile dans le partage de variables entre fichiers ?**

> Réponse :

**Partie 6 : une requête préparée suffit-elle à elle seule à protéger l'application ? L'échappement HTML et la requête préparée sont-ils interchangeables ?**

> Réponse :

---

## 3. Tests du formulaire (partie 3)

| Test | Résultat observé | Conforme au cahier des charges ? |
|---|---|---|
| Formulaire vide | erreur liste | oui |
| E-mail invalide | erreur email | oui |
| Retour antérieur à la sortie | | |
| Prêt valide : prêt enregistré, état de l'équipement modifié | ok | oui |
| Actualisation (F5) après enregistrement | actualisation | oui |
| Équipement déjà prêté, valeur du champ modifiée dans les outils de développement | erreur sur le champ modifier | oui |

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

- **Partie / niveau** : Parti 3 - niveau 2
- **Essai seul avant le prompt** (durée, résultat) : 10 - anvancement mais trop lent.
- **Prompt envoyé** : 
```md
dans @formulaire.php #	Exigence
1	La m�me page affiche le formulaire (requ�te GET) et traite l'envoi (requ�te POST)
2	La liste d�roulante des �quipements est lue dans la base et ne propose que les �quipements disponibles
3	Si l'adresse est formulaire.php?equipement=3, l'�quipement 3 est pr�s�lectionn�
4	Validation c�t� serveur : nom obligatoire, e-mail valide, deux dates obligatoires, retour pr�vu non ant�rieur � la sortie, �quipement r�ellement disponible
5	En cas d'erreur : message d'alerte listant toutes les erreurs, et les valeurs saisies sont conserv�es dans le formulaire
6	Si tout est valide : enregistrement du pr�t et passage de l'�quipement � l'�tat � Pr�t� �, en une seule transaction
7	Requ�tes SQL pr�par�es pour toute valeur venant du formulaire
8	Tout affichage de valeur saisie est �chapp�
9	Apr�s un enregistrement r�ussi, redirection vers liste.php (elle pointera vers detail.php en partie 4) , sans commentaire, stricte necessaire. syntaxe de code simple et lisible par un humain pas pour une IA
```
- **Réponse retenue** (résumé) : l'IA est efficace pour les tache non critique
- **Réponse rejetée ou modifiée**, avec la raison : -
- **Vérification effectuée** (documentation PHP, test dans le navigateur, relecture du code) : test edans le navigateur
- **Apprentissage** (une phrase, avec vos mots) : l'IA est tres efficace lorsque les consigner sont precise

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur PHP ou SQL copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :
- **Démarche suivie** :
- **Résultat** (captures dans `journal/seance-02/captures/`) :
- **Limites constatées** :

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Différence entre GET et POST, avec un usage de chacun dans l'application**

> 

**2. Pourquoi une requête préparée plutôt qu'une concaténation ?**

> 

**3. Rôle de `htmlspecialchars`, et faille évitée**

> 

**4. Pourquoi rediriger après un POST réussi ?**

> 

**5. Différence entre `include` et `require`**

> 

**6. Deux défauts de l'organisation actuelle du code (une page, un fichier)**

> 

---

## 9. Bilan

- **Une notion maintenant claire** :
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) :
- **Trois répétitions ou défauts repérés dans mon code actuel** (pour la séance 3) :
  1.
  2.
  3.
- **Question à poser en début de séance 3** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☐ | ☐ |
| Connexion et requêtes avec PDO | ☐ | ☐ | ☐ | ☐ |
| Requêtes préparées | ☐ | ☐ | ☐ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☐ | ☐ |
| Échappement et failles XSS | ☐ | ☐ | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [ ] `php init.php` recrée la base sans erreur
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-02/` du dépôt public
- [ ] Captures dans `journal/seance-02/captures/`
- [ ] Sources placées dans `seance-02/`, fichier `.sqlite` non versionné, commits poussés
- [ ] Tag `seance-02` créé et poussé
