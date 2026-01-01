# MiniDrive

![MiniDrive Logo](public/MiniDrive.png)

**MiniDrive** adalah aplikasi penyimpanan file berbasis web (Mini Google Drive) yang dibangun sebagai project UAS Distributed System.

## 👥 Tim Pengembang

- **Ahda Firly Barori** - NIM: 2302310186
- **RA. Shofia Tasmin Maulida** - NIM: 2302310162

## 🎯 Deskripsi Project

MiniDrive adalah simulasi layanan cloud storage sederhana seperti Google Drive. Aplikasi ini memungkinkan pengguna untuk:
- Upload file dengan drag & drop
- Menyimpan file di server
- Download file
- Berbagi file dengan link unik
- Mengatur permission file (view, edit, delete)

## 🛠️ Teknologi yang Digunakan

### Backend
- **Laravel 12** - PHP Framework
- **MySQL** - Database
- **Inertia.js** - Bridge antara Laravel dan Vue

### Frontend
- **Vue.js 3** - JavaScript Framework
- **Tailwind CSS** - Utility-first CSS Framework
- **Vite** - Build Tool

### Server
- **VPS** - Untuk deployment online

## ✨ Fitur Utama

### 1. Multi-Language Support 🌍
- **Bahasa Indonesia** (Default) 🇮🇩
- **English** (Secondary) 🇬🇧
- Toggle bahasa dengan bendera cantik
- Glass morphism effect
- Persistent (tersimpan di localStorage)

### 2. Autentikasi Pengguna
- Registrasi user baru
- Login/Logout
- Protected routes dengan middleware

### 3. Upload File
- **Drag & Drop Upload** - Seret file langsung ke browser
- **Progress Bar** - Tracking upload real-time
- Support berbagai tipe file
- Max file size: 100MB

### 4. Manajemen File
- List semua file user
- Informasi detail file (nama, ukuran, tanggal upload)
- Download file
- Delete file

### 4. File Sharing
- **Public/Private Mode** - Kontrol akses file
- **Share Link** - Generate link unik untuk berbagi
- **Permission Control**:
  - View (hanya lihat)
  - Edit (bisa edit)
  - Delete (bisa hapus)

## 📁 Struktur Database

### Tabel: users
```sql
- id
- name
- email
- password
- created_at
- updated_at
```

### Tabel: files
```sql
- id
- user_id (owner)
- filename
- path
- size
- is_public (boolean)
- permission (view|edit|delete)
- share_token
- created_at
- updated_at
```

## 🚀 Instalasi & Setup

### 1. Clone Repository
```bash
cd minidrive
```

### 2. Install Dependencies

#### Backend Dependencies
```bash
composer install
```

#### Frontend Dependencies
```bash
npm install
```

### 3. Setup Environment
```bash
cp .env.example .env
php artisan key:generate
```

### 4. Konfigurasi Database
Edit file `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=minidrive
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Buat Database
```bash
mysql -u root -p
CREATE DATABASE minidrive;
EXIT;
```

### 6. Migrasi Database
```bash
php artisan migrate
```

### 7. Build Assets
```bash
npm run build
```

Atau untuk development:
```bash
npm run dev
```

### 8. Jalankan Server
```bash
php artisan serve
```

Akses aplikasi di: `http://localhost:8000`

## 📱 Cara Penggunaan

### Upload File
1. Login ke aplikasi
2. Drag & drop file ke area upload
3. Atau klik "Choose File" untuk browse
4. Tunggu progress upload selesai
5. File akan muncul di daftar

### Download File
1. Klik tombol "Download" pada file yang diinginkan
2. File akan terdownload otomatis

### Share File
1. Klik tombol Share (icon) pada file
2. Centang "Make public"
3. Pilih permission (view/edit/delete)
4. Klik "Save"
5. Copy link dan bagikan

### Akses Shared File
1. Buka link yang dibagikan
2. File dapat dilihat dan didownload
3. Tidak perlu login

## 🎨 Desain UI

MiniDrive menggunakan tema warna **Pink dan Biru** yang proporsional:
- Gradient pink-blue untuk tombol dan elemen utama
- Background soft pink-blue gradient
- Responsive design untuk mobile
- User-friendly interface
- Smooth animations dan transitions

## 📂 Struktur Folder

```
minidrive/
├── app/
│   ├── Http/Controllers/
│   │   └── FileController.php
│   └── Models/
│       ├── File.php
│       └── User.php
├── database/
│   └── migrations/
│       └── xxxx_create_files_table.php
├── resources/
│   └── js/
│       ├── Pages/
│       │   ├── Auth/
│       │   │   ├── Login.vue
│       │   │   └── Register.vue
│       │   ├── Dashboard.vue
│       │   ├── SharedFile.vue
│       │   └── Welcome.vue
│       └── Layouts/
│           └── AuthenticatedLayout.vue
├── routes/
│   └── web.php
├── storage/
│   └── app/
│       └── minidrive/ (file storage)
└── public/
    └── MiniDrive.png
```

## 🔒 Keamanan

- Password di-hash menggunakan bcrypt
- Middleware authentication untuk protected routes
- CSRF protection
- File validation
- Share token unik untuk setiap file

## 🌐 Deployment ke VPS

### 1. Upload ke VPS
```bash
scp -r minidrive user@your-vps-ip:/var/www/
```

### 2. Setup di VPS
```bash
cd /var/www/minidrive
composer install --optimize-autoloader --no-dev
npm install
npm run build
```

### 3. Set Permissions
```bash
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

### 4. Configure Webserver (Nginx/Apache)

### 5. Setup SSL (Optional)
```bash
certbot --nginx -d yourdomain.com
```

## 📝 API Endpoints

### Protected Routes (Requires Auth)
- `GET /dashboard` - Halaman dashboard dengan list files
- `POST /files/upload` - Upload file
- `GET /files/{id}/download` - Download file
- `DELETE /files/{id}` - Delete file
- `PATCH /files/{id}/sharing` - Update sharing settings

### Public Routes
- `GET /` - Landing page
- `GET /login` - Login page
- `POST /login` - Login process
- `GET /register` - Register page
- `POST /register` - Register process
- `GET /shared/{token}` - View shared file
- `GET /shared/{token}/download` - Download shared file

## 🐛 Troubleshooting

### Error: npm install tidak berjalan
```bash
npm cache clean --force
rm -rf node_modules package-lock.json
npm install
```

### Error: Storage permission denied
```bash
chmod -R 775 storage
```

### Error: Database connection
Pastikan MySQL sudah running dan kredensial di `.env` benar

## 📄 License

Project ini dibuat untuk keperluan akademik (UAS Distributed System).

## 📞 Contact

Untuk pertanyaan atau masalah, hubungi:
- Ahda Firly Barori
- RA. Shofia Tasmin Maulida

---

**© 2024 MiniDrive - Distributed System Project**

Made with ❤️ by Ahda & Shofia
