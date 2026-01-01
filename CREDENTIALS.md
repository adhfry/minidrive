# 🔐 Demo Credentials MiniDrive

File ini berisi kredensial untuk testing dan demo aplikasi MiniDrive.

## 👤 Demo Accounts

### Account 1 - Ahda Firly Barori
```
Email: ahda@minidrive.com
Password: password123
```

### Account 2 - RA. Shofia Tasmin Maulida
```
Email: shofia@minidrive.com
Password: password123
```

### Account 3 - Demo User
```
Email: demo@minidrive.com
Password: demo123
```

## 🚀 Cara Menggunakan

### 1. Seed Database
Jalankan seeder untuk membuat akun demo:
```bash
php artisan db:seed
```

### 2. Login ke Aplikasi
1. Buka http://localhost:8000/login
2. Gunakan salah satu email dan password di atas
3. Klik "Sign In"

## 📝 Catatan Penting

⚠️ **JANGAN GUNAKAN CREDENTIALS INI DI PRODUCTION!**

Credentials ini hanya untuk:
- Testing development
- Demo aplikasi
- Presentasi UAS

Untuk production:
1. Hapus file ini
2. Hapus atau modifikasi UserSeeder.php
3. Gunakan password yang kuat dan unik
4. Aktifkan email verification jika perlu

## 🔒 Keamanan

Untuk production, pastikan:
- [ ] Hapus atau non-aktifkan seeder dengan password default
- [ ] Gunakan password minimal 8 karakter dengan kombinasi huruf, angka, dan simbol
- [ ] Aktifkan two-factor authentication jika memungkinkan
- [ ] Gunakan HTTPS untuk koneksi
- [ ] Backup database secara berkala

## 📧 Reset Password

Jika lupa password account demo:
```bash
php artisan migrate:fresh --seed
```

**Warning:** Ini akan reset seluruh database dan menghapus semua file!

## 🎓 Informasi Tim

Project ini dibuat oleh:
- **Ahda Firly Barori** - NIM: 2302310186
- **RA. Shofia Tasmin Maulida** - NIM: 2302310162

Untuk UAS Distributed System

---

**Happy Testing! 🎉**
