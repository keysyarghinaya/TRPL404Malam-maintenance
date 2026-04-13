# Arsitektur Sistem Smart Breeding Domba

## Gambaran Umum

Sistem ini terdiri dari 3 komponen utama yang saling terhubung:

```
[Raspberry Pi + Kamera]
        |
        | (HTTP / Local Network)
        v
[Laravel Backend + MySQL]
        |
        | (Internal API Call)
        v
[Python AI Engine / Flask]
```

---

## 1. Lapisan Hardware (Raspberry Pi)

**Komponen:**
- Raspberry Pi 4 Model B
- Camera Module v2
- Script Python untuk OCR (EasyOCR)

**Fungsi:**
- Membaca nomor ear tag domba via kamera
- Mengirim hasil OCR ke Laravel backend melalui HTTP POST
- Menerima perintah dari backend (misal: aktifkan kamera)

**Endpoint yang dipanggil:**
```
POST /scan  →  Kirim hasil OCR ke Laravel
```

---

## 2. Lapisan Backend (Laravel 10)

**Fungsi:**
- Mengelola semua data (domba, breeding, user)
- Menerima input dari hardware dan web
- Meneruskan data ke AI Engine untuk rekomendasi
- Menyajikan tampilan web untuk petugas dan admin

**Komponen penting:**
- `DombaController` — CRUD data domba
- `BreedingController` — Kelola rekomendasi dan persetujuan
- `ScanController` — Terima data dari Raspberry Pi
- `AIService` — Konektor ke Python Flask AI Engine

---

## 3. Lapisan AI Engine (Python Flask)

**Fungsi:**
- Menerima data domba (jantan + betina) dari Laravel
- Menghitung skor kecocokan berdasarkan:
  - Koefisien inbreeding (silsilah)
  - Kesamaan ras dan fenotip
  - Riwayat performa keturunan
- Mengembalikan skor dan alasan rekomendasi ke Laravel

**Endpoint:**
```
POST /predict  →  Terima data domba, kembalikan skor rekomendasi
```

---

## 4. Alur Data Utama

### Alur Scan Ear Tag:
```
Kamera → OCR (Python) → HTTP POST ke Laravel
→ Identifikasi domba di database
→ Tampilkan profil domba di layar petugas
```

### Alur Rekomendasi Breeding:
```
Petugas pilih domba jantan
→ Laravel kirim data ke AI Engine
→ AI Engine hitung skor semua betina aktif
→ Laravel terima hasil & tampilkan top 3 rekomendasi
→ Petugas setujui / tolak
→ Disimpan ke breeding_history
```

---

## 5. Keamanan Sistem

- Semua akses memerlukan autentikasi (Laravel Sanctum)
- Role-based access: Admin vs Petugas
- Komunikasi Raspberry Pi menggunakan token rahasia
- Komunikasi ke AI Engine melalui jaringan lokal (tidak publik)
- Input dari hardware divalidasi sebelum disimpan ke database
- Lihat detail: `security-design.md`
