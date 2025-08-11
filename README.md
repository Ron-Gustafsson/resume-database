# 💼 Resume Database Web App

A modern PHP + MySQL-based CV and profile management application originally built as part of WA4E practice and learning course. It has since been customized to fit my own requirements, including improvements such as replacing the hard-coded password system with secure, unique credentials for each user.

## 🔧 Technologies Used

- **PHP** – Backend logic and session handling
- **MySQL** – Data storage (users, profiles, positions, education)
- **HTML5 + Bootstrap 5** – Responsive and clean UI
- **JavaScript (vanilla)** – Password toggle & interactivity
- **PDO (PHP Data Objects)** – Secure database access
- **XAMPP** – Local development environment
- **AJAX (Fetch API)** – Dynamic data loading without page reloads
- **Handlebars.js** – Client-side template rendering
- **JSON** – Profile data structure for API response
- **ngrok** – Secure public URLs for local testing and sharing local site on the public internet.

## 🚀 Features

- User registration and secure login (bcrypt)
- Add/edit/delete profiles with education and job history
- Dynamic client-side form handling
- Install system with demo data option

## 📁 Folder Structure and Key Files

| File / Folder                             | Description |
|------------------------------------------|-------------|
| `res-database/install_database/`         | Setup scripts and SQL files |
| ├── `install_database.php`               | Installs DB schema and optional demo data |
| ├── `database_empty.sql`                 | DB structure only |
| └── `database_demo.sql`                  | Structure + 10 example profiles |
| `res-database/login.php`                 | User login form |
| `res-database/register.php`              | User registration form |
| `res-database/index.php`                 | User's homepage after login |
| `res-database/view.php`                  | View full profile |
| `res-database/edit.php`                  | Edit profile data |
| `res-database/delete.php`                | Delete profile |
| `res-database/pdo.php`                   | Database connection using PDO |
| `res-database/style.css`                 | Custom UI styles |
| `res-database/assets_links.php`          | Bootstrap and external script links |
| `res-database/logout.php`                | Destroys session and logs user out |
| `res-database/profile_json_view.php`     | AJAX-based profile JSON view |
| `res-database/README.md`                 | This file – project overview |

## 📌 Notes

- The app works best in **XAMPP** (port 3306) or **MAMP** (port 8889).
- Make sure to configure `pdo.php` with correct DB name, user, and password.
- Demo credentials (if installed):  
  📧 `admin@example.com` / 🔑 `php123`

Enjoy building and customizing! 🚀
