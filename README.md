# TNB PDA & Printing Penang 🔌

Sistem pengurusan pinjaman PDA dan printer untuk TNB Penang.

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

1. Clone repo ini:
   ```bash
   git clone https://github.com/username/TNB.git
   ```

2. Copy file config:
   ```bash
   cp config.example.php config.php
   ```

3. Edit `config.php` dan isi credentials database kau:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'your_username');
   define('DB_PASS', 'your_password');
   define('DB_NAME', 'masterlisttnb');
   ```

4. Import database schema ke MySQL

5. Letakkan folder dalam `htdocs` (XAMPP) atau `www` (WAMP)

6. Buka `login.php` dalam browser

---

## 📁 Struktur Projek

```
TNB/
├── config.php          ← credentials DB (tidak disertakan)
├── config.example.php  ← template config
├── login.php
├── mainPage.php
├── screenshots/        ← gambar untuk README
└── ...
```

---

> ⚠️ File `config.php` tidak disertakan dalam repo ini atas sebab keselamatan. Gunakan `config.example.php` sebagai template.
