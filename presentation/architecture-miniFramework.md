---
marp: true
theme: gaia
paginate: true
header: ""
footer: "Architecture du projet PHP"
style: |
  :root {
    --brand: #2563eb;
    --brand-dark: #0f172a;
    --brand-light: #dbeafe;
    --text: #1e293b;
    --muted: #64748b;
  }

  section {
    background: #f8fafc;
    color: var(--text);
    font-family: "Aptos", "Segoe UI", sans-serif;
    font-size: 22px;
    line-height: 1.42;
    padding: 42px 64px 54px;
  }

  section h1 {
    color: var(--brand-dark);
    font-size: 36px;
    margin: 0 0 18px;
    padding: 0 0 10px;
    border-bottom: 3px solid var(--brand-light);
  }

  section h2 {
    color: #1d4ed8;
    font-size: 27px;
  }

  section header,
  section footer {
    color: var(--muted);
    font-size: 12px;
  }

  section strong {
    color: var(--brand-dark);
  }

  section.lead {
    background: linear-gradient(135deg, #0f172a 0%, #163b72 62%, #2563eb 100%);
    color: #f8fafc;
  }

  section.lead h1 {
    color: #ffffff;
    font-size: 52px;
    margin-top: 90px;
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

  table {
    width: 100%;
    margin-top: 16px;
    font-size: 18px;
  }

  th {
    background: #dbeafe;
    color: #1e3a8a;
  }

  th,
  td {
    border: 1px solid #cbd5e1;
    padding: 9px 12px;
  }

  code {
    background: #eff6ff;
    color: #1e40af;
    font-size: 0.9em;
  }

  pre {
    background: #eef2ff;
    border: 1px solid #c7d2fe;
    border-radius: 10px;
    font-size: 17px;
    line-height: 1.25;
    padding: 14px 18px;
  }

  blockquote {
    background: #eff6ff;
    border-left: 8px solid var(--brand);
    border-radius: 6px;
    color: #334155;
    font-size: 20px;
    padding: 10px 16px;
  }

  ul,
  ol {
    margin-top: 10px;
  }

  li {
    margin: 5px 0;
  }

  div.logos {
    position: absolute;
    top: 22px;
    left: 64px;
    right: 64px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    z-index: 10;
  }

  div.logos img {
    height: 48px;
    width: auto;
    object-fit: contain;
  }
---

<!-- _class: lead -->

<div class="logos">
  <img src="./images/solicode.png" alt="Logo Solicodé">
  <img src="./images/ofppt.png" alt="Logo OFPPT">
</div>

# Architecture du projet PHP

## Projet de gestion de bibliothèque

**Genre · Controller · Service · Model · View**

**Présenté par :** Khadija Gerrouj

**Encadrant :** Essarraj Fouad

<!--
Bonjour, aujourd’hui je vais vous présenter l’architecture de notre projet.
Le projet concerne la gestion d’une bibliothèque.
Nous allons découvrir son organisation et le rôle de ses fichiers.
-->

---

# Plan

1. Introduction
2. Structure du projet
3. Rôle des fichiers du backend

<!--
Voici les trois parties de notre présentation.
Nous allons commencer par une introduction.
Ensuite, nous allons découvrir la structure et le fonctionnement du backend.
-->

---

# 1. Introduction

Un **mini-framework** aide à organiser le code d’une application.

Notre projet utilise une organisation inspirée de l’architecture **MVC**.

**Objectifs :**
- Organiser le code.
- Séparer les responsabilités.
- Faciliter la maintenance.

> Fonctionnalités actuelles : afficher et ajouter des genres.

<!--
Un mini-framework permet d’organiser le code.
Notre projet sépare les différentes responsabilités.
Il permet actuellement d’afficher et d’ajouter des genres.
-->

---

# 2. Structure du projet

```text
livecoding23/
│
├── index.html
├── assets/
│   └── js/
│       └── app.js
│
└── backend/
    ├── api/
    │   └── api.php
    ├── config/
    │   └── Database.php
    ├── controllers/
    │   └── GenreController.php
    ├── models/
    │   ├── Genre.php
    │   └── GenreDAO.php
    └── services/
        ├── BaseService.php
        └── GenreService.php
```

- **Frontend :** interface utilisateur.
- **Backend :** traitement des données.

<!--
Cette structure présente les dossiers de notre projet.
Le frontend contient l’interface.
Le backend contient les fichiers PHP.
-->

---

# 3. Rôle des fichiers du backend

| Fichier | Rôle |
|---|---|
| `api.php` | Point d’entrée de l’API |
| `Database.php` | Connexion à MySQL |
| `GenreController.php` | Traite les requêtes |
| `Genre.php` | Représente un genre |
| `GenreDAO.php` | Exécute les requêtes SQL |
| `BaseService.php` | Validation commune |
| `GenreService.php` | Gère les opérations métier |

<!--
Chaque fichier possède un rôle précis.
Les fichiers travaillent ensemble pour traiter les données.
Ils permettent aussi de communiquer avec MySQL.
-->

---

# 6. Rôle des couches et interactions

| Couche | Responsabilité |
|---|---|
| **View** | Affiche l’interface |
| **API** | Point d’entrée |
| **Controller** | Reçoit les requêtes |
| **Service** | Vérifie et organise les opérations |
| **Model / DAO** | Représente et manipule les données |
| **Database** | Stocke les données dans MySQL |

> Le routage GET et POST est géré dans le Controller. Il n’existe pas de classe Router indépendante.

<!--
Chaque couche possède une responsabilité.
La View envoie une requête à l’API.
Le Controller appelle le Service, puis le DAO communique avec MySQL.
-->

