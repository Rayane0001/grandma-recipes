# 📖 Mamygraine's Recipes

> **Laravel-based recipe management application with modern UI, categorization, and role-based access control.**

[![PHP](https://img.shields.io/badge/PHP-8.1%2B-777BB4?logo=php&logoColor=white)](https://php.net/)
[![Laravel](https://img.shields.io/badge/Laravel-10.x-FF2D20?logo=laravel&logoColor=white)](https://laravel.com/)
[![TailwindCSS](https://img.shields.io/badge/Tailwind-3.x-38B2AC?logo=tailwind-css&logoColor=white)](https://tailwindcss.com/)

## Preview

<div align="center">

|             Homepage             |             Recipes             |
|:--------------------------------:|:-------------------------------:|
| ![Homepage](images/mamylens.png) | ![Recipes](images/recettes.png) |

</div>

## 🚀 Quick Start

```bash
# Clone and setup
git clone https://github.com/Rayane0001/grandma-recipes.git
cd grandma-recipes

# Install and configure
composer install && npm install
cp .env.example .env
php artisan key:generate

# Database and assets
php artisan migrate --seed
npm run build

# Start server
php artisan serve
```

**Access:** `http://127.0.0.1:8000`

### Admin Access
- **Email:** `robert.duchmol@domain.fr`
- **Password:** `GrosSecret`

## ✨ Features

📝 **Recipe Management** - Full CRUD operations  
🏷️ **Categorization** - Search and filter by category  
🎨 **Modern UI** - TailwindCSS responsive design  
🔐 **Authentication** - User registration and role-based permissions  
⚡ **Optimized Assets** - Laravel Mix compilation  
👥 **User Management** - Secure validation and authorization

## 🏗️ Structure

```
├── app/                # Business logic (MVC)
├── resources/          # Blade views & frontend assets
├── routes/             # Route definitions (web.php)
├── database/           # Migrations, seeders, factories
├── public/             # Public assets
└── .env                # Environment configuration
```

## 🛠️ Tech Stack

**Backend:** Laravel 10.x, PHP 8.1+, MySQL/SQLite  
**Frontend:** Blade Templates, TailwindCSS, Laravel Mix  
**Tools:** Composer, NPM, Artisan CLI

---

<div align="center">

**Built with Laravel & TailwindCSS**

[⭐ Star this repository](https://github.com/Rayane0001/grandma-recipes)

</div>
