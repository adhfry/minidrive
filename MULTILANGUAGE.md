# 🌍 Multi-Language Feature - MiniDrive

Dokumentasi lengkap fitur multi-bahasa MiniDrive dengan toggle bendera Indonesia & Inggris.

## 📋 Overview

MiniDrive mendukung 2 bahasa:
- 🇮🇩 **Bahasa Indonesia** (Default)
- 🇬🇧 **English** (Secondary)

## 🎯 Fitur

### ✨ Highlights
- ✅ Toggle bahasa dengan bendera cantik (Glass effect)
- ✅ Bahasa Indonesia sebagai default
- ✅ Persistent (tersimpan di localStorage)
- ✅ Smooth transitions
- ✅ Semua halaman sudah diterjemahkan

### 📁 File Structure

```
resources/js/
├── lang/
│   ├── id.js          # Terjemahan Indonesia
│   └── en.js          # Terjemahan English
├── composables/
│   └── useI18n.js     # Composable untuk i18n
└── Components/
    └── LanguageToggle.vue  # Komponen toggle bahasa
```

## 🚀 Cara Penggunaan

### 1. Import Composable

```javascript
import { useI18n } from '@/composables/useI18n'

const { t, locale, setLocale, toggleLocale } = useI18n()
```

### 2. Gunakan Terjemahan

```vue
<template>
  <h1>{{ t.hero.title }}</h1>
  <p>{{ t.hero.subtitle }}</p>
</template>
```

### 3. Tambah Language Toggle

```vue
<template>
  <LanguageToggle />
</template>

<script setup>
import LanguageToggle from '@/Components/LanguageToggle.vue'
</script>
```

## 📝 Halaman yang Sudah Diterjemahkan

### ✅ Public Pages
- [x] **Welcome.vue** - Landing page
- [x] **Login.vue** - Halaman login
- [x] **Register.vue** - Halaman registrasi
- [x] **SharedFile.vue** - Halaman file yang dibagikan

### ✅ Protected Pages
- [x] **Dashboard.vue** - Dashboard utama
- [x] **AuthenticatedLayout.vue** - Layout authenticated

### ✅ Components
- [x] **LanguageToggle.vue** - Toggle bahasa

## 🎨 Design Language Toggle

### Tampilan Indonesia
```
┌─────────────────┐
│ 🇮🇩 ID  ⇅       │
└─────────────────┘
```

### Tampilan English
```
┌─────────────────┐
│ 🇬🇧 EN  ⇅       │
└─────────────────┘
```

**Features:**
- Glass morphism effect
- Bendera SVG berkualitas tinggi
- Hover animation
- Smooth transitions
- Tooltip hint

## 📖 Translation Keys

### Navigation (`t.nav`)
```javascript
{
  about: 'Tentang',
  features: 'Fitur',
  login: 'Masuk',
  getStarted: 'Mulai Sekarang',
  myFiles: 'File Saya',
  profile: 'Profil',
  logout: 'Keluar',
}
```

### Hero Section (`t.hero`)
```javascript
{
  badge: '🎓 Proyek Distributed System',
  title1: 'File Anda,',
  title2: 'Di Mana Saja',
  subtitle: 'Rasakan generasi baru penyimpanan cloud...',
  startFree: 'Mulai Gratis Hari Ini',
  learnMore: 'Pelajari Lebih Lanjut',
}
```

### Authentication (`t.auth`)
```javascript
{
  welcomeBack: 'Selamat Datang Kembali!',
  signInAccess: 'Masuk untuk mengakses file Anda',
  email: 'Alamat Email',
  password: 'Kata Sandi',
  // ... dst
}
```

### Dashboard (`t.dashboard`)
```javascript
{
  title: 'Drive Saya',
  subtitle: 'Unggah, kelola, dan bagikan file Anda',
  dragDrop: 'Drag & Drop file Anda',
  chooseFile: 'Pilih File',
  // ... dst
}
```

### Share Modal (`t.share`)
```javascript
{
  title: 'Bagikan File',
  makePublic: 'Jadikan publik',
  permission: 'Izin',
  viewOnly: 'Hanya lihat',
  // ... dst
}
```

## 🔧 Menambah Terjemahan Baru

### 1. Update File Bahasa

**id.js (Indonesia):**
```javascript
export default {
  newSection: {
    title: 'Judul Baru',
    description: 'Deskripsi dalam bahasa Indonesia',
  }
}
```

**en.js (English):**
```javascript
export default {
  newSection: {
    title: 'New Title',
    description: 'Description in English',
  }
}
```

### 2. Gunakan di Component

```vue
<template>
  <h1>{{ t.newSection.title }}</h1>
  <p>{{ t.newSection.description }}</p>
</template>

<script setup>
import { useI18n } from '@/composables/useI18n'
const { t } = useI18n()
</script>
```

## 💡 Best Practices

### ✅ DO
- Gunakan struktur key yang logis dan terorganisir
- Konsisten dengan format terjemahan
- Gunakan terjemahan untuk semua teks user-facing
- Test di kedua bahasa

### ❌ DON'T
- Hard-code teks langsung di template
- Gunakan Google Translate mentah (review dulu)
- Lupa update kedua file bahasa
- Gunakan key yang terlalu panjang

## 🎯 Future Improvements

Fitur yang bisa ditambahkan:
- [ ] Bahasa tambahan (Arab, Jepang, dll)
- [ ] RTL support untuk bahasa Arab
- [ ] Date/Time localization
- [ ] Number formatting per locale
- [ ] Currency formatting
- [ ] Plural rules
- [ ] Dynamic language loading

## 🐛 Troubleshooting

### Problem: Terjemahan tidak muncul
**Solution:**
1. Cek apakah key sudah ada di file lang
2. Pastikan import useI18n sudah benar
3. Clear browser cache dan localStorage

### Problem: Toggle tidak berfungsi
**Solution:**
1. Cek console untuk error
2. Pastikan LanguageToggle component sudah di-import
3. Clear localStorage: `localStorage.removeItem('locale')`

### Problem: Bahasa tidak persistent
**Solution:**
1. Cek localStorage di browser DevTools
2. Pastikan localStorage tidak disabled
3. Clear cache dan reload

## 📊 Testing Checklist

- [ ] Landing page - ID & EN
- [ ] Login page - ID & EN  
- [ ] Register page - ID & EN
- [ ] Dashboard - ID & EN
- [ ] Share modal - ID & EN
- [ ] Shared file page - ID & EN
- [ ] Navigation - ID & EN
- [ ] Toggle switch - smooth transition
- [ ] Persistent after reload
- [ ] Mobile responsive

## 🎉 Kesimpulan

Fitur multi-bahasa MiniDrive sudah lengkap dengan:
- ✅ 2 bahasa (Indonesia & English)
- ✅ Toggle cantik dengan bendera
- ✅ Glass morphism design
- ✅ Persistent storage
- ✅ Semua halaman diterjemahkan
- ✅ Responsive & user-friendly

---

**Made with ❤️ by Ahda & Shofia**
