# PDA & Printer Management System 🔌

A web-based equipment loan management system for PDA devices and printers — TNB Penang.

---

## 📸 Screenshots

### Login Page
![Login Page](screenshots/loginpage.PNG)

### Main Dashboard
![Main Page](screenshots/mainpage.PNG)

### Loan Form
![Loan Form](screenshots/form.PNG)

---

## 🛠️ Tech Stack
- PHP
- MySQL
- HTML / CSS

---

## ⚙️ Setup

1. Clone this repository:
   ```bash
   git clone https://github.com/IkmalAzis/PDA-Printer-Management-System.git
   ```

2. Copy the config file:
   ```bash
   cp config.example.php config.php
   ```

3. Edit `config.php` and fill in your database credentials:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'your_username');
   define('DB_PASS', 'your_password');
   define('DB_NAME', 'masterlisttnb');
   ```

4. Import the database schema into MySQL

5. Place the folder inside `htdocs` (XAMPP) or `www` (WAMP)

6. Open `login.php` in your browser

---

## 📁 Project Structure

```
TNB/
├── config.php          ← DB credentials (not included in repo)
├── config.example.php  ← config template
├── login.php
├── mainPage.php
├── screenshots/        ← images for README
└── ...
```

---

> ⚠️ `config.php` is not included in this repository for security reasons. Use `config.example.php` as a template.
