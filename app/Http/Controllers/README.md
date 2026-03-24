# DigiClasse — Plateforme E-Learning (Laravel 11 + PHP 8.x)

Conversion complète du projet React/Vite vers **Laravel 11** avec **PHP 8.2+**.

---

## 🚀 Installation

### Prérequis
- PHP 8.2+
- Composer
- Node.js (pour Vite/assets — optionnel, CDN utilisé ici)

### Étapes

```bash
# 1. Installer les dépendances
composer install

# 2. Copier et configurer l'environnement
cp .env.example .env
php artisan key:generate

# 3. Créer la base de données (SQLite par défaut)
touch database/database.sqlite

# 4. Migrations + Seeders
php artisan migrate --seed

# 5. Créer le lien symbolique storage
php artisan storage:link

# 6. Lancer le serveur
php artisan serve
```

L'application sera disponible sur **http://localhost:8000**

---

## 🔑 Comptes de démonstration

| Rôle          | Email                          | Mot de passe |
|---------------|--------------------------------|--------------|
| 👨‍🎓 Élève      | `fatou.diop@email.sn`          | `password`   |
| 👩‍🏫 Professeur | `prof.ndiaye@digiclasse.sn`    | `password`   |
| 🛡️ Admin       | `admin@digiclasse.sn`          | `password`   |

---

## 📄 Pages & Routes

### Publiques
| Route | Description |
|-------|-------------|
| `GET /` | Landing page |
| `GET /inscription` | Formulaire d'inscription |
| `POST /inscription` | Traitement inscription |
| `GET /paiement` | Page de paiement |
| `POST /paiement` | Soumission preuve de paiement |
| `GET /confirmation` | Page de confirmation |
| `GET /connexion` | Formulaire de connexion |
| `POST /connexion` | Traitement connexion |
| `POST /deconnexion` | Déconnexion |

### Espace Élève (`/eleve/*`)
| Route | Description |
|-------|-------------|
| `GET /eleve/tableau-de-bord` | Dashboard élève |
| `GET /eleve/matiere/{slug}` | Page d'une matière |
| `GET /eleve/cours/{id}` | Page d'un cours |

### Espace Professeur (`/professeur/*`)
| Route | Description |
|-------|-------------|
| `GET /professeur/tableau-de-bord` | Dashboard professeur |
| `GET /professeur/cours/nouveau` | Formulaire création cours |
| `POST /professeur/cours/nouveau` | Créer un cours |
| `GET /professeur/cours/modifier/{id}` | Formulaire modification |
| `PUT /professeur/cours/modifier/{id}` | Mettre à jour un cours |
| `DELETE /professeur/cours/{id}` | Supprimer un cours |
| `PATCH /professeur/cours/{id}/publier` | Publier un cours |

### Espace Administrateur (`/admin/*`)
| Route | Description |
|-------|-------------|
| `GET /admin/tableau-de-bord` | Dashboard admin |
| `GET /admin/paiements` | Liste des paiements (filtrable) |
| `PATCH /admin/paiements/{id}/valider` | Valider un paiement |
| `PATCH /admin/paiements/{id}/rejeter` | Rejeter un paiement (avec motif) |
| `GET /admin/utilisateurs/eleves` | Liste des élèves |
| `GET /admin/utilisateurs/professeurs` | Liste des professeurs |
| `DELETE /admin/utilisateurs/{id}` | Supprimer un utilisateur |

---

## 🏗️ Architecture

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Auth/          LoginController, RegisterController
│   │   ├── Student/       DashboardController, SubjectController, CourseController
│   │   ├── Teacher/       DashboardController, CourseController
│   │   ├── Admin/         DashboardController, PaymentManagementController, UserManagementController
│   │   ├── HomeController
│   │   └── PaymentController
│   ├── Middleware/
│   │   ├── RoleMiddleware.php        (role:student|teacher|admin)
│   │   └── CheckPaymentStatus.php   (redirection si paiement non validé)
│   └── Requests/
│       ├── Auth/          LoginRequest, RegisterRequest
│       ├── Teacher/       CourseRequest
│       └── PaymentRequest
├── Models/
│   ├── User.php      (student | teacher | admin)
│   ├── Niveau.php    (6ème → Terminale)
│   ├── Subject.php   (Maths, Français, etc.)
│   ├── Course.php    (pdf | video | live)
│   └── Payment.php   (wave | orange | mixx)
database/
├── migrations/       (5 tables ordonnées)
└── seeders/          DatabaseSeeder (données de démonstration complètes)
resources/views/
├── layouts/app.blade.php
├── partials/          (sidebars student/teacher/admin)
├── auth/              (login, register, payment, confirmation)
├── home.blade.php     (landing page)
├── student/           (dashboard, subject, course)
├── teacher/           (dashboard, course-form)
└── admin/             (dashboard, payments, students, teachers)
```

---

## 🎨 Design System

Identique au design React original :
- **Primary** : `#1B4F8A` (Bleu profond)
- **Accent** : `#F5A623` (Orange chaleureux)
- **Success** : `#28A745`
- **Warning** : `#FFC107`
- **Destructive** : `#DC3545`
- **Police** : Poppins (Google Fonts)
- **Icônes** : Lucide Icons (CDN)
- **CSS** : Tailwind CSS v3 (CDN)

---

## 🇸🇳 Contexte Sénégalais
- Montants en **FCFA**
- Paiement mobile : Wave 🌊, Orange Money 🟠, Mixx by Yas 🟣
- Niveaux : 6ème, 5ème, 4ème, 3ème, 2nde, 1ère, Terminale
- Timezone : `Africa/Dakar`
