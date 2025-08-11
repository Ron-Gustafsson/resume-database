# 📦 Installation Guide – install_database

📁 **Default folder path:**
`C:\XAMPP\htdocs\res-database\install_database`

Ensure that all files are extracted or copied into this folder.  
You may rename folders if needed, but remember to update paths in your browser and code accordingly.

━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

## 1. ✅ START XAMPP

Make sure both **Apache** and **MySQL** are running in the XAMPP control panel.

━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

## 2. 🌐 OPEN IN BROWSER

🔹 **Option A – Create an empty database:**  
http://localhost/res-database/install_database/install_database.php

→ After this, go to `register.php` to create your own user and start from scratch.

🔹 **Option B – Create the same empty database and preload demo data:**  
http://localhost/res-database/install_database/install_database.php?demo=1

→ This adds a ready-made user and 10 example profiles (software development & IT support).

━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

## 3. 🗄️ DATABASE NAME

Default database name is:

    resume-database

You can change this in the file:  
    `install_database.php`

→ Edit the line:  
    `$dbname = 'resume-database';`

**Note:** Make sure the same name is used in `pdo.php`.

━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

## 4. 🧾 INCLUDED SQL FILES

✔ `database_empty.sql`  
→ Contains only the database schema (no data)

✔ `database_demo.sql`  
→ Contains schema + one user and 10 example profiles

━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

## 5. 🔐 DEMO LOGIN CREDENTIALS (if using `?demo=1`)

Login at: `login.php`

    Email:    admin@example.com  
    Password: php123

Password is securely hashed (bcrypt).  
Login requires `password_verify()` to be used in your PHP code.

━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

## 6. ⚙️ DATABASE CONNECTION (`pdo.php`)

**For XAMPP:**

    User:     root  
    Password: (empty)

Example `pdo.php` connection:

```php
<?php
$pdo = new PDO('mysql:host=localhost;port=3306;dbname=resume-database', 'root', '');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
?>
```

━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

🔁 **NOTE:**  
If you rename the database or move folders, make sure all files (like `pdo.php`) refer to the correct database name and path.

**XAMPP** uses port `3306` by default.  
If you use **MAMP**, remember to update the port in `pdo.php` to `8889` or whatever you've configured.
