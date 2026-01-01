# 📦 Panduan Instalasi MiniDrive

Dokumen ini berisi langkah-langkah detail untuk instalasi dan setup MiniDrive.

## 📋 Prasyarat

Pastikan sistem Anda sudah terinstall:

- **PHP** >= 8.2
- **Composer** >= 2.0
- **Node.js** >= 18.0 & **NPM** >= 9.0
- **MySQL** >= 8.0 atau **MariaDB** >= 10.0
- **Git**

### Cek Versi
```bash
php --version
composer --version
node --version
npm --version
mysql --version
```

## 🚀 Langkah Instalasi

### 1. Persiapan Folder
```bash
cd D:\Ahda\Project\MiniDrive
cd minidrive
```

### 2. Install Dependencies Backend

```bash
composer install
```

Tunggu hingga selesai. Proses ini akan menginstall semua package PHP yang diperlukan.

### 3. Install Dependencies Frontend

```bash
npm install
```

Jika ada error, coba:
```bash
npm cache clean --force
npm install --legacy-peer-deps
```

### 4. Setup Environment File

Copy file environment:
```bash
copy .env.example .env
```

Atau di Linux/Mac:
```bash
cp .env.example .env
```

Generate application key:
```bash
php artisan key:generate
```

### 5. Konfigurasi Database

Edit file `.env` dan sesuaikan dengan database Anda:

```env
APP_NAME=MiniDrive
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=minidrive
DB_USERNAME=root
DB_PASSWORD=your_password_here
```

### 6. Buat Database

#### Opsi A: Menggunakan MySQL Command Line
```bash
mysql -u root -p
```

Kemudian jalankan:
```sql
CREATE DATABASE minidrive CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
EXIT;
```

#### Opsi B: Menggunakan phpMyAdmin
1. Buka phpMyAdmin
2. Klik "New" untuk database baru
3. Nama: `minidrive`
4. Collation: `utf8mb4_unicode_ci`
5. Klik "Create"

#### Opsi C: Menggunakan File SQL
```bash
mysql -u root -p < database/minidrive.sql
```

### 7. Jalankan Migrasi Database

```bash
php artisan migrate
```

Jika ada error, pastikan:
- MySQL service sudah running
- Database `minidrive` sudah dibuat
- Kredensial di `.env` sudah benar

### 8. Buat Storage Link (Opsional)

```bash
php artisan storage:link
```

### 9. Build Frontend Assets

Untuk production:
```bash
npm run build
```

Untuk development (auto-reload):
```bash
npm run dev
```

Biarkan terminal ini tetap berjalan selama development.

### 10. Jalankan Server

Buka terminal baru, kemudian:
```bash
php artisan serve
```

Server akan berjalan di: **http://localhost:8000**

## 🌐 Akses Aplikasi

Buka browser dan akses:
- **Landing Page**: http://localhost:8000
- **Login**: http://localhost:8000/login
- **Register**: http://localhost:8000/register

## 🔧 Konfigurasi Tambahan

### Upload File Size Limit

Edit file `php.ini`:
```ini
upload_max_filesize = 100M
post_max_size = 100M
max_execution_time = 300
```

Restart PHP/Apache/Nginx setelah mengubah.

### Folder Permissions (Linux/Mac)

```bash
chmod -R 775 storage
chmod -R 775 bootstrap/cache
chown -R www-data:www-data storage
chown -R www-data:www-data bootstrap/cache
```

## 🐛 Troubleshooting

### Problem 1: npm install gagal

**Solusi:**
```bash
rm -rf node_modules package-lock.json
npm cache clean --force
npm install
```

### Problem 2: Error "Please provide a valid cache path"

**Solusi:**
```bash
php artisan config:clear
php artisan cache:clear
```

### Problem 3: Migration Error

**Solusi:**
```bash
php artisan migrate:fresh
```

**Warning:** Ini akan menghapus semua data!

### Problem 4: Vite build error

**Solusi:**
```bash
npm run build -- --force
```

### Problem 5: Storage permission denied

**Windows:**
- Klik kanan folder `storage` → Properties
- Tab Security → Edit → Full Control

**Linux/Mac:**
```bash
sudo chmod -R 775 storage bootstrap/cache
```

### Problem 6: Database connection error

Cek:
1. MySQL service running
2. Database sudah dibuat
3. User & password benar di `.env`
4. Port 3306 tidak diblok firewall

```bash
php artisan config:clear
php artisan migrate
```

### Problem 7: 404 Not Found setelah login

**Solusi:**
```bash
php artisan route:clear
php artisan config:clear
```

## 📱 Development Mode

Untuk development, jalankan 2 terminal:

**Terminal 1 - Backend:**
```bash
php artisan serve
```

**Terminal 2 - Frontend (Hot Reload):**
```bash
npm run dev
```

## 🌐 Production Deployment

### 1. Optimasi
```bash
composer install --optimize-autoloader --no-dev
npm run build
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### 2. Set Environment
```env
APP_ENV=production
APP_DEBUG=false
```

### 3. Web Server Configuration

#### Nginx
```nginx
server {
    listen 80;
    server_name your-domain.com;
    root /var/www/minidrive/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

#### Apache (.htaccess already included)

### 4. SSL Setup
```bash
sudo certbot --nginx -d your-domain.com
```

## ✅ Verifikasi Instalasi

Checklist setelah instalasi:

- [ ] Bisa akses landing page
- [ ] Bisa register user baru
- [ ] Bisa login
- [ ] Bisa upload file (drag & drop)
- [ ] Progress bar upload berjalan
- [ ] File muncul di dashboard
- [ ] Bisa download file
- [ ] Bisa share file
- [ ] Link sharing berfungsi
- [ ] Bisa delete file

## 📞 Bantuan

Jika masih ada masalah:

1. Cek log Laravel: `storage/logs/laravel.log`
2. Cek browser console untuk error JavaScript
3. Pastikan semua dependencies terinstall dengan benar
4. Restart server dan clear cache

## 🎉 Selesai!

Instalasi selesai! MiniDrive siap digunakan.

Selamat menggunakan MiniDrive! 🚀
