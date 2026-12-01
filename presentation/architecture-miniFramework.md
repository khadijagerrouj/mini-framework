---
marp: true
theme: gaia
paginate: true
header: ""
footer: "Architecture du projet PHP"
style: |
  section {
    --color: #2563eb;
    background: #f8fafc;
    color: #1e293b;
    font-family: "Aptos", "Segoe UI", sans-serif;
    font-size: 24px;
    line-height: 1.45;
    padding: 58px 72px;
  }

  section h1 {
    color: #0f172a;
    font-size: 38px;
    margin: 0 0 24px;
    padding-bottom: 12px;
    border-bottom: 2px solid #dbeafe;
  }

  section h2 {
    color: #1d4ed8;
    font-size: 29px;
  }

  section header,
  section footer {
    color: #64748b;
    font-size: 13px;
  }

  section strong {
    color: #0f172a;
  }

  section.lead {
    background: linear-gradient(135deg, #0f172a 0%, #163b72 62%, #2563eb 100%);
    color: #f8fafc;
    justify-content: center;
  }

  section.lead h1 {
    color: #ffffff;
    font-size: 58px;
    border: 0;
  }

  section.lead h2 {
    color: #bfdbfe;
  }

  section.lead strong,
  section.lead header,
  section.lead footer {
    color: #ffffff;
  }

  section.blank {
    background: linear-gradient(135deg, #0f172a 0%, #163b72 100%);
    color: #ffffff;
    justify-content: center;
  }

  section.blank h1 {
    color: #ffffff;
    font-size: 52px;
    border: 0;
  }

  section.blank header,
  section.blank footer {
    color: #cbd5e1;
  }

  table {
    font-size: 20px;
  }

  code {
    font-size: 0.9em;
  }

  pre {
    font-size: 19px;
  }

  blockquote {
    background: #eff6ff;
    border-left: 8px solid #2563eb;
    color: #334155;
    font-size: 22px;
    padding: 12px 18px;
  }

  div.logos {
    position: absolute;
    top: 18px;
    left: 72px;
    right: 72px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    z-index: 10;
  }

  div.logos img {
    height: 55px;
    width: auto;
    object-fit: contain;
  }
---

<!--_class: lead-->

<div class="logos">
  <img src="images/ofppt.png" alt="Logo OFPPT">
  <img src="images/solicode.png" alt="Logo Solicode">
</div>

# Architecture du mini-framework MVC

## Projet de gestion de bibliothèque

**Genre · Controller · Service · Model · View**

**Présenté par :** Khadija Gerrouj  
**Encadrant :** Essarraj Fouad

<!-- phrase 1 :Bonjour, aujourd’hui je vais vous présenter l’architecture de notre projet.
phrase 2 :Nous allons voir comment le code est organisé en plusieurs couches.
phrase 3 :L’objectif est de comprendre le rôle de chaque couche et comment elles communiquent entre elles. -->

---

# Objectifs de l’architecture

- Séparer les responsabilités dans le code
- Faciliter la maintenance et l’évolution du projet
- Organiser les règles métier dans une couche Service
- Décrire le trajet des données entre l’interface et MySQL

> L’application actuelle se concentre sur la consultation et l’ajout de genres.
<!--
phrase 1 : Cette architecture a pour objectif de séparer les responsabilités dans le code.
phrase 2 : Cette séparation facilite la maintenance et l’évolution du projet.
phrase 3 : Elle permet également d’organiser les règles métier dans une couche Service.
--> 

---

# Fonctionnalité métier actuelle

## Genre

- Représente un genre enregistré dans la bibliothèque
- Contient un identifiant, un nom et un auteur
- Peut être affiché dans la liste ou ajouté via un formulaire

> La gestion des livres, des adhérents et des emprunts n’est pas encore présente dans le code fourni.
<!--
phrase 1 : Dans le projet actuel, la fonctionnalité principale concerne le genre.
phrase 2 : Un genre contient un identifiant, un nom et un auteur.
phrase 3 : Il peut être affiché dans une liste ou ajouté avec un formulaire.
-->

---

# Structure réelle du projet

```text
livecoding23/
├── index.html
├── assets/js/app.js
└── backend/
    ├── api/api.php
    ├── config/Database.php
    ├── controllers/GenreController.php
    ├── models/
    │   ├── Genre.php
    │   └── GenreDAO.php
    └── services/
        ├── BaseService.php
        └── GenreService.php
```
<!--
phrase 1 : Cette structure montre les dossiers principaux du projet.
phrase 2 : La View se trouve dans index.html et app.js, tandis que l’API se trouve dans le dossier backend.
phrase 3 : Les modèles, les services et les contrôleurs sont organisés dans des dossiers séparés.
-->

---

# Responsabilités des couches

| Couche | Rôle dans le projet |
|---|---|
| **View** | `index.html` et `app.js` affichent les genres et gèrent le formulaire |
| **Controller** | `GenreController` reçoit la requête HTTP et renvoie du JSON |
| **Service** | `GenreService` vérifie les données et orchestre les opérations |
| **BaseService** | Centralise la validation commune du nom du genre |
| **Model** | `Genre` représente l’entité et expose ses propriétés |
| **DAO** | `GenreDAO` lit et insère les genres en base de données |
| **Router** | Pas de classe dédiée; `GenreController` choisit le traitement selon `GET` ou `POST` |

<!--
phrase 1 : La View affiche les données et gère les actions de l’utilisateur.
phrase 2 : Le Controller reçoit les requêtes et transmet le travail aux services.
phrase 3 : Le Service applique les règles métier, puis le Model et le DAO accèdent à MySQL.
-->

---

# Organisation des Services

```text
BaseService
└── Valide la longueur minimale du nom

GenreService extends BaseService
├── listerGenres()
└── ajouterGenre()
```

- `GenreService` hérite de `BaseService`
- Le service valide les champs avant l’appel au Model/DAO
- `GenreDAO` réalise les requêtes SQL nécessaires
<!--
phrase 1 : BaseService centralise une règle commune de validation.
phrase 2 : GenreService hérite de cette classe pour ajouter ou afficher les genres.
phrase 3 : Le DAO reçoit les données validées avant d’exécuter les requêtes SQL.
-->

---

# Routage dans le projet actuel

- `backend/api/api.php` sert de point d’entrée de l’API
- Ce fichier crée `GenreController` puis appelle `handleRequest()`
- Le contrôleur distingue les requêtes `GET` et `POST`
- Une autre méthode HTTP reçoit une réponse `405`

> Le routage est minimal et intégré au contrôleur : le projet n’a ni classe Router ni fichier de routes dédié.
<!--
phrase 1 : Le fichier api.php sert de point d’entrée de l’application.
phrase 2 : Il crée le contrôleur puis appelle sa méthode de traitement.
phrase 3 : Le contrôleur distingue les méthodes GET et POST et renvoie une réponse JSON.
-->

---

# Schéma global

```text
Utilisateur
     ↓
View : index.html + app.js
     ↓ fetch / JSON
backend/api/api.php
     ↓
GenreController
     ↓
GenreService → BaseService
     ↓
Genre → GenreDAO
     ↓ PDO
MySQL : gestion_bibliotheque
     ↑
Réponse JSON → app.js met à jour la View
```
<!--
phrase 1 : L’utilisateur agit depuis la View, qui envoie une requête JSON.
phrase 2 : Le Controller appelle le Service, puis le DAO accède à MySQL.
phrase 3 : La réponse retourne vers JavaScript, qui met à jour l’interface.
-->

---

# Exemple : ajout d’un genre

1. **View** : l’utilisateur saisit le nom et l’auteur
2. **app.js** : envoie les valeurs en JSON avec une requête `POST`
3. **api.php** : transmet la requête à `GenreController`
4. **Controller** : lit le JSON et appelle `GenreService::ajouterGenre()`
5. **Service** : vérifie que les champs sont remplis et que le nom contient au moins 4 caractères
6. **Model / DAO** : insère le genre dans MySQL via PDO
7. **Controller / View** : renvoie un message JSON et recharge la liste

<!--
phrase 1 : L’utilisateur saisit le nom et l’auteur dans le formulaire.
phrase 2 : JavaScript envoie les données au contrôleur, qui appelle le service de validation.
phrase 3 : Le DAO insère les données dans MySQL puis renvoie une réponse JSON.
-->

---

# Pourquoi cette architecture ?

- **Lisibilité** : chaque fichier a un rôle identifiable
- **Maintenance** : l’interface, le métier et l’accès SQL sont séparés
- **Réutilisation** : `BaseService` centralise une règle de validation
- **Évolution** : d’autres fonctionnalités peuvent reprendre cette organisation

> Le projet applique une séparation en couches, avec un routage encore simple et directement géré par le contrôleur.
<!--
phrase 1 : Cette architecture améliore la lisibilité du projet.
phrase 2 : Elle facilite la maintenance grâce à la séparation des responsabilités.
phrase 3 : Elle permet aussi de réutiliser les services pour ajouter de nouvelles fonctionnalités.
-->

---

# Conclusion

- La **View** affiche les genres et envoie les actions de l’utilisateur
- Le **Controller** reçoit les requêtes et coordonne le traitement
- Le **Service** applique les règles métier
- Le **Model / DAO** manipule les données
- La connexion **PDO** permet l’accès à MySQL
- Il n’y a pas encore de **Router** autonome dans le projet

**Une architecture adaptée aux fonctionnalités présentes dans le projet de gestion de bibliothèque.**
<!--
phrase 1 : La View affiche les genres et transmet les actions de l’utilisateur.
phrase 2 : Le Controller, le Service et le DAO assurent le traitement des données et l’accès à MySQL.
phrase 3 : Cette architecture reste simple, claire et adaptée aux fonctionnalités actuelles du projet.
-->
