# 🤖 SamSU AI Lab — Laravel Website for a University AI Laboratory

![Laravel](https://img.shields.io/badge/Laravel-12-FF2D20?style=flat-square&logo=laravel&logoColor=white)
![Filament](https://img.shields.io/badge/Filament-4-FDAE4B?style=flat-square&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?style=flat-square&logo=php&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-3_CDN-06B6D4?style=flat-square&logo=tailwindcss&logoColor=white)
![Swiper](https://img.shields.io/badge/Swiper-11-6332F6?style=flat-square&logo=swiper&logoColor=white)
![License](https://img.shields.io/badge/license-MIT-green?style=flat-square)

> 🎓 A bilingual (Uzbek / English) website and admin panel for the **Artificial Intelligence Laboratory of Samarkand State University (SamSU)**.

Visitors browse the lab's banner slider, areas of activity, news and announcements, research projects by category, the research team and partner organisations, and can send a collaboration request. Every piece of content is stored twice (`*_uz` and `*_en`) and the visitor switches the language in one click. Lab staff manage everything in a **Filament 4** admin panel at `/admin`.

![SamSU AI Lab home page in Uzbek](./screenshots/home-uz.webp)

## 📑 Table of Contents

- [✨ Features](#-features)
- [📸 Screenshots](#-screenshots)
- [🧭 Pages](#-pages)
- [🚀 Getting Started](#-getting-started)
- [🗂 Structure](#-structure)
- [🛠 Tech Stack](#-tech-stack)
- [🤝 Contributing](#-contributing)
- [📄 License](#-license)
- [📬 Connect with Me](#-connect-with-me)

## ✨ Features

- 🌐 **Two languages** — Uzbek and English for every page; the choice is saved in `localStorage` and applied without a reload.
- 🎞️ **Hero slider** — active banners ordered by position, each with a title, subtitle, two buttons and an image (Swiper, autoplay every 3 s).
- 🧭 **Areas of activity** — four activity cards on the home page, edited in the admin panel.
- 📰 **News and announcements** — paginated cards (6 per page), a news/announcement badge, an article page with a featured image, an optional YouTube video and rich-text content.
- 🧪 **Projects by category** — project cards with a category badge, year, short description and an optional external link.
- 👥 **Research team** — member cards with photo, role, bio and hover contact buttons (email, phone).
- 🤝 **Partners and collaboration form** — partner organisations, quick contact details, a Google Maps embed and an AJAX form (throttled to 3 requests per minute) that stores requests in the database.
- 🛠️ **Filament admin panel** — 10 resources: banners, activities, contacts, about page, news, project categories, projects, members, partners and incoming collaboration requests with a read/unread switch and an unread counter.
- 🧹 **Automatic file cleanup** — for news, the about page, projects, members and partners, replacing or deleting an uploaded image (or a rich-editor attachment) also deletes the old file from storage.
- 🚫 **Custom 404 page** for every unknown URL.
- 📱 **Responsive layout** with a mobile menu and mobile language buttons.

## 📸 Screenshots

### 🖥️ Website

| Home (English, full page) | About |
|---|---|
| ![Home page](./screenshots/home-full.webp) | ![About page](./screenshots/about.webp) |

| News and announcements | News article |
|---|---|
| ![News list](./screenshots/news.webp) | ![News article](./screenshots/news-article.webp) |

| Projects | Research team |
|---|---|
| ![Projects](./screenshots/projects.webp) | ![Members](./screenshots/members.webp) |

| Collaboration and contact | Collaboration request sent |
|---|---|
| ![Collaboration page](./screenshots/collaboration.webp) | ![Success modal](./screenshots/collaboration-form-success.webp) |

| Form validation errors | 404 page |
|---|---|
| ![Collaboration form errors](./screenshots/collaboration-form-error.webp) | ![Not found page](./screenshots/not-found.webp) |

### 🛠️ Admin panel (Filament)

| Sign in | Dashboard |
|---|---|
| ![Admin login](./screenshots/admin-login.webp) | ![Admin dashboard](./screenshots/admin-dashboard.webp) |

| News list | Edit a news item |
|---|---|
| ![Admin news](./screenshots/admin-news.webp) | ![Admin news edit](./screenshots/admin-news-edit.webp) |

| Members | Banners |
|---|---|
| ![Admin members](./screenshots/admin-members.webp) | ![Admin banners](./screenshots/admin-banners.webp) |

| Collaboration requests |
|---|
| ![Admin collaboration requests](./screenshots/admin-collaboration-forms.webp) |

### 📱 Mobile (390 px)

| Home | Menu | News | Team | Collaboration |
|---|---|---|---|---|
| ![Mobile home](./screenshots/mobile-home.webp) | ![Mobile menu](./screenshots/mobile-menu.webp) | ![Mobile news](./screenshots/mobile-news.webp) | ![Mobile members](./screenshots/mobile-members.webp) | ![Mobile collaboration](./screenshots/mobile-collaboration.webp) |

## 🧭 Pages

| URL | What it shows |
|---|---|
| `/` | 🏠 Banner slider and areas of activity |
| `/about` | ℹ️ About the laboratory (rich text, one version per language) |
| `/news` | 📰 News and announcements, 6 per page (`?type=news` or `?type=announcement` filters) |
| `/news/{id}` | 📄 One article with image, optional YouTube video and content |
| `/projects` | 🧪 Projects, 6 per page (`?category={id}` filters) |
| `/members` | 👥 Research team, 6 per page |
| `/collaboration` | 🤝 Partners, contact details, map and the collaboration form (`POST /collaboration-form`) |
| `/admin` | 🛠️ Filament admin panel |

## 🚀 Getting Started

### Requirements

- PHP 8.2+ with `pdo_mysql` (or `pdo_sqlite`), `intl`, `gd` and `zip`
- Composer 2
- MySQL 8 / MariaDB, or SQLite for a quick local try
- Node.js 20+ (only for the optional Vite build)

### Installation

```bash
git clone https://github.com/Iqbolshoh/laravel-samsu-ai-lab.git
cd laravel-samsu-ai-lab

composer install
cp .env.example .env
php artisan key:generate
```

Set the database in `.env` (the example uses MySQL database `samsu_ai_lab`), or switch to SQLite:

```dotenv
DB_CONNECTION=sqlite
# DB_DATABASE=/absolute/path/to/database/database.sqlite
```

Then create the tables with demo content, link the storage folder and start the server:

```bash
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Open http://127.0.0.1:8000 for the website.

### 🔐 Admin panel

`php artisan migrate --seed` creates the first admin from these `.env` values (set them before seeding):

```dotenv
ADMIN_NAME="Admin"
ADMIN_EMAIL=admin@example.com
ADMIN_PASSWORD=
```

If `ADMIN_PASSWORD` is empty, the seeder generates a random password and prints it once in the console. Sign in at http://127.0.0.1:8000/admin. You can add more admins with:

```bash
php artisan make:filament-user
```

### 🧪 Tests

```bash
php artisan test
```

## 🗂 Structure

```text
app/
├── Filament/Resources/        # 10 admin resources (form schema, table, pages each)
├── Models/                    # About, Activity, Banner, Collaboration, CollaborationForm,
│                              # Contact, Member, News, Project, ProjectCategory, User
└── Providers/
    ├── AppServiceProvider.php # shares the contact record with the views
    └── Filament/AdminPanelPanelProvider.php
database/
├── migrations/                # one table per content type
└── seeders/                   # demo banners, news, projects, members, partners, contacts
public/
├── js/lang.js                 # Uzbek/English dictionary and language switcher
└── logo.jpg
resources/views/
├── layouts/app.blade.php      # navbar, footer, Tailwind config
└── home, about, news, news-show, projects, members, collaboration, 404
routes/web.php                 # public pages and the collaboration form endpoint
```

## 🛠 Tech Stack

- ⚙️ **Backend:** Laravel 12, PHP 8.2+
- 🛠️ **Admin panel:** Filament 4 (Livewire)
- 🎨 **Frontend:** Blade, Tailwind CSS (Play CDN), Swiper 11, vanilla JavaScript
- 🗄️ **Database:** MySQL / MariaDB or SQLite
- 🧪 **Tests:** PHPUnit 11

## 🤝 Contributing

Ideas that would make the site better:

- 🔎 A category filter on the projects page and a type filter on the news page (the routes already accept `?category=` and `?type=`).
- 🌍 A Russian translation next to Uzbek and English.
- 📧 An email or Telegram notice when a new collaboration request arrives.

1. Fork the repository.
2. Create a branch: `git checkout -b feature/my-idea`.
3. Commit your changes and open a pull request.

## 📄 License

This project is released under the [MIT License](./LICENSE).

## 📬 Connect with Me

💬 I love meeting new people and talking about tech, business and creative ideas. You can reach me on any of these platforms:

<div align="center">

[![Website](https://img.shields.io/badge/Website-4285F4?style=for-the-badge&logo=googlechrome&logoColor=white)](https://iqbolshoh.uz)
[![Gmail](https://img.shields.io/badge/Gmail-EA4335?style=for-the-badge&logo=gmail&logoColor=white)](mailto:iilhomjonov777@gmail.com)
[![GitHub](https://img.shields.io/badge/GitHub-181717?style=for-the-badge&logo=github&logoColor=white)](https://github.com/iqbolshoh)
[![LinkedIn](https://img.shields.io/badge/LinkedIn-0A66C2?style=for-the-badge&logo=linkedin&logoColor=white)](https://linkedin.com/in/iqbolshoh)
[![Telegram](https://img.shields.io/badge/Telegram-26A5E4?style=for-the-badge&logo=telegram&logoColor=white)](https://t.me/+998997799333)
[![WhatsApp](https://img.shields.io/badge/WhatsApp-25D366?style=for-the-badge&logo=whatsapp&logoColor=white)](https://wa.me/998997799333)
[![Instagram](https://img.shields.io/badge/Instagram-E4405F?style=for-the-badge&logo=instagram&logoColor=white)](https://instagram.com/iqbolshoh.dev)
[![X](https://img.shields.io/badge/X-000000?style=for-the-badge&logo=x&logoColor=white)](https://x.com/iqbolshoh_dev)
[![YouTube](https://img.shields.io/badge/YouTube-FF0000?style=for-the-badge&logo=youtube&logoColor=white)](https://www.youtube.com/@iqbolshoh_dev)

</div>
