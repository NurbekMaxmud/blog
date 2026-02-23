# 📝 PHP Blog Tizimi (Portfolio Project)

Ushbu loyiha **PHP 8** va **MySQL** yordamida yaratilgan to‘liq funksional dinamik blog veb-saytidir. Loyiha hech qanday PHP freymvorklarisiz (Laravel yoki Symfony ishlatilmagan), "Native PHP" da backend arxitekturasini tushunish va mustahkamlash maqsadida ishlab chiqilgan.

![Project Status](https://img.shields.io/badge/Status-Completed-success)
![PHP Version](https://img.shields.io/badge/PHP-8.0%2B-blue)
![Database](https://img.shields.io/badge/MySQL-PDO-orange)

## 🚀 Imkoniyatlar

Ushbu tizim quyidagi asosiy funksiyalarni o‘z ichiga oladi:

### 👤 Foydalanuvchi qismi (Frontend):
- **Postlar ro‘yxati:** Barcha tasdiqlangan maqolalarni ko‘rish.
- **Batafsil o‘qish:** Har bir postni alohida sahifada o‘qish.
- **Kommentariya tizimi:** Postlarga fikr bildirish (mehmonlar va a'zolar uchun).
- **Responsive dizayn:** Bootstrap 5 orqali mobil va desktop moslashuvchanligi.

### 🛡 Admin Panel (Backend):
- **Autentifikatsiya:** Tizimga kirish (Login) va Ro‘yxatdan o‘tish (Register).
- **Dashboard:** Barcha postlarni boshqarish paneli.
- **CRUD:**
  - **Create:** Yangi post yozish.
  - **Read:** Postlarni ko‘rish.
  - **Update:** Mavjud postni tahrirlash.
  - **Delete:** Postni o‘chirib tashlash.
- **Xavfsizlik:** Sessiyalar orqali himoyalangan admin sahifalar.

---

## 🛠 Texnologiyalar

Loyiha quyidagi texnologiyalar asosida qurilgan:

- **Backend:** PHP 8 (Procedural style, PDO ulanish).
- **Database:** MySQL (Relational DB).
- **Frontend:** HTML5, CSS3, Bootstrap 5.
- **Xavfsizlik choralari:**
  - `PDO Prepared Statements` (SQL Injection himoyasi).
  - `password_hash()` & `password_verify()` (Parolni shifrlash).
  - `htmlspecialchars()` (XSS hujumlaridan himoya).
  - `Session Management` (Foydalanuvchi sessiyalarini boshqarish).

---

## 📂 Loyiha Strukturasi

```text
blog/
├── admin/                 # Admin panel fayllari
│   ├── dashboard.php      # Postlar ro'yxati va boshqaruv
│   ├── create_post.php    # Yangi post yaratish
│   ├── edit_post.php      # Postni tahrirlash
│   └── delete_post.php    # Postni o'chirish
├── config/                # Sozlamalar
│   └── db.php             # Bazaga ulanish
├── includes/              # Qayta ishlatiladigan qismlar
│   ├── header.php         # Sayt tepa qismi (menu)
│   ├── footer.php         # Sayt pastki qismi
│   └── functions.php      # Yordamchi funksiyalar (XSS himoya)
├── assets/                # CSS/JS (ixtiyoriy, biz CDN ishlatamiz)
├── index.php              # Bosh sahifa (Postlar ro'yxati)
├── show.php               # Bitta postni to'liq ko'rish
├── login.php              # Kirish
├── register.php           # Ro'yxatdan o'tish
├── logout.php             # Chiqish
└── database.sql           # Baza strukturasi
```

---

## ⚙️ O‘rnatish va Ishga tushirish

Loyihani lokal kompyuteringizda ishga tushirish uchun quyidagi qadamlarni bajaring:

### 1. Talablar
- **XAMPP**, **OpenServer** yoki **MAMP** (Apache va MySQL bo‘lishi shart).
- PHP versiyasi: 8.0 yoki yuqori.

### 2. Loyihani yuklab olish
Terminal yoki Git Bash orqali loyihani klon qiling (yoki ZIP qilib yuklab oling):
```bash
git clone https://github.com/NurbekMaxmud/blog.git
```

### 3. Ma'lumotlar bazasini sozlash
1. `phpMyAdmin` ga kiring (odatda `http://localhost/phpmyadmin`).
2. Yangi baza yarating: **`blog_db`**.
3. Loyiha ichidagi **`database.sql`** faylini import qiling.

### 4. Konfiguratsiya
Agar sizda MySQL paroli mavjud bo‘lsa, `config/db.php` faylini tahrirlang:

```php
$host = 'localhost';
$db_name = 'blog_db';
$username = 'root';     // O‘zgartiring
$password = 'root';     // O‘zgartiring
```

### 5. Ishga tushirish
- **XAMPP**, **OpenServer** yoki **MAMP** orqali Apache va MySQL ishlab turgan bo'lishi shart.

Loyihani asosiy papkasida terminalni oching va quydagilarni yozing
```shell
php -S localhost:2093

```

Brauzeringizni oching va manzilni kiriting:
`http://localhost:2093`

---

## 👨‍💻 Muallif

**[ Nurbek Maxmud ]**

- GitHub: [@NurbekMaxmud](https://github.com/NurbekMaxmud)
- LinkedIn: [Nurbek Maxmud](https://www.linkedin.com/in/m-nurbek-uz)
- Telegram: [@NurbekMaxmud](https://t.me/NurbekMaxmud)

---

**Izoh:** Bu loyiha dasturlash darslarida tushuntirish maqsadida va portfolio uchun yaratilgan.
