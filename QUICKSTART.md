# ⚡ Quick Start Guide - MiniDrive

Panduan cepat untuk memulai MiniDrive dalam 5 menit!

## 🎯 Prerequisites

Pastikan sudah terinstall:
- PHP 8.2+
- Composer
- Node.js & NPM
- MySQL

## 🚀 Installation (5 Steps)

### Step 1: Navigate to Project
```bash
cd D:\Ahda\Project\MiniDrive\minidrive
```

### Step 2: Install Dependencies
```bash
composer install
npm install
```

### Step 3: Setup Environment
```bash
copy .env.example .env
php artisan key:generate
```

Edit `.env` - ubah database config:
```env
DB_DATABASE=minidrive
DB_USERNAME=root
DB_PASSWORD=
```

### Step 4: Create Database & Migrate
```bash
# Buat database (di MySQL)
mysql -u root -p
CREATE DATABASE minidrive;
EXIT;

# Run migrations
php artisan migrate
```

### Step 5: Run Application
**Terminal 1 (Backend):**
```bash
php artisan serve
```

**Terminal 2 (Frontend):**
```bash
npm run dev
```

## ✅ Access Application

Open browser: **http://localhost:8000**

## 🎉 Done!

Register account baru atau gunakan demo account (jika sudah seed):
```
Email: demo@minidrive.com
Password: demo123
```

---

## 📝 Next Steps

1. Upload file dengan drag & drop
2. Download file
3. Share file dengan link
4. Explore features!

## 🐛 Having Issues?

Lihat file lengkap:
- `INSTALLATION.md` - Panduan lengkap instalasi
- `README.md` - Dokumentasi project
- `CREDENTIALS.md` - Demo accounts

## 📞 Need Help?

Contact:
- Ahda Firly Barori - 2302310186
- RA. Shofia Tasmin Maulida - 2302310162

---

**Happy Coding! 🚀**
