# 📝 Laravel Blog App

A fully functional blog application built with **Laravel**, **MySQL**, and **Bootstrap 5** — featuring complete CRUD operations and a clean responsive interface.

---

## ✨ Features

- 📄 **View All Posts** — Dynamic list of all blog posts
- 🔍 **View Single Post** — Detailed view for each post
- ✏️ **Create Post** — Add new blog posts via form
- 🔄 **Edit Post** — Update existing posts
- 🗑️ **Delete Post** — Remove posts with confirmation
- 📱 **Responsive Design** — Bootstrap 5 for modern UI

---

## 🛠️ Tech Stack

| Technology | Usage |
|------------|-------|
| Laravel | PHP Framework (MVC) |
| MySQL | Database |
| Eloquent ORM | Database interaction |
| Blade | Templating engine |
| Bootstrap 5 | Frontend styling |
| Git | Version control |

---

## 🚀 Getting Started

### Requirements
- PHP 8.1+
- Composer
- MySQL 5.7+
- Laravel 11

### Installation

1. Clone the repository:
```bash
git clone https://github.com/davudab1370-cmyk/Laravel-blog.git
cd Laravel-blog
```

2. Install dependencies:
```bash
composer install
```

3. Copy environment file:
```bash
cp .env.example .env
php artisan key:generate
```

4. Configure database in `.env`:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=blog_app
DB_USERNAME=root
DB_PASSWORD=
```

5. Run migrations:
```bash
php artisan migrate
```

6. Start the server:
```bash
php artisan serve
```

7. Visit `http://127.0.0.1:8000/posts`

---

## 📁 Project Structure

```
laravel-blog/
├── app/
│   ├── Http/Controllers/
│   │   └── PageController.php   # Handles all blog logic
│   └── Models/
│       └── Post.php             # Post Eloquent Model
├── database/
│   └── migrations/              # Database migrations
├── resources/
│   └── views/                   # Blade templates
│       ├── posts.blade.php      # All posts
│       ├── show.blade.php       # Single post
│       ├── create.blade.php     # Create form
│       └── edit.blade.php       # Edit form
└── routes/
    └── web.php                  # Application routes
```

---

## 👨‍💻 Author

**Davoud Abdollahi** — Junior Web Developer (PHP / Laravel)

- 🌐 GitHub: [davudab1370-cmyk](https://github.com/davudab1370-cmyk)
- 💼 LinkedIn: [Davoud Abdollahi](https://www.linkedin.com/in/davoud-abdollahi-194a14152)

---

## 📌 Status

🚧 Actively improving — Authentication (Login/Register) coming soon.
