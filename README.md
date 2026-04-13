# 🐑 Smart Breeding Domba
### AI-Based Selective Mating untuk Meningkatkan Mutu Genetik Domba

---

## 📌 Latar Belakang

Pengelolaan pemuliaan domba pada peternakan rakyat dan skala kecil–menengah di Indonesia masih dilakukan secara manual, berbasis intuisi, dan tanpa pencatatan terstruktur. Ketiadaan dokumentasi silsilah serta metode seleksi ilmiah menyebabkan tingginya risiko inbreeding dan penurunan kualitas genetik antar-generasi.

Lebih dari 70% aktivitas pemuliaan berlangsung tanpa dukungan teknologi dan kecerdasan buatan. Sistem ini hadir sebagai solusi smart breeding berbasis data untuk menjawab permasalahan tersebut.

---

## 🎯 Tujuan Sistem

- Mendigitalisasi pencatatan data domba dan riwayat perkawinan
- Memberikan rekomendasi pasangan kawin optimal berbasis AI
- Mencegah risiko inbreeding melalui analisis silsilah otomatis
- Mendukung pengambilan keputusan berbasis data pada peternakan skala kecil–menengah

---

## 👥 Tim Pengembang

| Nama | NIM | Peran |
|---|---|---|
| Keysya | 4342411005 | Security & Database |
| Pandu Tenaya | - | Backend Developer |
| Lucky Abdillah | - | AI / Machine Learning |
| Rizky Alfiansyah | - | Frontend Developer |
| Nauval Putra Widaya | - | Hardware & OCR |
| Ziva Dasfi Sadira | - | UI/UX Designer |

**Pembimbing:** Sartikha, S.ST., M.Eng  
**Program Studi:** D4 Teknologi Rekayasa Perangkat Lunak  
**Institusi:** Politeknik Negeri Batam

---

## 🛠️ Teknologi yang Digunakan

| Layer | Teknologi |
|---|---|
| Backend | Laravel 10 (PHP) |
| Frontend | Blade Template + Bootstrap 5 |
| Database | MySQL |
| AI Engine | Python (Flask API) + scikit-learn |
| Hardware | Raspberry Pi 4 + Kamera Module |
| OCR | EasyOCR (Python) |
| Version Control | Git + GitHub |

---

## 📁 Struktur Folder

```
smart-breeding-domba/
├── app/
│   ├── Http/
│   │   ├── Controllers/     # Controller Laravel
│   │   └── Middleware/      # Middleware keamanan
│   ├── Models/              # Model Eloquent
│   └── Services/            # Business logic & AI connector
├── database/
│   ├── migrations/          # Struktur tabel database
│   └── seeders/             # Data awal/dummy
├── routes/
│   └── web.php              # Routing aplikasi
├── resources/
│   └── views/               # Tampilan Blade
│       ├── auth/            # Login, register
│       ├── dashboard/       # Halaman utama
│       ├── domba/           # CRUD data domba
│       └── breeding/        # Rekomendasi & riwayat
├── docs/                    # Dokumentasi proyek
├── public/                  # Asset publik
└── tests/                   # Unit & feature test
```

---

## ⚙️ Cara Instalasi (Development)

```bash
# 1. Clone repository
git clone https://github.com/[username]/smart-breeding-domba.git
cd smart-breeding-domba

# 2. Install dependensi PHP
composer install

# 3. Salin file environment
cp .env.example .env

# 4. Generate app key
php artisan key:generate

# 5. Konfigurasi database di file .env
# DB_DATABASE=smart_breeding
# DB_USERNAME=root
# DB_PASSWORD=

# 6. Jalankan migrasi & seeder
php artisan migrate --seed

# 7. Jalankan server
php artisan serve
```

---

## 🔐 Fitur Keamanan

- Autentikasi berbasis Laravel Sanctum
- Role-based access control (Admin / Petugas)
- Input validation & sanitasi data
- Enkripsi data sensitif domba
- Audit log setiap aktivitas pengguna

---

## 📄 Dokumentasi

Lihat folder `/docs` untuk:
- `arsitektur-sistem.md` — Diagram arsitektur lengkap
- `database-schema.md` — Skema dan relasi database
- `api-reference.md` — Dokumentasi endpoint API
- `security-design.md` — Desain keamanan sistem

---

## 📊 Status Proyek

| Fase | Status |
|---|---|
| Analisis Kebutuhan | ✅ Selesai |
| Desain Sistem & Keamanan | ✅ Selesai |
| Implementasi Backend | 🔄 Dalam Pengerjaan |
| Implementasi AI Engine | 🔄 Dalam Pengerjaan |
| Implementasi Hardware | ⏳ Belum Mulai |
| Pengujian | ⏳ Belum Mulai |
| Deployment | ⏳ Belum Mulai |
